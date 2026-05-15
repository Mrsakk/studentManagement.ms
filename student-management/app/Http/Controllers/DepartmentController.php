<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Clazz;
use App\Models\Department;
use App\Models\Exam;
use App\Models\Major;
use App\Models\Mark;
use App\Models\Section;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('head')->latest()->paginate(10);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments',
            'description' => 'nullable|string',
        ]);

        Department::create($request->all());

        return redirect()->route('departments.index')->with('success', 'Department created successfully');
    }

    public function show(Department $department)
    {
        $department->load(['teachers.major', 'majors.students', 'teachers.teacherSections']);

        $majors = $department->majors()->with(['teachers', 'students'])->get();

        $classes = Clazz::with(['sections.studentEnrollments.student'])
            ->where('academic_year_id', function ($query) {
                $query->select('id')->from('academic_years')->where('is_active', true)->limit(1);
            })
            ->get();

        $sections = Section::with(['clazz', 'teacher', 'studentEnrollments.student'])
            ->whereHas('clazz', function ($q) {
                $q->where('academic_year_id', function ($sq) {
                    $sq->select('id')->from('academic_years')->where('is_active', true)->limit(1);
                });
            })
            ->get()
            ->filter(function ($section) use ($department) {
                $teachersInDept = $section->teacher && $section->teacher->department_id === $department->id;
                $studentsInDept = $section->studentEnrollments->contains(function ($enrollment) use ($department) {
                    return $enrollment->student && $enrollment->student->department_id === $department->id;
                });

                return $teachersInDept || $studentsInDept;
            })
            ->groupBy('class_id');

        return view('departments.show', compact('department', 'majors', 'classes', 'sections'));
    }

    public function classList(Department $department)
    {
        $activeAcademicYear = DB::table('academic_years')->where('is_active', true)->first();

        $classes = Clazz::with([
            'sections.teacher',
            'sections.studentEnrollments.student',
            'sections.attendances',
            'sections.teacherAssignments.subject',
        ])
            ->where('academic_year_id', $activeAcademicYear->id ?? 0)
            ->get()
            ->filter(function ($clazz) use ($department) {
                return $clazz->sections->contains(function ($section) use ($department) {
                    $teachersInDept = $section->teacher && $section->teacher->department_id === $department->id;
                    $studentsInDept = $section->studentEnrollments->contains(function ($enrollment) use ($department) {
                        return $enrollment->student && $enrollment->student->department_id === $department->id;
                    });

                    return $teachersInDept || $studentsInDept;
                });
            });

        $classStats = [];
        foreach ($classes as $clazz) {
            foreach ($clazz->sections as $section) {
                $studentIds = $section->studentEnrollments->pluck('student_id')->toArray();

                $totalStudents = count($studentIds);
                $totalAttendance = Attendance::where('section_id', $section->id)->count();
                $presentCount = Attendance::where('section_id', $section->id)->where('status', 'present')->count();
                $absentCount = Attendance::where('section_id', $section->id)->where('status', 'absent')->count();
                $marksCount = Mark::whereIn('student_id', $studentIds)->count();

                $classStats[$section->id] = [
                    'total_students' => $totalStudents,
                    'total_attendance' => $totalAttendance,
                    'present_count' => $presentCount,
                    'absent_count' => $absentCount,
                    'marks_count' => $marksCount,
                    'attendance_percentage' => $totalAttendance > 0 ? round(($presentCount / $totalAttendance) * 100, 1) : 0,
                ];
            }
        }

        return view('departments.class-list', compact('department', 'classes', 'classStats', 'activeAcademicYear'));
    }

    public function classDetails(Department $department, Section $section)
    {
        $section->load([
            'clazz',
            'clazz.academicYear',
            'teacher',
            'teacher.major',
            'studentEnrollments.student',
            'attendances.student',
            'teacherAssignments.subject',
        ]);

        $studentIds = $section->studentEnrollments->pluck('student_id')->toArray();

        $marks = Mark::whereIn('student_id', $studentIds)
            ->with(['student', 'exam', 'subject'])
            ->orderBy('created_at', 'desc')
            ->get();

        $exams = Exam::where('academic_year_id', $section->clazz->academic_year_id)->get();
        $subjects = Subject::where('class_id', $section->class_id)->get();

        $recentAttendances = Attendance::where('section_id', $section->id)
            ->whereIn('student_id', $studentIds)
            ->with('student')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        $absences = Attendance::where('section_id', $section->id)
            ->whereIn('student_id', $studentIds)
            ->where('status', 'absent')
            ->with('student')
            ->orderBy('date', 'desc')
            ->get();

        $attendanceStats = [];
        $studentGrades = [];

        foreach ($section->studentEnrollments as $enrollment) {
            if ($enrollment->student) {
                $studentId = $enrollment->student->id;

                $total = Attendance::where('section_id', $section->id)
                    ->where('student_id', $studentId)
                    ->count();
                $present = Attendance::where('section_id', $section->id)
                    ->where('student_id', $studentId)
                    ->where('status', 'present')
                    ->count();
                $absent = Attendance::where('section_id', $section->id)
                    ->where('student_id', $studentId)
                    ->where('status', 'absent')
                    ->count();
                $late = Attendance::where('section_id', $section->id)
                    ->where('student_id', $studentId)
                    ->where('status', 'late')
                    ->count();

                $attendanceStats[$studentId] = [
                    'total' => $total,
                    'present' => $present,
                    'absent' => $absent,
                    'late' => $late,
                    'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
                ];

                $studentMarks = Mark::where('student_id', $studentId)
                    ->whereIn('exam_id', $exams->pluck('id'))
                    ->get();

                $totalMarks = $studentMarks->sum('marks_obtained');
                $avgMarks = $studentMarks->count() > 0 ? round($totalMarks / $studentMarks->count(), 2) : 0;

                $studentGrades[$studentId] = [
                    'marks' => $studentMarks,
                    'total' => $totalMarks,
                    'average' => $avgMarks,
                    'count' => $studentMarks->count(),
                ];
            }
        }

        return view('departments.class-details', compact(
            'department', 'section', 'marks', 'recentAttendances',
            'attendanceStats', 'studentGrades', 'exams', 'subjects', 'absences'
        ));
    }

    public function classRoster(Department $department, Section $section)
    {
        $section->load([
            'clazz',
            'teacher',
            'studentEnrollments.student.department',
            'studentEnrollments.student.major',
        ]);

        $roster = $section->studentEnrollments()
            ->with(['student'])
            ->orderBy('enrollment_date', 'desc')
            ->get();

        return view('departments.class-roster', compact('department', 'section', 'roster'));
    }

    public function classAttendance(Department $department, Section $section, Request $request)
    {
        $section->load(['clazz', 'teacher']);

        $query = Attendance::where('section_id', $section->id)
            ->with('student');

        if ($request->has('date') && $request->date) {
            $query->whereDate('date', $request->date);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('student_id') && $request->student_id) {
            $query->where('student_id', $request->student_id);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(50);

        $studentIds = $section->studentEnrollments->pluck('student_id')->toArray();
        $students = StudentEnrollment::where('section_id', $section->id)
            ->with('student')
            ->get()
            ->pluck('student');

        $stats = [
            'total' => Attendance::where('section_id', $section->id)->count(),
            'present' => Attendance::where('section_id', $section->id)->where('status', 'present')->count(),
            'absent' => Attendance::where('section_id', $section->id)->where('status', 'absent')->count(),
            'late' => Attendance::where('section_id', $section->id)->where('status', 'late')->count(),
        ];

        return view('departments.class-attendance', compact('department', 'section', 'attendances', 'students', 'stats'));
    }

    public function classGrades(Department $department, Section $section, Request $request)
    {
        $section->load(['clazz', 'teacher']);

        $studentIds = $section->studentEnrollments->pluck('student_id')->toArray();

        $marksQuery = Mark::whereIn('student_id', $studentIds)
            ->with(['student', 'exam', 'subject']);

        if ($request->has('exam_id') && $request->exam_id) {
            $marksQuery->where('exam_id', $request->exam_id);
        }

        if ($request->has('subject_id') && $request->subject_id) {
            $marksQuery->where('subject_id', $request->subject_id);
        }

        $marks = $marksQuery->orderBy('created_at', 'desc')->paginate(50);

        $exams = Exam::where('academic_year_id', $section->clazz->academic_year_id)->get();
        $subjects = Subject::where('class_id', $section->class_id)->get();

        $studentGradeStats = [];
        foreach ($studentIds as $studentId) {
            $studentMarks = Mark::where('student_id', $studentId)->get();
            $studentGradeStats[$studentId] = [
                'total' => $studentMarks->sum('marks_obtained'),
                'average' => $studentMarks->count() > 0 ? round($studentMarks->sum('marks_obtained') / $studentMarks->count(), 2) : 0,
                'count' => $studentMarks->count(),
            ];
        }

        return view('departments.class-grades', compact('department', 'section', 'marks', 'exams', 'subjects', 'studentGradeStats'));
    }

    public function classAbsences(Department $department, Section $section, Request $request)
    {
        $section->load(['clazz', 'teacher']);

        $studentIds = $section->studentEnrollments->pluck('student_id')->toArray();

        $query = Attendance::where('section_id', $section->id)
            ->whereIn('student_id', $studentIds)
            ->where('status', 'absent')
            ->with('student');

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->has('student_id') && $request->student_id) {
            $query->where('student_id', $request->student_id);
        }

        $absences = $query->orderBy('date', 'desc')->paginate(50);

        $absenceStats = [];
        foreach ($section->studentEnrollments as $enrollment) {
            if ($enrollment->student) {
                $count = Attendance::where('section_id', $section->id)
                    ->where('student_id', $enrollment->student->id)
                    ->where('status', 'absent')
                    ->count();

                $absenceStats[$enrollment->student->id] = $count;
            }
        }

        return view('departments.class-absences', compact('department', 'section', 'absences', 'absenceStats'));
    }

    public function studentEnrollment(Request $request, Department $department)
    {
        $search = $request->get('search');
        $major_id = $request->get('major_id');

        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        $sections = Section::with(['clazz', 'teacher'])
            ->whereHas('clazz', function ($q) use ($activeAcademicYear) {
                $q->where('academic_year_id', $activeAcademicYear->id ?? 0);
            })
            ->get()
            ->filter(function ($section) use ($department) {
                $teachersInDept = $section->teacher && $section->teacher->department_id === $department->id;

                return $teachersInDept;
            });

        $students = User::where('role', 'student')
            ->where('department_id', $department->id)
            ->with(['major', 'studentEnrollments' => function ($q) use ($activeAcademicYear) {
                $q->where('academic_year_id', $activeAcademicYear->id ?? 0);
            }])
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($major_id, function ($q) use ($major_id) {
                $q->where('major_id', $major_id);
            })
            ->paginate(20);

        $majors = Major::where('department_id', $department->id)->get();

        return view('departments.student-enrollment', compact('department', 'students', 'sections', 'majors', 'activeAcademicYear'));
    }

    public function enrollStudent(Request $request, Department $department)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        $existingEnrollment = StudentEnrollment::where('user_id', $request->user_id)
            ->where('academic_year_id', $activeAcademicYear->id ?? 0)
            ->first();

        if ($existingEnrollment) {
            $existingEnrollment->update([
                'section_id' => $request->section_id,
            ]);
            $message = 'Student enrollment updated successfully';
        } else {
            $studentId = 'STU-'.strtoupper(Str::random(8));

            StudentEnrollment::create([
                'user_id' => $request->user_id,
                'section_id' => $request->section_id,
                'academic_year_id' => $activeAcademicYear->id ?? 0,
                'student_id' => $studentId,
                'enrollment_date' => now(),
                'status' => 'active',
            ]);
            $message = 'Student enrolled successfully';
        }

        return redirect()->back()->with('success', $message);
    }

    public function bulkEnroll(Request $request, Department $department)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:users,id',
        ]);

        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        foreach ($request->student_ids as $userId) {
            $existingEnrollment = StudentEnrollment::where('user_id', $userId)
                ->where('academic_year_id', $activeAcademicYear->id ?? 0)
                ->first();

            if ($existingEnrollment) {
                $existingEnrollment->update([
                    'section_id' => $request->section_id,
                ]);
            } else {
                $studentId = 'STU-'.strtoupper(Str::random(8));

                StudentEnrollment::create([
                    'user_id' => $userId,
                    'section_id' => $request->section_id,
                    'academic_year_id' => $activeAcademicYear->id ?? 0,
                    'student_id' => $studentId,
                    'enrollment_date' => now(),
                    'status' => 'active',
                ]);
            }
        }

        return redirect()->back()->with('success', 'Students enrolled successfully');
    }

    public function unEnrollStudent(Request $request, Department $department, User $student)
    {
        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        $enrollment = StudentEnrollment::where('user_id', $student->id)
            ->where('academic_year_id', $activeAcademicYear->id ?? 0)
            ->first();

        if ($enrollment) {
            $enrollment->delete();

            return redirect()->back()->with('success', 'Student removed from class');
        }

        return redirect()->back()->with('error', 'Enrollment not found');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments,code,'.$department->id,
            'description' => 'nullable|string',
        ]);

        $department->update($request->all());

        return redirect()->route('departments.index')->with('success', 'Department updated successfully');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Department deleted successfully');
    }
}
