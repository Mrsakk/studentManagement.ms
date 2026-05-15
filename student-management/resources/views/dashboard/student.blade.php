@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Student Dashboard</h1>
            <p class="text-muted mb-0">Welcome, {{ auth()->user()->name }}!</p>
        </div>
    </div>
</div>

@if($enrollment)
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $enrollment->student_id }}</div>
                    <div class="stat-label">Student ID</div>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="fas fa-id-card"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $enrollment->section->clazz->name }} - {{ $enrollment->section->name }}</div>
                    <div class="stat-label">Class & Section</div>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="fas fa-school"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    @if($attendance)
                        <div class="stat-value text-success"><i class="fas fa-check-circle"></i></div>
                        <div class="stat-label">Today's Status: Present</div>
                    @else
                        <div class="stat-value text-warning"><i class="fas fa-minus-circle"></i></div>
                        <div class="stat-label">Not Marked</div>
                    @endif
                </div>
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="fas fa-clipboard-check"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $totalAttendance > 0 ? round(($attendances->where('status', 'present')->count() / $totalAttendance) * 100) : 0 }}%</div>
                    <div class="stat-label">Attendance</div>
                </div>
                <div class="stat-icon bg-info-subtle text-info">
                    <i class="fas fa-percentage"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-star me-2"></i>Recent Marks</span>
                <a href="{{ route('exams.my-marks') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Exam</th>
                                <th>Marks</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($marks as $mark)
                            <tr>
                                <td>{{ $mark->subject->name }}</td>
                                <td>{{ $mark->exam->name }}</td>
                                <td>{{ $mark->marks_obtained }}/{{ $mark->subject->full_mark }}</td>
                                <td>
                                    @if($mark->marks_obtained >= $mark->subject->pass_mark)
                                        <span class="badge bg-success">Pass</span>
                                    @else
                                        <span class="badge bg-danger">Fail</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">No marks yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        @if($fees->count() > 0)
        <div class="card">
            <div class="card-header">
                <i class="fas fa-money-bill-wave me-2"></i>Pending Fees
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Fee Type</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fees as $fee)
                            <tr>
                                <td>{{ $fee->feeStructure->feeCategory->name }}</td>
                                <td>${{ number_format($fee->due_amount, 2) }}</td>
                                <td>{{ $fee->due_date->format('M d, Y') }}</td>
                                <td>
                                    @if($fee->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-info">Partial</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bullhorn me-2"></i>Notices
            </div>
            <div class="card-body p-0">
                @forelse($notices as $notice)
                <div class="p-3 border-bottom">
                    <h6 class="mb-1">{{ $notice->title }}</h6>
                    <small class="text-muted">{{ Str::limit($notice->content, 60) }}</small>
                    <div class="mt-2">
                        <small class="text-muted"><i class="far fa-calendar me-1"></i>{{ $notice->created_at->format('M d') }}</small>
                    </div>
                </div>
                @empty
                <div class="p-3 text-center text-muted">No notices</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@else
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle me-2"></i>You are not enrolled in any class yet. Please contact the administration.
</div>
@endif
@endsection