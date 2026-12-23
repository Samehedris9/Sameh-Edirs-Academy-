<?php

namespace Tests\Feature\Database;

use App\Actions\CorrectAttendance;
use App\Actions\CorrectExamResult;
use App\Models\AcademicYear;
use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use App\Models\CurriculumLesson;
use App\Models\Enrollment;
use App\Models\ExamAttemptQuestion;
use App\Models\ExamResult;
use App\Models\Grade;
use App\Models\ParentProfile;
use App\Models\Question;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use LogicException;
use Tests\TestCase;

class SchemaTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function assertRejected(callable $write): void
    {
        try {
            $write();
        } catch (QueryException|LogicException) {
            $this->addToAssertionCount(1);

            return;
        }
        $this->fail('The write should have been rejected.');
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role)->value('id'));

        return $user;
    }

    public function test_seeds_six_grades_and_four_roles_idempotently_without_accounts(): void
    {
        $this->seed();

        $this->assertSame([1, 2, 3, 4, 5, 6], Grade::orderBy('level')->pluck('level')->all());
        $this->assertEqualsCanonicalizing(['super_admin', 'admin', 'student', 'parent'], Role::pluck('name')->all());
        $this->assertSame(0, User::count());
    }

    public function test_admin_baseline_is_least_privilege_and_suspension_removes_it(): void
    {
        $admin = $this->userWithRole('admin');

        $this->assertTrue($admin->hasPermission('students.create'));
        $this->assertFalse($admin->hasPermission('results.correct'));
        $this->assertFalse($admin->hasPermission('roles.manage'));

        $admin->forceFill(['status' => 'suspended'])->save();
        $this->assertFalse($admin->hasPermission('students.create'));
    }

    public function test_account_type_and_status_are_not_mass_assignable(): void
    {
        $user = new User(['account_type' => 'staff', 'status' => 'active']);

        $this->assertNull($user->account_type);
        $this->assertNull($user->status);
    }

    public function test_database_keeps_student_and_parent_accounts_separate(): void
    {
        $student = StudentProfile::factory()->create();

        $this->assertRejected(fn () => ParentProfile::create(['user_id' => $student->user_id]));
        $this->assertRejected(fn () => DB::table('users')->where('id', $student->user_id)->update(['account_type' => 'parent']));
    }

    public function test_staff_accounts_cannot_hold_student_or_parent_profiles(): void
    {
        $staff = User::factory()->create();
        $parent = User::factory()->parentAccount()->create();
        $student = User::factory()->student()->create();
        $grade = Grade::query()->value('id');

        $this->assertRejected(fn () => StudentProfile::create(['user_id' => $staff->id, 'student_code' => 'X1', 'grade_id' => $grade]));
        $this->assertRejected(fn () => StudentProfile::create(['user_id' => $parent->id, 'student_code' => 'X2', 'grade_id' => $grade]));
        $this->assertRejected(fn () => ParentProfile::create(['user_id' => $staff->id]));
        $this->assertRejected(fn () => ParentProfile::create(['user_id' => $student->id]));

        StudentProfile::create(['user_id' => $student->id, 'student_code' => 'X3', 'grade_id' => $grade]);
        ParentProfile::create(['user_id' => $parent->id]);
        $this->assertSame(1, StudentProfile::count());
        $this->assertSame(1, ParentProfile::count());
    }

    public function test_parents_and_children_are_many_to_many_and_only_active_links_count(): void
    {
        [$mother, $father] = ParentProfile::factory()->count(2)->create();
        [$first, $second] = StudentProfile::factory()->count(2)->create();

        $mother->students()->attach($first, ['relationship_type' => 'mother', 'status' => 'active', 'authorized_at' => now()]);
        $mother->students()->attach($second, ['relationship_type' => 'mother']);
        $father->students()->attach($first, ['relationship_type' => 'father', 'status' => 'revoked']);

        $this->assertCount(2, $mother->students);
        $this->assertCount(2, $first->parents);
        $this->assertSame([$first->id], $mother->activeStudents()->pluck('student_profiles.id')->all());
        $this->assertCount(0, $father->activeStudents()->get());
        $this->assertRejected(fn () => $mother->students()->attach($first, ['relationship_type' => 'mother']));
        $this->assertRejected(fn () => $father->students()->attach($second, ['relationship_type' => 'father', 'status' => 'active']));
    }

    public function test_only_one_open_enrollment_but_history_is_kept(): void
    {
        $enrollment = Enrollment::factory()->create();
        $again = $enrollment->only(['student_profile_id', 'group_id', 'enrolled_on']) + ['status' => 'active'];

        $this->assertRejected(fn () => Enrollment::create($again));
        $enrollment->update(['status' => 'withdrawn', 'ended_on' => '2026-10-01']);
        Enrollment::create($again);

        $this->assertSame(2, Enrollment::count());
        $this->assertRejected(fn () => $enrollment->group->delete());
    }

    public function test_only_one_academic_year_can_be_active(): void
    {
        AcademicYear::factory()->create(['status' => 'active']);

        $this->assertRejected(fn () => AcademicYear::factory()->create(['status' => 'active']));
    }

    public function test_curriculum_cannot_be_published_without_a_source(): void
    {
        $version = CurriculumLesson::factory()->create()->unit->version;

        $this->assertRejected(fn () => $version->forceFill(['status' => 'published'])->save());
    }

    public function test_attendance_is_unique_and_corrected_only_with_permission_and_reason(): void
    {
        $record = AttendanceRecord::factory()->create();
        $correct = app(CorrectAttendance::class);
        $superAdmin = $this->userWithRole('super_admin');

        $this->assertRejected(fn () => AttendanceRecord::factory()->create($record->only(['classroom_session_id', 'student_profile_id'])));
        $this->assertRejected(fn () => $record->fresh()->update(['status' => 'absent']));

        try {
            $correct->handle($this->userWithRole('admin'), $record, 'absent', 'Wrong entry');
            $this->fail('Admin lacks attendance.correct.');
        } catch (AuthorizationException) {
        }
        try {
            $correct->handle($superAdmin, $record, 'absent', '  ');
            $this->fail('A reason is required.');
        } catch (InvalidArgumentException) {
        }

        $this->assertSame('absent', $correct->handle($superAdmin, $record, 'absent', 'Wrong entry')->status);
        $this->assertSame('present', $record->corrections()->sole()->old_status);
        $this->assertSame('attendance.corrected', AuditLog::sole()->action);
    }

    public function test_exam_snapshot_survives_question_edits_and_cannot_be_changed(): void
    {
        $question = Question::factory()->create(['body' => 'Original']);
        $snapshot = ExamAttemptQuestion::factory()->create(['source_question_id' => $question->id, 'body' => $question->body]);

        $question->update(['body' => 'Edited']);
        $question->delete();

        $this->assertSame('Original', $snapshot->fresh()->body);
        $this->assertArrayNotHasKey('options_snapshot', $snapshot->toArray());
        $this->assertRejected(fn () => $snapshot->fresh()->update(['body' => 'Tampered']));
        $this->assertRejected(fn () => $snapshot->attempt->update(['total_marks' => 99]));
    }

    public function test_approved_result_changes_only_through_an_audited_correction(): void
    {
        $result = ExamResult::factory()->create();
        $result->forceFill(['status' => 'approved', 'approved_at' => now()])->save();

        $this->assertRejected(fn () => $result->fresh()->update(['score' => 10]));
        $this->assertSame(0, ExamResult::published()->count());

        app(CorrectExamResult::class)->handle($this->userWithRole('super_admin'), $result, '8', 'Marking error');

        $this->assertSame('8.00', $result->fresh()->score);
        $this->assertSame('5.00', $result->corrections()->sole()->old_score);
        $this->assertSame('Marking error', AuditLog::sole()->reason);
        $this->assertRejected(fn () => AuditLog::sole()->delete());
    }

    public function test_audit_logger_drops_secrets(): void
    {
        $user = User::factory()->create();
        $log = app(AuditLogger::class)->record(null, 'user.created', $user, null, ['name' => 'x', 'password' => 'y']);

        $this->assertSame(['name' => 'x'], $log->after);
    }
}
