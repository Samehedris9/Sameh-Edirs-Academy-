<?php

namespace Tests\Feature\Auth;

use App\Models\Grade;
use App\Models\ParentProfile;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function makeStudent(string $username, string $code): StudentProfile
    {
        $user = User::factory()->student()->create(['username' => $username]);
        $user->roles()->attach(Role::where('name', 'student')->value('id'));

        return StudentProfile::create([
            'user_id' => $user->id,
            'student_code' => $code,
            'grade_id' => Grade::query()->value('id'),
        ]);
    }

    private function makeParent(string $username): ParentProfile
    {
        $user = User::factory()->parentAccount()->create(['username' => $username]);
        $user->roles()->attach(Role::where('name', 'parent')->value('id'));

        return ParentProfile::create(['user_id' => $user->id]);
    }

    private function makeStaff(string $roleName, string $username): User
    {
        $user = User::factory()->create(['username' => $username]);
        $user->roles()->attach(Role::where('name', $roleName)->value('id'));

        return $user;
    }

    public function test_student_can_access_own_profile_but_not_other_student_or_parent_or_admin_routes(): void
    {
        $studentA = $this->makeStudent('student_a', 'STU-A');
        $studentB = $this->makeStudent('student_b', 'STU-B');

        $this->actingAs($studentA->user, 'sanctum')
            ->getJson('/api/v1/student/profile')
            ->assertOk()
            ->assertJsonPath('data.id', $studentA->id);

        $this->actingAs($studentA->user, 'sanctum')
            ->getJson("/api/v1/students/{$studentA->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $studentA->id);

        $this->actingAs($studentA->user, 'sanctum')
            ->getJson("/api/v1/students/{$studentB->id}")
            ->assertForbidden();

        $this->actingAs($studentA->user, 'sanctum')
            ->getJson('/api/v1/parent/children')
            ->assertForbidden();

        $this->actingAs($studentA->user, 'sanctum')
            ->getJson('/api/v1/admin/users')
            ->assertForbidden();
    }

    public function test_parent_accesses_only_active_linked_children_including_multiple_children(): void
    {
        $parent = $this->makeParent('parent_main');
        $otherParent = $this->makeParent('parent_other');

        $child1 = $this->makeStudent('child_one', 'C-01');
        $child2 = $this->makeStudent('child_two', 'C-02');
        $pendingChild = $this->makeStudent('child_pending', 'C-03');
        $revokedChild = $this->makeStudent('child_revoked', 'C-04');
        $unrelatedChild = $this->makeStudent('child_unrelated', 'C-05');

        $parent->students()->attach($child1->id, [
            'relationship_type' => 'mother',
            'status' => 'active',
            'authorized_at' => now(),
        ]);
        $parent->students()->attach($child2->id, [
            'relationship_type' => 'mother',
            'status' => 'active',
            'authorized_at' => now(),
        ]);
        $parent->students()->attach($pendingChild->id, [
            'relationship_type' => 'mother',
            'status' => 'pending',
        ]);
        $parent->students()->attach($revokedChild->id, [
            'relationship_type' => 'mother',
            'status' => 'revoked',
            'revoked_at' => now(),
        ]);

        // Parent cannot access student-only or admin-only routes.
        $this->actingAs($parent->user, 'sanctum')->getJson('/api/v1/student/profile')->assertForbidden();
        $this->actingAs($parent->user, 'sanctum')->getJson('/api/v1/admin/users')->assertForbidden();

        // Parent sees both active children, and none of pending/revoked/unrelated.
        $list = $this->actingAs($parent->user, 'sanctum')->getJson('/api/v1/parent/children');
        $list->assertOk();
        $ids = collect($list->json('data'))->pluck('id')->all();
        $this->assertEqualsCanonicalizing([$child1->id, $child2->id], $ids);

        // Parent can view each active child individually.
        $this->actingAs($parent->user, 'sanctum')->getJson("/api/v1/parent/children/{$child1->id}")->assertOk();
        $this->actingAs($parent->user, 'sanctum')->getJson("/api/v1/parent/children/{$child2->id}")->assertOk();

        // Unauthorized parent-child access is blocked.
        $this->actingAs($parent->user, 'sanctum')->getJson("/api/v1/parent/children/{$pendingChild->id}")->assertForbidden();
        $this->actingAs($parent->user, 'sanctum')->getJson("/api/v1/parent/children/{$revokedChild->id}")->assertForbidden();
        $this->actingAs($parent->user, 'sanctum')->getJson("/api/v1/parent/children/{$unrelatedChild->id}")->assertForbidden();
        $this->actingAs($otherParent->user, 'sanctum')->getJson("/api/v1/parent/children/{$child1->id}")->assertForbidden();
    }

    public function test_role_and_permission_restrictions_between_admin_and_super_admin(): void
    {
        $admin = $this->makeStaff('admin', 'staff_admin');
        $superAdmin = $this->makeStaff('super_admin', 'staff_super');
        $student = $this->makeStudent('target_student', 'T-01');

        // Admin has users.view, lacks withheld users.disable.
        $this->actingAs($admin, 'sanctum')->getJson('/api/v1/admin/users')->assertOk();
        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$student->user_id}/disable")
            ->assertForbidden();

        // Super Admin has users.disable.
        $this->actingAs($superAdmin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$student->user_id}/disable", ['reason' => 'Graduated'])
            ->assertOk()
            ->assertJsonPath('data.status', 'disabled');
    }
}
