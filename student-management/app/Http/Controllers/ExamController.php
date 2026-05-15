<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\Mark;
use App\Models\Section;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('academicYear')->latest()->paginate(10);

        return view('exams.index', compact('exams'));
    }

    public function create()
    {
        $academicYears = AcademicYear::where('is_active', true)->get();

        return view('exams.create', compact('academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'academic_year_id' => 'required|exists:academic_years,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
        ]);

        Exam::create($request->all());

        return redirect()->route('exams.index')->with('success', 'Exam created successfully');
    }

    public function show(Exam $exam)
    {
        $exam->load(['schedules.subject', 'marks.student']);

        return view('exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $academicYears = AcademicYear::where('is_active', true)->get();

        return view('exams.edit', compact('exam', 'academicYears'));
    }

    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'academic_year_id' => 'required|exists:academic_years,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
        ]);

        $exam->update($request->all());

        return redirect()->route('exams.index')->with('success', 'Exam updated successfully');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();

        return redirect()->route('exams.index')->with('success', 'Exam deleted successfully');
    }

    public function schedule(Exam $exam)
    {
        $subjects = Subject::where('class_id', $exam->academicYear->classes->first()?->id ?? 0)->get();

        $schedules = $exam->schedules()->with('subject')->get();

        return view('exams.schedule', compact('exam', 'subjects', 'schedules'));
    }

    public function storeSchedule(Request $request, Exam $exam)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'room' => 'nullable|string|max:50',
        ]);

        ExamSchedule::create([
            'exam_id' => $exam->id,
            'subject_id' => $request->subject_id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'room' => $request->room,
        ]);

        return redirect()->route('exams.schedule', $exam->id)->with('success', 'Schedule added successfully');
    }

    public function marks(Exam $exam, Request $request)
    {
        $sectionId = $request->get('section_id');

        $sections = Section::whereHas('clazz', function ($q) use ($exam) {
            $q->where('academic_year_id', $exam->academic_year_id);
        })->with('clazz')->get();

        $subjects = Subject::whereHas('clazz', function ($q) use ($exam) {
            $q->where('academic_year_id', $exam->academic_year_id);
        })->get();

        $students = collect([]);
        $marks = collect([]);

        if ($sectionId) {
            $students = StudentEnrollment::where('section_id', $sectionId)
                ->where('status', 'active')
                ->with('student')
                ->get();

            $marks = Mark::where('exam_id', $exam->id)
                ->whereIn('student_id', $students->pluck('user_id'))
                ->get()
                ->keyBy(fn ($m) => $m->student_id.'-'.$m->subject_id);
        }

        return view('exams.marks', compact('exam', 'sections', 'subjects', 'students', 'marks', 'sectionId'));
    }

    public function storeMarks(Request $request, Exam $exam)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'marks' => 'required|array',
        ]);

        $subjectId = $request->subject_id;

        foreach ($request->marks as $studentId => $markData) {
            if (isset($markData['marks_obtained']) && $markData['marks_obtained'] !== '') {
                Mark::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'exam_id' => $exam->id,
                        'subject_id' => $subjectId,
                    ],
                    [
                        'marks_obtained' => $markData['marks_obtained'],
                        'remarks' => $markData['remarks'] ?? null,
                        'entered_by' => Auth::id(),
                    ]
                );
            }
        }

        return redirect()->route('exams.marks', [$exam->id, 'section_id' => $request->section_id])
            ->with('success', 'Marks saved successfully');
    }

    public function myMarks()
    {
        $user = Auth::user();

        $marks = Mark::where('student_id', $user->id)
            ->with('exam', 'subject')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('exams.my-marks', compact('marks'));
    }

    public function reportCard(Request $request)
    {
        $examId = $request->get('exam_id');
        $studentId = $request->get('student_id');

        $exams = Exam::all();

        if (! $examId || ! $studentId) {
            return view('exams.report-card', compact('exams'))->with('error', 'Please select exam and student');
        }

        $marks = Mark::where('exam_id', $examId)
            ->where('student_id', $studentId)
            ->with('subject')
            ->get();

        $student = User::find($studentId);

        $totalMarks = $marks->sum('marks_obtained');
        $fullMarks = $marks->sum(fn ($m) => $m->subject->full_mark);
        $percentage = $fullMarks > 0 ? round(($totalMarks / $fullMarks) * 100, 2) : 0;

        return view('exams.report-card', compact('exams', 'marks', 'student', 'totalMarks', 'percentage', 'examId', 'studentId'));
    }
}
