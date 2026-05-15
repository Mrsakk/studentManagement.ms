@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Teacher Dashboard</h1>
            <p class="text-muted mb-0">Welcome, {{ auth()->user()->name }}!</p>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $assignedSections->count() }}</div>
                    <div class="stat-label">Assigned Classes</div>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="fas fa-clipboard-list"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $studentCount }}</div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $todayAttendance }}</div>
                    <div class="stat-label">Today's Attendance</div>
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
                    <div class="stat-value">{{ $recentNotices->count() }}</div>
                    <div class="stat-label">Notices</div>
                </div>
                <div class="stat-icon bg-info-subtle text-info">
                    <i class="fas fa-bullhorn"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-clipboard-list me-2"></i>My Assigned Classes
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Students</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignedSections as $section)
                            <tr>
                                <td>{{ $section->clazz->name }}</td>
                                <td>{{ $section->name }}</td>
                                <td>{{ $section->students->count() }}</td>
                                <td>
                                    <a href="{{ route('attendance.index', ['section_id' => $section->id]) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-clipboard-check me-1"></i> Mark Attendance
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">No classes assigned yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bullhorn me-2"></i>Recent Notices
            </div>
            <div class="card-body p-0">
                @forelse($recentNotices as $notice)
                <div class="p-3 border-bottom">
                    <h6 class="mb-1">{{ $notice->title }}</h6>
                    <small class="text-muted">{{ Str::limit($notice->content, 80) }}</small>
                    <div class="mt-2">
                        <small class="text-muted"><i class="far fa-calendar me-1"></i>{{ $notice->created_at->format('M d, Y') }}</small>
                    </div>
                </div>
                @empty
                <div class="p-3 text-center text-muted">No notices</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection