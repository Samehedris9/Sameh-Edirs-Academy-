<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $profile = $request->user()
            ->studentProfile()
            ->with(['user:id,name,username,status,locale', 'grade:id,code,name_ar,name_en,stage,level'])
            ->firstOrFail();

        return response()->json(['data' => $profile]);
    }

    public function showById(StudentProfile $student): JsonResponse
    {
        Gate::authorize('view', $student);

        $student->load(['user:id,name,username,status,locale', 'grade:id,code,name_ar,name_en,stage,level']);

        return response()->json(['data' => $student]);
    }
}
