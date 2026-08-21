<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstructorController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Instructor::latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $instructor = Instructor::create($this->validated($request));

        return response()->json($instructor, 201);
    }

    public function show(Instructor $instructor): JsonResponse
    {
        return response()->json($instructor);
    }

    public function update(Request $request, Instructor $instructor): JsonResponse
    {
        $instructor->update($this->validated($request, $instructor));

        return response()->json($instructor);
    }

    public function destroy(Instructor $instructor): JsonResponse
    {
        $instructor->delete();

        return response()->json(['message' => 'Instructor deleted.']);
    }

    private function validated(Request $request, ?Instructor $instructor = null): array
    {
        return $request->validate([
            'employee_no' => ['required', 'string', 'max:50', Rule::unique('instructors', 'employee_no')->ignore($instructor)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('instructors', 'email')->ignore($instructor)],
            'department' => ['required', 'string', 'max:255'],
        ]);
    }
}
