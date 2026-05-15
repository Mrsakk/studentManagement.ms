<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\Section;
use App\Models\StudentEnrollment;
use App\Models\TeacherAssignment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $assignments = TeacherAssignment::where('teacher_id', $user->id)
            ->with(['subject', 'section.clazz'])
            ->get();

        $sections = $assignments->pluck('section')->unique('id');

        $todayAttendance = Attendance::whereDate('date', Carbon::today())
            ->whereHas('section', function ($q) use ($user) {
                $q->where('teacher_id', $user->id);
            })
            ->count();

        $recentMarks = Mark::whereHas('subject', function ($q) use ($user) {
            $q->whereHas('clazz', function ($q2) use ($user) {
                $q2->whereHas('sections', function ($q3) use ($user) {
                    $q3->where('teacher_id', $user->id);
                });
            });
        })->where('entered_by', $user->id)->count();

        return view('teacher-dashboard.index', compact('assignments', 'sections', 'todayAttendance', 'recentMarks'));
    }

    public function myClass(Request $request, Section $section)
    {
        $user = Auth::user();

        $section->load(['clazz', 'teacher', 'teacherAssignments.subject', 'studentEnrollments.student']);

        $subjectId = $request->get('subject_id');
        $examId = $request->get('exam_id');

        $subjects = TeacherAssignment::where('section_id', $section->id)
            ->where('teacher_id', $user->id)
            ->with('subject')
            ->get()
            ->pluck('subject');

        $exams = Exam::where('academic_year_id', $section->clazz->academic_year_id)->get();

        $students = StudentEnrollment::where('section_id', $section->id)
            ->where('status', 'active')
            ->with('student')
            ->get();

        $marks = collect([]);
        $attendances = collect([]);

        if ($subjectId && $examId) {
            $marks = Mark::where('exam_id', $examId)
                ->where('subject_id', $subjectId)
                ->whereIn('student_id', $students->pluck('user_id'))
                ->get()
                ->keyBy('student_id');
        }

        if ($request->has('attendance_date')) {
            $attendances = Attendance::where('section_id', $section->id)
                ->whereDate('date', $request->attendance_date)
                ->whereIn('student_id', $students->pluck('user_id'))
                ->get()
                ->keyBy('student_id');
        }

        return view('teacher-dashboard.my-class', compact('section', 'subjects', 'exams', 'students', 'marks', 'attendances', 'subjectId', 'examId'));
    }

    public function markAttendance(Request $request, Section $section)
    {
        $request->validate([
            'date' => 'required|date',
            'attendances' => 'required|array',
        ]);

        $user = Auth::user();

        foreach ($request->attendances as $studentId => $data) {
            if (! isset($data['status'])) {
                continue;
            }

            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'section_id' => $section->id,
                    'date' => $request->date,
                ],
                [
                    'status' => $data['status'],
                    'remarks' => $data['remarks'] ?? null,
                    'marked_by' => $user->id,
                ]
            );
        }

        return redirect()->back()->with('success', 'Attendance marked successfully');
    }

    public function saveMarks(Request $request, Section $section)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'subject_id' => 'required|exists:subjects,id',
            'marks' => 'required|array',
        ]);

        $user = Auth::user();

        foreach ($request->marks as $studentId => $data) {
            if (isset($data['marks_obtained']) && $data['marks_obtained'] !== '') {
                Mark::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'exam_id' => $request->exam_id,
                        'subject_id' => $request->subject_id,
                    ],
                    [
                        'marks_obtained' => $data['marks_obtained'],
                        'remarks' => $data['remarks'] ?? null,
                        'entered_by' => $user->id,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Marks saved successfully');
    }

    public function exportStudents(Section $section, $type = 'csv')
    {
        $students = StudentEnrollment::where('section_id', $section->id)
            ->where('status', 'active')
            ->with('student.department', 'student.major')
            ->get();

        $section->load('clazz');

        $filename = 'students_'.$section->clazz->name.'_section_'.$section->name.'_'.date('Y-m-d');

        if ($type === 'excel' || $type === 'csv') {
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="'.$filename.'.csv"');

            $output = fopen('php://output', 'w');

            fputcsv($output, [
                'No',
                'Student ID',
                'Name',
                'Email',
                'Gender',
                'Phone',
                'Department',
                'Major',
                'Enrollment Date',
                'Status',
            ]);

            foreach ($students as $index => $enrollment) {
                $student = $enrollment->student;
                fputcsv($output, [
                    $index + 1,
                    $enrollment->student_id,
                    $student->name,
                    $student->email,
                    $student->gender === 'male' ? 'Male' : 'Female',
                    $student->phone ?? '',
                    $student->department->name ?? '',
                    $student->major->name ?? '',
                    $enrollment->enrollment_date,
                    $enrollment->status,
                ]);
            }

            fclose($output);
            exit;
        }
    }

    public function exportAttendance(Section $section, Request $request)
    {
        $fromDate = $request->get('from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', Carbon::now()->format('Y-m-d'));

        $students = StudentEnrollment::where('section_id', $section->id)
            ->where('status', 'active')
            ->with('student')
            ->get();

        $attendances = Attendance::where('section_id', $section->id)
            ->whereBetween('date', [$fromDate, $toDate])
            ->get()
            ->groupBy('student_id');

        $section->load('clazz');

        $filename = 'attendance_'.$section->clazz->name.'_'.$fromDate.'_to_'.$toDate;

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$filename.'.csv"');

        $output = fopen('php://output', 'w');

        $dates = [];
        for ($date = Carbon::parse($fromDate); $date->lte(Carbon::parse($toDate)); $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }

        $header = ['No', 'Student ID', 'Name'];
        foreach ($dates as $date) {
            $header[] = Carbon::parse($date)->format('d/m');
        }
        $header[] = 'Present';
        $header[] = 'Absent';
        $header[] = 'Percentage';

        fputcsv($output, $header);

        foreach ($students as $index => $enrollment) {
            $student = $enrollment->student;
            $row = [
                $index + 1,
                $enrollment->student_id,
                $student->name,
            ];

            $present = 0;
            $absent = 0;

            foreach ($dates as $date) {
                $status = $attendances->get($student->id, collect())->firstWhere('date', $date);
                if ($status) {
                    $row[] = $status->status === 'present' ? 'P' : ($status->status === 'absent' ? 'A' : 'L');
                    if ($status->status === 'present') {
                        $present++;
                    }
                    if ($status->status === 'absent') {
                        $absent++;
                    }
                } else {
                    $row[] = '-';
                }
            }

            $total = $present + $absent;
            $percentage = $total > 0 ? round(($present / $total) * 100, 1) : 0;
            $row[] = $present;
            $row[] = $absent;
            $row[] = $percentage.'%';

            fputcsv($output, $row);
        }

        fclose($output);
        exit;
    }

    public function exportMarks(Section $section, Request $request)
    {
        $examId = $request->get('exam_id');

        if (! $examId) {
            return redirect()->back()->with('error', 'Please select an exam');
        }

        $exam = Exam::find($examId);

        $students = StudentEnrollment::where('section_id', $section->id)
            ->where('status', 'active')
            ->with('student')
            ->get();

        $subjects = TeacherAssignment::where('section_id', $section->id)
            ->with('subject')
            ->get()
            ->pluck('subject');

        $marks = Mark::where('exam_id', $examId)
            ->whereIn('student_id', $students->pluck('user_id'))
            ->get()
            ->groupBy('student_id');

        $section->load('clazz');

        $filename = 'marks_'.$section->clazz->name.'_'.$exam->name;

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$filename.'.csv"');

        $output = fopen('php://output', 'w');

        $header = ['No', 'Student ID', 'Name'];
        foreach ($subjects as $subject) {
            $header[] = $subject->name;
        }
        $header[] = 'Total';
        $header[] = 'Average';

        fputcsv($output, $header);

        foreach ($students as $index => $enrollment) {
            $student = $enrollment->student;
            $row = [
                $index + 1,
                $enrollment->student_id,
                $student->name,
            ];

            $total = 0;
            $count = 0;

            foreach ($subjects as $subject) {
                $mark = $marks->get($student->id, collect())->firstWhere('subject_id', $subject->id);
                if ($mark) {
                    $row[] = $mark->marks_obtained;
                    $total += $mark->marks_obtained;
                    $count++;
                } else {
                    $row[] = '-';
                }
            }

            $avg = $count > 0 ? round($total / $count, 2) : 0;
            $row[] = $total;
            $row[] = $avg;

            fputcsv($output, $row);
        }

        fclose($output);
        exit;
    }
}
