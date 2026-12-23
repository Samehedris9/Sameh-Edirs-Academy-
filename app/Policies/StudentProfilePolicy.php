<?php

namespace App\Policies;

use App\Enums\AccountType;
use App\Models\StudentProfile;
use App\Models\User;

class StudentProfilePolicy
{
    public function view(User $user, StudentProfile $student): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->account_type === AccountType::Staff) {
            return $user->hasPermission('students.view');
        }

        if ($user->account_type === AccountType::Student) {
            return $student->user_id === $user->id;
        }

        if ($user->account_type === AccountType::Parent) {
            return $user->parentProfile()
                ->whereHas('activeStudents', fn ($q) => $q->where('student_profiles.id', $student->id))
                ->exists();
        }

        return false;
    }
}
