<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\StudentEnrollment;
use App\Models\Section;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $sectionId = $request->get('section_id');
        
        $sections = Section::with('clazz')->get();
        
        $attendances = collect([]);
        if ($sectionId && $date) {
            $attendances = Attendance::where('date', $date)
                ->where('section_id', $sectionId)
                ->with('student')
                ->get();
        }
        
        return view('attendance.index', compact('attendances', 'sections', 'date', 'sectionId'));
    }

    public function mark(Request $request)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'date' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.status' => 'required|in:present,absent,late',
        ]);

        $sectionId = $request->section_id;
        $date = $request->date;
        
        $students = StudentEnrollment::where('section_id', $sectionId)
            ->where('status', 'active')
            ->with('student')
            ->get();

        foreach ($students as $enrollment) {
            if (isset($request->attendances[$enrollment->user_id])) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $enrollment->user_id,
                        'section_id' => $sectionId,
                        'date' => $date,
                    ],
                    [
                        'status' => $request->attendances[$enrollment->user_id]['status'],
                        'remarks' => $request->attendances[$enrollment->user_id]['remarks'] ?? null,
                        'marked_by' => Auth::id(),
                    ]
                );
            }
        }

        return redirect()->route('attendance.index', ['section_id' => $sectionId, 'date' => $date])
            ->with('success', 'Attendance marked successfully');
    }

    public function report(Request $request)
    {
        $studentId = $request->get('student_id');
        $sectionId = $request->get('section_id');
        $fromDate = $request->get('from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', Carbon::today()->format('Y-m-d'));
        
        $sections = Section::with('clazz')->get();
        $students = User::where('role', 'student')->get();

        $query = Attendance::with('student', 'section.clazz')
            ->whereBetween('date', [$fromDate, $toDate]);

        if ($sectionId) {
            $query->where('section_id', $sectionId);
        }

        if ($studentId) {
            $query->where('student_id', $studentId);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(30);

        $stats = [
            'total' => $attendances->total(),
            'present' => Attendance::whereBetween('date', [$fromDate, $toDate])
                ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
                ->when($studentId, fn($q) => $q->where('student_id', $studentId))
                ->where('status', 'present')->count(),
            'absent' => Attendance::whereBetween('date', [$fromDate, $toDate])
                ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
                ->when($studentId, fn($q) => $q->where('student_id', $studentId))
                ->where('status', 'absent')->count(),
            'late' => Attendance::whereBetween('date', [$fromDate, $toDate])
                ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
                ->when($studentId, fn($q) => $q->where('student_id', $studentId))
                ->where('status', 'late')->count(),
        ];

        return view('attendance.report', compact('attendances', 'sections', 'students', 'stats', 'sectionId', 'studentId', 'fromDate', 'toDate'));
    }

    public function myAttendance()
    {
        $user = Auth::user();
        
        $attendances = Attendance::where('student_id', $user->id)
            ->orderBy('date', 'desc')
            ->paginate(30);
        
        $total = $attendances->total();
        $present = Attendance::where('student_id', $user->id)->where('status', 'present')->count();
        $absent = Attendance::where('student_id', $user->id)->where('status', 'absent')->count();
        $late = Attendance::where('student_id', $user->id)->where('status', 'late')->count();
        
        $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
        
        return view('attendance.my', compact('attendances', 'total', 'present', 'absent', 'late', 'percentage'));
    }
}