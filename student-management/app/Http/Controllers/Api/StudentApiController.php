<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentApiController extends Controller
{
    public function index(Request $request)
    {
        $students = User::where('role', 'student')
            ->with(['studentEnrollments.section', 'studentEnrollments.academicYear'])
            ->when($request->section_id, function($q) use ($request) {
                $q->whereHas('studentEnrollments', function($q2) use ($request) {
                    $q2->where('section_id', $request->section_id);
                });
            })
            ->paginate($request->per_page ?? 15);

        return response()->json($students);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'section_id' => 'required|exists:sections,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $studentId = 'STU-' . strtoupper(uniqid());

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('student123'),
            'role' => 'student',
            'phone' => $request->phone,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
        ]);

        StudentEnrollment::create([
            'user_id' => $user->id,
            'section_id' => $request->section_id,
            'academic_year_id' => $request->academic_year_id,
            'student_id' => $studentId,
            'enrollment_date' => now(),
            'status' => 'active',
        ]);

        return response()->json(['message' => 'Student created', 'student' => $user], 201);
    }

    public function show(User $student)
    {
        $student->load(['studentEnrollments.section.clazz', 'attendances', 'marks.exam', 'marks.subject']);
        
        return response()->json($student);
    }

    public function update(Request $request, User $student)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $student->id,
        ]);

        $student->update($request->all());

        return response()->json(['message' => 'Student updated', 'student' => $student]);
    }

    public function destroy(User $student)
    {
        $student->delete();
        
        return response()->json(['message' => 'Student deleted']);
    }
}