<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\StudentEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamApiController extends Controller
{
    public function index(Request $request)
    {
        $exams = Exam::with('academicYear')
            ->when($request->academic_year_id, function($q) use ($request) {
                $q->where('academic_year_id', $request->academic_year_id);
            })
            ->paginate($request->per_page ?? 15);

        return response()->json($exams);
    }

    public function show(Exam $exam)
    {
        $exam->load(['schedules.subject', 'marks.student', 'marks.subject']);
        
        return response()->json($exam);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'academic_year_id' => 'required|exists:academic_years,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $exam = Exam::create($request->all());

        return response()->json(['message' => 'Exam created', 'exam' => $exam], 201);
    }

    public function marks(Request $request, Exam $exam)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $students = StudentEnrollment::where('section_id', $request->section_id)
            ->where('status', 'active')
            ->with('student')
            ->get();

        $marks = Mark::where('exam_id', $exam->id)
            ->where('subject_id', $request->subject_id)
            ->whereIn('student_id', $students->pluck('user_id'))
            ->get()
            ->keyBy('student_id');

        return response()->json([
            'students' => $students,
            'marks' => $marks,
        ]);
    }

    public function storeMark(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'subject_id' => 'required|exists:subjects,id',
            'student_id' => 'required|exists:users,id',
            'marks_obtained' => 'required|numeric',
            'remarks' => 'nullable|string',
        ]);

        $mark = Mark::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'exam_id' => $request->exam_id,
                'subject_id' => $request->subject_id,
            ],
            [
                'marks_obtained' => $request->marks_obtained,
                'remarks' => $request->remarks,
                'entered_by' => Auth::id(),
            ]
        );

        return response()->json(['message' => 'Mark saved', 'mark' => $mark]);
    }

    public function studentMarks(Request $request, $studentId)
    {
        $marks = Mark::where('student_id', $studentId)
            ->with('exam', 'subject')
            ->get();

        $totalMarks = $marks->sum('marks_obtained');
        $subjectCount = $marks->count();
        $average = $subjectCount > 0 ? round($totalMarks / $subjectCount, 2) : 0;

        return response()->json([
            'marks' => $marks,
            'total_marks' => $totalMarks,
            'average' => $average,
        ]);
    }
}