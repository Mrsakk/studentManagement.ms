@extends('layouts.app')

@section('content')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 32px;
        color: white;
        margin-bottom: 24px;
    }
    
    .welcome-text { font-size: 0.875rem; opacity: 0.9; }
    .welcome-name { font-size: 2rem; font-weight: 700; margin-bottom: 4px; }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
    
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .stat-value { font-size: 2rem; font-weight: 700; color: #1e293b; line-height: 1.2; }
    .stat-label { font-size: 0.875rem; color: #64748b; margin-top: 4px; }
    
    .bg-students { background: #e0e7ff; color: #4f46e5; }
    .bg-teachers { background: #d1fae5; color: #065f46; }
    .bg-classes { background: #fef3c7; color: #d97706; }
    .bg-fees { background: #fee2e2; color: #991b1b; }
    
    .data-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    
    .data-card-header {
        background: #f8fafc;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .data-card-body { padding: 0; }
    
    .table-custom thead th { border: none; padding: 14px 16px; font-weight: 600; color: #475569; font-size: 0.75rem; text-transform: uppercase; background: #f8fafc; }
    .table-custom tbody td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; }
    .table-custom tbody tr:hover { background: #f8fafc; }
    
    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .badge-status { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
    .badge-active { background: #d1fae5; color: #065f46; }
    .badge-info { background: #e0e7ff; color: #4f46e5; }
    
    .attendance-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    
    .attendance-header { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #1e293b; }
    .attendance-body { padding: 20px; }
    
    .attendance-stat { text-align: center; }
    .attendance-stat .number { font-size: 2rem; font-weight: 700; }
    .attendance-stat .label { font-size: 0.875rem; color: #64748b; }
    .text-total { color: #4f46e5; }
    .text-today { color: #10b981; }
</style>

<div class="dashboard-header">
    <div class="welcome-text">ផ្ទាំងគ្រប់គ្រង</div>
    <div class="welcome-name">ស្វាគមន៍, {{ auth()->user()->name }}!</div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $totalStudents }}</div>
                    <div class="stat-label">សិស្សសរុប</div>
                </div>
                <div class="stat-icon bg-students">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $totalTeachers }}</div>
                    <div class="stat-label">គ្រូបង្រៀន</div>
                </div>
                <div class="stat-icon bg-teachers">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $totalClasses }}</div>
                    <div class="stat-label">ថ្នាក់</div>
                </div>
                <div class="stat-icon bg-classes">
                    <i class="fas fa-school"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">${{ number_format($pendingFees, 0) }}</div>
                    <div class="stat-label">ប្រាក់សំណាក</div>
                </div>
                <div class="stat-icon bg-fees">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="data-card">
            <div class="data-card-header">
                <span><i class="fas fa-user-graduate me-2"></i>សិស្សថ្មីៗ</span>
                <a href="{{ route('students.index') }}" class="btn btn-sm btn-primary">មើលទាំងអស់</a>
            </div>
            <div class="data-card-body">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>ឈ្មោះ</th>
                            <th>អ៊ីមែល</th>
                            <th>ស្ថានភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentStudents as $student)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar">{{ substr($student->name, 0, 1) }}</div>
                                    {{ $student->name }}
                                </div>
                            </td>
                            <td>{{ $student->email }}</td>
                            <td><span class="badge-status badge-active">សកម្ម</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-3 text-muted">គ្មាន</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="data-card">
            <div class="data-card-header">
                <span><i class="fas fa-chalkboard-teacher me-2"></i>គ្រូថ្មីៗ</span>
                <a href="{{ route('teachers.index') }}" class="btn btn-sm btn-primary">មើលទាំងអស់</a>
            </div>
            <div class="data-card-body">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>ឈ្មោះ</th>
                            <th>អ៊ីមែល</th>
                            <th>ស្ថានភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTeachers as $teacher)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar">{{ substr($teacher->name, 0, 1) }}</div>
                                    {{ $teacher->name }}
                                </div>
                            </td>
                            <td>{{ $teacher->email }}</td>
                            <td><span class="badge-status badge-active">សកម្ម</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-3 text-muted">គ្មាន</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="data-card">
            <div class="data-card-header">
                <span><i class="fas fa-bullhorn me-2"></i>សេចក្តីជូនដំណឹង</span>
                <a href="{{ route('notices.index') }}" class="btn btn-sm btn-primary">មើលទាំងអស់</a>
            </div>
            <div class="data-card-body">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>ចំណងជើង</th>
                            <th>បោះពុម្ព</th>
                            <th>ថ្ងៃ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentNotices as $notice)
                        <tr>
                            <td>{{ Str::limit($notice->title, 25) }}</td>
                            <td><span class="badge-status badge-info">{{ $notice->publish_to }}</span></td>
                            <td>{{ $notice->created_at->format('d M') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-3 text-muted">គ្មាន</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="attendance-card">
            <div class="attendance-header">
                <i class="fas fa-chart-line me-2"></i>ទិដ្ឋភាពវត្តមាន
            </div>
            <div class="attendance-body">
                <div class="row">
                    <div class="col-4">
                        <div class="attendance-stat">
                            <div class="number text-total">{{ $totalAttendance }}</div>
                            <div class="label">កំណត់ត្រា</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="attendance-stat">
                            <div class="number text-today">{{ $todayAttendance }}</div>
                            <div class="label">ថ្ងៃនេះ</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
