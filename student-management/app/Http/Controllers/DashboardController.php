<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Clazz;
use App\Models\FeeInvoice;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\Section;
use App\Models\StudentEnrollment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isTeacher()) {
            return $this->teacherDashboard();
        } elseif ($user->isStudent()) {
            return $this->studentDashboard();
        } elseif ($user->isParent()) {
            return $this->parentDashboard();
        }

        return redirect('/');
    }

    protected function adminDashboard()
    {
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = Clazz::count();
        $totalSections = Section::count();

        $recentStudents = User::where('role', 'student')->latest()->take(5)->get();
        $recentTeachers = User::where('role', 'teacher')->latest()->take(5)->get();
        $recentNotices = Notice::where('is_active', true)->latest()->take(5)->get();

        $todayAttendance = Attendance::where('date', Carbon::today())->count();
        $totalAttendance = Attendance::where('date', '>=', Carbon::now()->startOfMonth())->count();

        $pendingFees = FeeInvoice::where('status', 'pending')->count();

        return view('dashboard.admin', compact(
            'totalStudents', 'totalTeachers', 'totalClasses', 'totalSections',
            'recentStudents', 'recentTeachers', 'recentNotices', 'todayAttendance', 'totalAttendance', 'pendingFees'
        ));
    }

    protected function teacherDashboard()
    {
        $user = Auth::user();

        $assignedSections = Section::where('teacher_id', $user->id)->get();
        $sectionIds = $assignedSections->pluck('id');

        $studentCount = StudentEnrollment::whereIn('section_id', $sectionIds)->count();

        $todayAttendance = Attendance::whereIn('section_id', $sectionIds)
            ->where('date', Carbon::today())->count();

        $recentNotices = Notice::where('is_active', true)
            ->whereIn('publish_to', ['all', 'teachers'])
            ->latest()->take(5)->get();

        return view('dashboard.teacher', compact(
            'assignedSections', 'studentCount', 'todayAttendance', 'recentNotices'
        ));
    }

    protected function studentDashboard()
    {
        $user = Auth::user();

        $enrollment = $user->currentEnrollment();

        $attendance = null;
        $totalAttendance = null;
        if ($enrollment) {
            $attendance = Attendance::where('student_id', $user->id)
                ->where('date', Carbon::today())->first();
            $totalAttendance = Attendance::where('student_id', $user->id)->count();
        }

        $marks = Mark::where('student_id', $user->id)->with('exam', 'subject')->latest()->take(10)->get();

        $notices = Notice::where('is_active', true)
            ->whereIn('publish_to', ['all', 'students'])
            ->latest()->take(5)->get();

        $fees = FeeInvoice::where('student_id', $user->id)->where('status', '!=', 'paid')->get();

        return view('dashboard.student', compact(
            'enrollment', 'attendance', 'totalAttendance', 'marks', 'notices', 'fees'
        ));
    }

    protected function parentDashboard()
    {
        $user = Auth::user();

        $children = $user->children()->with(['studentEnrollments' => function ($q) {
            $q->where('status', 'active');
        }])->get();

        $childData = [];
        foreach ($children as $child) {
            $enrollment = $child->studentEnrollments->first();

            $attendanceCount = Attendance::where('student_id', $child->id)->count();
            $presentCount = Attendance::where('student_id', $child->id)->where('status', 'present')->count();

            $avgMarks = Mark::where('student_id', $child->id)->avg('marks_obtained');

            $fees = FeeInvoice::where('student_id', $child->id)->where('status', '!=', 'paid')->sum('due_amount');

            $childData[] = [
                'child' => $child,
                'enrollment' => $enrollment,
                'attendance' => $attendanceCount > 0 ? round(($presentCount / $attendanceCount) * 100) : 0,
                'avg_marks' => round($avgMarks ?? 0, 2),
                'pending_fees' => $fees,
            ];
        }

        $notices = Notice::where('is_active', true)
            ->whereIn('publish_to', ['all', 'parents'])
            ->latest()->take(5)->get();

        return view('dashboard.parent', compact('childData', 'notices'));
    }
}
