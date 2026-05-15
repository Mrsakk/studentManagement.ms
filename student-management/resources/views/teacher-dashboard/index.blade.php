@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        text-align: center;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
    }
    
    .stat-label {
        color: #64748b;
        font-size: 0.875rem;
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
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.15);
    }
    
    .class-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .class-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 1.125rem;
    }
    
    .subject-badge {
        background: #d1fae5;
        color: #065f46;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        margin-right: 6px;
        margin-bottom: 4px;
        display: inline-block;
    }
    
    .student-count {
        background: #e0e7ff;
        color: #4f46e5;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">📚 ផ្ទាំងគ្រប់គ្រង គ្រូបង្រៀន</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងថ្នាក់ វត្តមាន និង ពិន្ទុ</p>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value">{{ $assignments->count() }}</div>
            <div class="stat-label">ថ្នាក់ដែលបង្រៀន</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value">{{ $sections->count() }}</div>
            <div class="stat-label">ផ្នែក</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value">{{ $todayAttendance }}</div>
            <div class="stat-label">ការចុះវត្តមានថ្ងៃនេះ</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <h5 style="color: #475569; margin-bottom: 16px;">
            <i class="fas fa-door-open me-2"></i>ថ្នាក់របស់ខ្ញុំ
        </h5>
        
        @forelse($sections as $section)
            <div class="class-card">
                <div class="class-header">
                    <div>
                        <div class="class-name">
                            {{ $section->clazz->name }} - ផ្នែក {{ $section->name }}
                        </div>
                        @if($section->teacher)
                            <div class="text-muted small mt-1">
                                <i class="fas fa-user me-1"></i>{{ $section->teacher->name }}
                            </div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        @php
                            $sectionAssignments = $assignments->where('section_id', $section->id);
                            $studentCount = $section->studentEnrollments->count() ?? 0;
                        @endphp
                        <span class="student-count">
                            <i class="fas fa-users me-1"></i>{{ $studentCount }} សិស្ស
                        </span>
                        <a href="{{ route('teacher.my-class', $section->id) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-arrow-right me-1"></i> ចូល
                        </a>
                    </div>
                </div>
                
                <div class="mt-3">
                    <strong class="text-muted small">មុខវិជ្ជា:</strong>
                    <div class="mt-1">
                        @forelse($sectionAssignments as $assignment)
                            @if($assignment->subject)
                                <span class="subject-badge">{{ $assignment->subject->name }}</span>
                            @endif
                        @empty
                            <span class="text-muted">មិនមាន</span>
                        @endforelse
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="fas fa-door-open fa-3x mb-3"></i>
                <p>អ្នកមិនទាន់មានថ្នាក់បង្រៀនទេ</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
