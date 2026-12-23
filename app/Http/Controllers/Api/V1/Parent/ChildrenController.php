<?php

namespace App\Http\Controllers\Api\V1\Parent;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ChildrenController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $parent = $request->user()->parentProfile()->firstOrFail();

        $children = $parent->activeStudents()
            ->with(['user:id,name,username,status,locale', 'grade:id,code,name_ar,name_en,stage,level'])
            ->get();

        return response()->json(['data' => $children]);
    }

    public function show(StudentProfile $student): JsonResponse
    {
        Gate::authorize('view', $student);

        $student->load(['user:id,name,username,status,locale', 'grade:id,code,name_ar,name_en,stage,level']);

        return response()->json(['data' => $student]);
    }
}
