<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public const PERMISSIONS = [
        'dashboard.view',
        'users.view',
        'users.create',
        'users.update',
        'users.disable',
        'roles.view',
        'roles.manage',
        'permissions.view',
        'permissions.manage',
        'students.view',
        'students.create',
        'students.update',
        'students.archive',
        'parents.view',
        'parents.create',
        'parents.update',
        'parent_student_links.manage',
        'academic_years.manage',
        'grades.manage',
        'subjects.manage',
        'curriculum.view',
        'curriculum.manage',
        'curriculum.publish',
        'groups.view',
        'groups.manage',
        'enrollments.view',
        'enrollments.manage',
        'enrollments.withdraw',
        'schedules.manage',
        'classroom_sessions.manage',
        'materials.view',
        'materials.manage',
        'materials.publish',
        'attendance.view',
        'attendance.record',
        'attendance.correct',
        'lesson_progress.view',
        'lesson_progress.manage',
        'assignments.manage',
        'questions.manage',
        'exams.view',
        'exams.create',
        'exams.update',
        'exams.publish',
        'exam_attempts.view',
        'grading.manage',
        'results.view',
        'results.approve',
        'results.publish',
        'results.correct',
        'reports.view',
        'reports.export',
        'notifications.manage',
        'audit_logs.view',
        'settings.manage',
    ];

    /** Least-privilege baseline: Super Admin must grant these to Admin explicitly. */
    public const WITHHELD_FROM_ADMIN = [
        'users.disable',
        'roles.view',
        'roles.manage',
        'permissions.view',
        'permissions.manage',
        'curriculum.publish',
        'attendance.correct',
        'results.approve',
        'results.publish',
        'results.correct',
        'audit_logs.view',
        'settings.manage',
        'reports.export',
    ];

    public function run(): void
    {
        foreach (self::PERMISSIONS as $name) {
            Permission::firstOrCreate(['name' => $name]);
        }

        // Student and parent access is by ownership (Stage 5), not by permission.
        foreach (RoleName::cases() as $case) {
            $role = Role::firstOrCreate(['name' => $case->value]);
            if (! $role->wasRecentlyCreated) {
                continue; // keep later permission changes made by the owner
            }
            $names = match ($case) {
                RoleName::SuperAdmin => self::PERMISSIONS,
                RoleName::Admin => array_diff(self::PERMISSIONS, self::WITHHELD_FROM_ADMIN),
                default => [],
            };
            $role->permissions()->sync(Permission::whereIn('name', $names)->pluck('id'));
        }
    }
}
