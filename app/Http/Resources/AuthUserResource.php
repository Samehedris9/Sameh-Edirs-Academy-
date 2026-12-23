<?php

namespace App\Http\Resources;

use App\Enums\AccountType;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthUserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $this->resource;

        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'account_type' => $user->account_type->value,
            'status' => $user->status->value,
            'locale' => $user->locale,
            'role' => $user->activeRole(),
        ];

        if ($user->account_type === AccountType::Staff) {
            $data['permissions'] = $user->permissionNames();
        }

        if ($user->account_type === AccountType::Student && $user->relationLoaded('studentProfile') && $user->studentProfile !== null) {
            $data['student_profile'] = [
                'id' => $user->studentProfile->id,
                'student_code' => $user->studentProfile->student_code,
                'grade_id' => $user->studentProfile->grade_id,
            ];
        }

        if ($user->account_type === AccountType::Parent && $user->relationLoaded('parentProfile') && $user->parentProfile !== null) {
            $data['active_children'] = $user->parentProfile->activeStudents->map(fn (StudentProfile $child) => [
                'id' => $child->id,
                'student_code' => $child->student_code,
                'grade_id' => $child->grade_id,
                'name' => $child->user?->name,
                'username' => $child->user?->username,
            ])->values()->all();
        }

        return $data;
    }
}
