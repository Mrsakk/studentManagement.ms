<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Clazz;
use App\Models\Department;
use App\Models\Major;
use App\Models\Section;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);
        $departmentId = $request->get('department_id');

        $classes = Clazz::where('academic_year_id', $academicYearId)
            ->when($departmentId, function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })
            ->with(['sections', 'subjects', 'department', 'major', 'sections.enrollments.student'])
            ->get();

        $academicYears = AcademicYear::all();
        $departments = Department::all();
        $majors = Major::all();

        return view('classes.index', compact('classes', 'academicYears', 'academicYearId', 'departments', 'majors', 'departmentId'));
    }

    public function sectionsIndex()
    {
        $classes = Clazz::all();

        return view('sections.index', compact('classes'));
    }

    public function subjectsIndex(Request $request)
    {
        $department_id = $request->get('department_id');
        $class_id = $request->get('class_id');

        $classes = Clazz::all();
        $departments = Department::all();

        $subjects = Subject::with(['clazz', 'teacher'])
            ->when($class_id, function ($q) use ($class_id) {
                $q->where('class_id', $class_id);
            })
            ->latest()
            ->get();

        return view('subjects.index', compact('classes', 'departments', 'subjects'));
    }

    public function storeClass(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'numeric_name' => 'required|string|max:255',
            'academic_year_id' => 'required|exists:academic_years,id',
            'department_id' => 'nullable|exists:departments,id',
            'major_id' => 'nullable|exists:majors,id',
        ]);

        Clazz::create($request->all());

        return redirect()->route('classes.index')->with('success', 'Class created successfully');
    }

    public function updateClass(Request $request, Clazz $clazz)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'numeric_name' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'major_id' => 'nullable|exists:majors,id',
        ]);

        $clazz->update($request->all());

        return redirect()->route('classes.index')->with('success', 'Class updated successfully');
    }

    public function destroyClass(Clazz $clazz)
    {
        $clazz->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted successfully');
    }

    public function storeSection(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'teacher_id' => 'nullable|exists:users,id',
        ]);

        Section::create($request->all());

        return redirect()->route('classes.index')->with('success', 'Section created successfully');
    }

    public function updateSection(Request $request, Section $section)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'teacher_id' => 'nullable|exists:users,id',
        ]);

        $section->update($request->all());

        return redirect()->route('classes.index')->with('success', 'Section updated successfully');
    }

    public function destroySection(Section $section)
    {
        $section->delete();

        return redirect()->route('classes.index')->with('success', 'Section deleted successfully');
    }

    public function storeSubject(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:subjects',
            'class_id' => 'required|exists:classes,id',
            'teacher_id' => 'nullable|exists:users,id',
            'pass_mark' => 'nullable|integer|min:0',
            'full_mark' => 'nullable|integer|min:0',
        ]);

        Subject::create($request->all());

        return redirect()->route('classes.index')->with('success', 'Subject created successfully');
    }

    public function updateSubject(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:subjects,code,'.$subject->id,
            'teacher_id' => 'nullable|exists:users,id',
            'pass_mark' => 'nullable|integer|min:0',
            'full_mark' => 'nullable|integer|min:0',
        ]);

        $subject->update($request->all());

        return redirect()->route('classes.index')->with('success', 'Subject updated successfully');
    }

    public function destroySubject(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('classes.index')->with('success', 'Subject deleted successfully');
    }

    public function getStudents(Request $request)
    {
        $departmentId = $request->get('department_id');
        $majorId = $request->get('major_id');
        $sectionId = $request->get('section_id');

        $students = User::where('role', 'student')
            ->with('major')
            ->when($departmentId, function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })
            ->when($majorId, function ($q) use ($majorId) {
                $q->where('major_id', $majorId);
            })
            ->get();

        $enrolledStudentIds = [];
        if ($sectionId) {
            $section = Section::with('enrollments')->find($sectionId);
            $enrolledStudentIds = $section?->enrollments->pluck('user_id')->toArray() ?? [];
        }

        return response()->json([
            'students' => $students,
            'enrolled_student_ids' => $enrolledStudentIds,
        ]);
    }

    public function enrollStudent(Request $request, Section $section)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        $existingEnrollment = StudentEnrollment::where('user_id', $request->user_id)
            ->where('academic_year_id', $activeAcademicYear?->id)
            ->first();

        if ($existingEnrollment) {
            $existingEnrollment->update([
                'section_id' => $section->id,
            ]);
            $message = 'Student enrollment updated successfully';
        } else {
            $studentId = 'STU-'.strtoupper(Str::random(8));

            StudentEnrollment::create([
                'user_id' => $request->user_id,
                'section_id' => $section->id,
                'academic_year_id' => $activeAcademicYear?->id,
                'student_id' => $studentId,
                'enrollment_date' => now(),
                'status' => 'active',
            ]);
            $message = 'Student enrolled successfully';
        }

        return redirect()->back()->with('success', $message);
    }

    public function bulkEnroll(Request $request, Section $section)
    {
        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:users,id',
        ]);

        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        foreach ($request->student_ids as $userId) {
            $existingEnrollment = StudentEnrollment::where('user_id', $userId)
                ->where('academic_year_id', $activeAcademicYear?->id)
                ->first();

            if ($existingEnrollment) {
                $existingEnrollment->update([
                    'section_id' => $section->id,
                ]);
            } else {
                $studentId = 'STU-'.strtoupper(Str::random(8));

                StudentEnrollment::create([
                    'user_id' => $userId,
                    'section_id' => $section->id,
                    'academic_year_id' => $activeAcademicYear?->id,
                    'student_id' => $studentId,
                    'enrollment_date' => now(),
                    'status' => 'active',
                ]);
            }
        }

        return redirect()->back()->with('success', 'Students enrolled successfully');
    }

    public function unenrollStudent(Request $request, Section $section)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        StudentEnrollment::where('user_id', $request->user_id)
            ->where('section_id', $section->id)
            ->where('academic_year_id', $activeAcademicYear?->id)
            ->delete();

        return redirect()->back()->with('success', 'Student unenrolled successfully');
    }
}
