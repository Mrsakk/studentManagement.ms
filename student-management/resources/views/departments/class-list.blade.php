@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .info-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .info-card h5 {
        color: #475569;
        font-size: 0.875rem;
        text-transform: uppercase;
        margin-bottom: 12px;
        font-weight: 600;
    }
    
    .btn-back {
        background: white;
        color: #6366f1;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .class-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 16px;
        border: 2px solid #e2e8f0;
        transition: all 0.2s;
    }
    
    .class-card:hover {
        border-color: #6366f1;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
    }
    
    .class-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f1f5f9;
    }
    
    .class-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 1.25rem;
    }
    
    .section-badge {
        background: #e0e7ff;
        color: #4f46e5;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 16px;
    }
    
    .stat-item {
        text-align: center;
        padding: 12px;
        background: #f8fafc;
        border-radius: 8px;
    }
    
    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
    }
    
    .stat-label {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 4px;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-action {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-roster { background: #8b5cf6; color: white; }
    .btn-roster:hover { background: #7c3aed; }
    
    .btn-attendance { background: #10b981; color: white; }
    .btn-attendance:hover { background: #059669; }
    
    .btn-grades { background: #f59e0b; color: white; }
    .btn-grades:hover { background: #d97706; }
    
    .btn-absences { background: #ef4444; color: white; }
    .btn-absences:hover { background: #dc2626; }
    
    .btn-details { background: #6366f1; color: white; }
    .btn-details:hover { background: #4f46e5; }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 16px;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">🏛️ {{ $department->name }}</h2>
            <p style="opacity: 0.9; margin: 0;">បញ្ជីថ្នាក់ និង សិស្ស - {{ $activeAcademicYear->name ?? 'N/A' }}</p>
        </div>
        <a href="{{ route('departments.show', $department->id) }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> ត្រលប់
        </a>
    </div>
</div>

<div class="info-card">
    <h5><i class="fas fa-door-open me-2"></i>ថ្នាក់ទាំងអស់ ({{ $classes->count() }})</h5>
    
    @forelse($classes as $clazz)
        <div class="class-card">
            <div class="class-header">
                <div>
                    <span class="class-name">{{ $clazz->name }}</span>
                    <span class="section-badge ms-2">{{ $clazz->sections->count() }} ផ្នែក</span>
                </div>
            </div>
            
            @foreach($clazz->sections as $section)
                <div style="background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 12px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0" style="color: #475569; font-weight: 600;">
                            <i class="fas fa-layer-group me-2"></i>ផ្នែក {{ $section->name }}
                            @if($section->teacher)
                                <span class="text-muted ms-2" style="font-weight: 400;">- {{ $section->teacher->name }}</span>
                            @endif
                        </h6>
                    </div>
                    
                    <div class="stat-grid">
                        <div class="stat-item">
                            <div class="stat-value">{{ $classStats[$section->id]['total_students'] ?? 0 }}</div>
                            <div class="stat-label">សិស្ស</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">{{ $classStats[$section->id]['present_count'] ?? 0 }}</div>
                            <div class="stat-label">មករួម</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">{{ $classStats[$section->id]['absent_count'] ?? 0 }}</div>
                            <div class="stat-label">ខ្វះ</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">{{ $classStats[$section->id]['attendance_percentage'] ?? 0 }}%</div>
                            <div class="stat-label">ភាគរយ</div>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="{{ route('departments.class-roster', [$department->id, $section->id]) }}" class="btn-action btn-roster">
                            <i class="fas fa-users"></i> បញ្ជីសិស្ស
                        </a>
                        <a href="{{ route('departments.class-attendance', [$department->id, $section->id]) }}" class="btn-action btn-attendance">
                            <i class="fas fa-calendar-check"></i> វត្តមាន
                        </a>
                        <a href="{{ route('departments.class-grades', [$department->id, $section->id]) }}" class="btn-action btn-grades">
                            <i class="fas fa-chart-line"></i> ពិន្ទុ
                        </a>
                        <a href="{{ route('departments.class-absences', [$department->id, $section->id]) }}" class="btn-action btn-absences">
                            <i class="fas fa-user-times"></i> ខ្វះ
                        </a>
                        <a href="{{ route('departments.class-details', [$department->id, $section->id]) }}" class="btn-action btn-details">
                            <i class="fas fa-eye"></i> មើលទាំងអស់
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @empty
        <div class="empty-state">
            <i class="fas fa-door-open"></i>
            <p>គ្មានថ្នាក់ក្នុងដេប៉ាតេម៉េននេះ</p>
        </div>
    @endforelse
</div>
@endsection
