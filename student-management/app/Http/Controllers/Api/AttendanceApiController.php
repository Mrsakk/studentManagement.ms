<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\StudentEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceApiController extends Controller
{
    public function index(Request $request)
    {
        $attendances = Attendance::with('student', 'section.clazz')
            ->when($request->section_id, function($q) use ($request) {
                $q->where('section_id', $request->section_id);
            })
            ->when($request->date, function($q) use ($request) {
                $q->where('date', $request->date);
            })
            ->when($request->student_id, function($q) use ($request) {
                $q->where('student_id', $request->student_id);
            })
            ->paginate($request->per_page ?? 15);

        return response()->json($attendances);
    }

    public function store(Request $request)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'date' => 'required|date',
            'student_id' => 'required|exists:users,id',
            'status' => 'required|in:present,absent,late',
            'remarks' => 'nullable|string',
        ]);

        $attendance = Attendance::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'section_id' => $request->section_id,
                'date' => $request->date,
            ],
            [
                'status' => $request->status,
                'remarks' => $request->remarks,
                'marked_by' => Auth::id(),
            ]
        );

        return response()->json(['message' => 'Attendance marked', 'attendance' => $attendance], 201);
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'date' => 'required|date',
            'attendances' => 'required|array',
        ]);

        $date = $request->date;
        $sectionId = $request->section_id;
        $markedBy = Auth::id();

        $students = StudentEnrollment::where('section_id', $sectionId)
            ->where('status', 'active')
            ->pluck('user_id');

        foreach ($students as $studentId) {
            if (isset($request->attendances[$studentId])) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'section_id' => $sectionId,
                        'date' => $date,
                    ],
                    [
                        'status' => $request->attendances[$studentId]['status'],
                        'remarks' => $request->attendances[$studentId]['remarks'] ?? null,
                        'marked_by' => $markedBy,
                    ]
                );
            }
        }

        return response()->json(['message' => 'Bulk attendance marked successfully']);
    }

    public function report(Request $request)
    {
        $studentId = $request->get('student_id');
        $sectionId = $request->get('section_id');
        $fromDate = $request->get('from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', Carbon::today()->format('Y-m-d'));

        $query = Attendance::whereBetween('date', [$fromDate, $toDate]);

        if ($sectionId) {
            $query->where('section_id', $sectionId);
        }

        if ($studentId) {
            $query->where('student_id', $studentId);
        }

        $total = $query->count();
        $present = (clone $query)->where('status', 'present')->count();
        $absent = (clone $query)->where('status', 'absent')->count();
        $late = (clone $query)->where('status', 'late')->count();

        $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;

        return response()->json([
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'percentage' => $percentage,
            'from_date' => $fromDate,
            'to_date' => $toDate,
        ]);
    }
}