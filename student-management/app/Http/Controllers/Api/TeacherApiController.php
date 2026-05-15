<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherApiController extends Controller
{
    public function index(Request $request)
    {
        $teachers = User::where('role', 'teacher')
            ->when($request->subject_id, function($q) use ($request) {
                $q->whereHas('teacherSubjects', function($q2) use ($request) {
                    $q2->where('id', $request->subject_id);
                });
            })
            ->paginate($request->per_page ?? 15);

        return response()->json($teachers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('teacher123'),
            'role' => 'teacher',
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return response()->json(['message' => 'Teacher created', 'teacher' => $user], 201);
    }

    public function show(User $teacher)
    {
        $teacher->load(['teacherSections', 'teacherSubjects', 'teacherAssignments.subject', 'teacherAssignments.section']);
        
        return response()->json($teacher);
    }

    public function update(Request $request, User $teacher)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $teacher->id,
        ]);

        $teacher->update($request->all());

        return response()->json(['message' => 'Teacher updated', 'teacher' => $teacher]);
    }

    public function destroy(User $teacher)
    {
        $teacher->delete();
        
        return response()->json(['message' => 'Teacher deleted']);
    }
}