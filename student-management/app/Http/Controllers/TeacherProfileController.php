<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Clazz;
use App\Models\Department;
use App\Models\Major;
use App\Models\Section;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $departments = Department::all();
        $majors = Major::where('department_id', $user->department_id)->get();

        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        $classes = Clazz::where('academic_year_id', $activeAcademicYear?->id ?? 0)->get();

        $assignments = TeacherAssignment::where('teacher_id', $user->id)
            ->with(['subject', 'section.clazz'])
            ->get();

        return view('teacher-profile.index', compact('user', 'departments', 'majors', 'classes', 'assignments'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'major_id' => 'nullable|exists:majors,id',
        ]);

        $user->update($request->all());

        return redirect()->back()->with('success', 'Profile updated successfully');
    }

    public function assignSubject(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $user = Auth::user();

        $exists = TeacherAssignment::where('teacher_id', $user->id)
            ->where('section_id', $request->section_id)
            ->where('subject_id', $request->subject_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'This subject is already assigned to you for this section');
        }

        TeacherAssignment::create([
            'teacher_id' => $user->id,
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'subject_id' => $request->subject_id,
        ]);

        return redirect()->back()->with('success', 'Subject assigned successfully');
    }

    public function removeAssignment(TeacherAssignment $assignment)
    {
        $user = Auth::user();

        if ($assignment->teacher_id !== $user->id) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $assignment->delete();

        return redirect()->back()->with('success', 'Assignment removed successfully');
    }

    public function getSections($classId)
    {
        $sections = Section::where('class_id', $classId)->get();

        return response()->json($sections);
    }

    public function getSubjects($classId)
    {
        $subjects = Subject::where('class_id', $classId)->get();

        return response()->json($subjects);
    }
}
