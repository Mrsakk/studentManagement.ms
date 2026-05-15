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
    
    .action-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        text-decoration: none;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        transition: all 0.2s;
        border: 2px solid transparent;
    }
    
    .action-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        border-color: #6366f1;
    }
    
    .action-card .icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 1.5rem;
    }
    
    .action-card .label {
        font-weight: 600;
        color: #1e293b;
    }
    
    .action-card .count {
        font-size: 0.875rem;
        color: #64748b;
    }
    
    .icon-subjects { background: #fef3c7; color: #d97706; }
    .icon-teachers { background: #d1fae5; color: #059669; }
    .icon-students { background: #e0e7ff; color: #4f46e5; }
    .icon-classes { background: #fce7f3; color: #db2777; }
    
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
    
    .info-item {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .info-item:last-child { border-bottom: none; }
    
    .info-label {
        width: 120px;
        color: #64748b;
        font-weight: 500;
    }
    
    .info-value {
        color: #1e293b;
        font-weight: 600;
    }
    
    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .badge-active { background: #d1fae5; color: #065f46; }
    .badge-inactive { background: #f3f4f6; color: #6b7280; }
    
    .person-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 10px;
        background: #f8fafc;
        margin-bottom: 10px;
    }
    
    .person-avatar {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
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
    
    .btn-back:hover {
        background: rgba(255,255,255,0.9);
        color: #4f46e5;
    }
    
    .class-card {
        background: white;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 16px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }
    
    .class-card:hover {
        border-color: #6366f1;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
    }
    
    .class-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .class-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 1rem;
    }
    
    .section-badge {
        background: #e0e7ff;
        color: #4f46e5;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .section-detail {
        padding: 10px;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 8px;
    }
    
    .section-name {
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
    }
    
    .teacher-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #d1fae5;
        color: #065f46;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        margin-right: 8px;
        margin-bottom: 4px;
    }
    
    .student-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fef3c7;
        color: #d97706;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        margin-right: 8px;
        margin-bottom: 4px;
    }
    
    .empty-section {
        text-align: center;
        padding: 40px;
        color: #94a3b8;
    }
    
    .nav-tabs-custom {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 8px;
    }
    
    .nav-tab-custom {
        padding: 10px 20px;
        border-radius: 8px;
        background: none;
        border: none;
        color: #64748b;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .nav-tab-custom:hover {
        background: #f1f5f9;
        color: #4f46e5;
    }
    
    .nav-tab-custom.active {
        background: #4f46e5;
        color: white;
    }
    
    .tab-content-custom {
        display: none;
    }
    
    .tab-content-custom.active {
        display: block;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">🏛️ {{ $department->name }}</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $department->code }}</p>
        </div>
        <a href="{{ route('departments.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> ត្រលប់
        </a>
    </div>
</div>

<div class="nav-tabs-custom">
    <button class="nav-tab-custom active" onclick="showTab('overview')">
        <i class="fas fa-info-circle me-2"></i>ទិដ្ឋភាពទូទៅ
    </button>
    <button class="nav-tab-custom" onclick="showTab('majors')">
        <i class="fas fa-graduation-cap me-2"></i>ឯកទេស ({{ $majors->count() }})
    </button>
    <button class="nav-tab-custom" onclick="showTab('teachers')">
        <i class="fas fa-chalkboard-teacher me-2"></i>គ្រូ ({{ $department->teachers->count() }})
    </button>
    <button class="nav-tab-custom" onclick="showTab('classes')">
        <i class="fas fa-door-open me-2"></i>ថ្នាក់ & សិស្ស
    </button>
</div>

<div id="tab-overview" class="tab-content-custom active">
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="action-card">
                <div class="icon icon-majors"><i class="fas fa-graduation-cap"></i></div>
                <div class="label">ឯកទេស</div>
                <div class="count">{{ $majors->count() }} ឯកទេស</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="action-card">
                <div class="icon icon-teachers"><i class="fas fa-chalkboard-teacher"></i></div>
                <div class="label">គ្រូ</div>
                <div class="count">{{ $department->teachers->count() }} នាក់</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="action-card">
                <div class="icon icon-classes"><i class="fas fa-door-open"></i></div>
                <div class="label">ថ្នាក់</div>
                <div class="count">{{ $sections->count() }} ថ្នាក់</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="action-card">
                <div class="icon icon-students"><i class="fas fa-user-graduate"></i></div>
                <div class="label">សិស្ស</div>
                <div class="count">{{ $department->teachers->sum(function($t) { return $t->teacherSections->count(); }) }} នាក់</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="info-card">
                <h5><i class="fas fa-info-circle me-2"></i>ព័ត៌មានទូទៅ</h5>
                <div class="info-item">
                    <span class="info-label">កូដ</span>
                    <span class="info-value">{{ $department->code }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">ឈ្មោះ</span>
                    <span class="info-value">{{ $department->name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">បរិយាយ</span>
                    <span class="info-value">{{ $department->description ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">ស្ថានភាព</span>
                    <span class="info-value">
                        @if($department->is_active)
                            <span class="badge-status badge-active">សកម្ម</span>
                        @else
                            <span class="badge-status badge-inactive">មិនសកម្ម</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="info-card">
                <h5><i class="fas fa-user-tie me-2"></i>ប្រធាន</h5>
                @if($department->head)
                    <div class="person-card">
                        <div class="person-avatar">
                            {{ substr($department->head->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 600;">{{ $department->head->name }}</div>
                            <div style="font-size: 0.875rem; color: #64748b;">{{ $department->head->email }}</div>
                        </div>
                    </div>
                @else
                    <p style="color: #64748b;">N/A</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div id="tab-majors" class="tab-content-custom">
    <div class="row">
        @forelse($majors as $major)
        <div class="col-md-6">
            <div class="info-card">
                <h5>
                    <i class="fas fa-graduation-cap me-2"></i>{{ $major->name }}
                    <span class="badge bg-secondary ms-2">{{ $major->code }}</span>
                </h5>
                <p class="text-muted mb-3">{{ $major->description ?? 'គ្មានបរិយាយ' }}</p>
                
                <div class="d-flex gap-4 mb-3">
                    <div>
                        <strong class="text-success">{{ $major->teachers->count() }}</strong>
                        <span class="text-muted">គ្រូ</span>
                    </div>
                    <div>
                        <strong class="text-primary">{{ $major->students->count() }}</strong>
                        <span class="text-muted">សិស្ស</span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <strong class="text-muted small">គ្រូ:</strong>
                    <div class="mt-1">
                        @forelse($major->teachers->take(5) as $teacher)
                            <span class="teacher-chip">
                                <i class="fas fa-user"></i>{{ $teacher->name }}
                            </span>
                        @empty
                            <span class="text-muted">គ្មាន</span>
                        @endforelse
                    </div>
                </div>
                
                <div>
                    <strong class="text-muted small">សិស្ស:</strong>
                    <div class="mt-1">
                        @forelse($major->students->take(5) as $student)
                            <span class="student-chip">
                                <i class="fas fa-user-graduate"></i>{{ $student->name }}
                            </span>
                        @empty
                            <span class="text-muted">គ្មាន</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="empty-section">
                <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                <p>គ្មានឯកទេសក្នុងដេប៉ាតេម៉េននេះ</p>
            </div>
        </div>
        @endforelse
    </div>
</div>

<div id="tab-teachers" class="tab-content-custom">
    <div class="row">
        @forelse($department->teachers as $teacher)
        <div class="col-md-4">
            <a href="{{ route('teachers.show', $teacher->id) }}" class="text-decoration-none">
                <div class="person-card" style="flex-direction: column; text-align: center; padding: 20px;">
                    <div class="person-avatar" style="width: 80px; height: 80px; font-size: 2rem; margin-bottom: 12px;">
                        {{ substr($teacher->name, 0, 1) }}
                    </div>
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 4px;">{{ $teacher->name }}</div>
                    <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 8px;">{{ $teacher->email }}</div>
                    @if($teacher->major)
                        <span class="badge bg-purple" style="background: #8b5cf6; color: white; margin-bottom: 8px;">
                            {{ $teacher->major->name }}
                        </span>
                    @endif
                    <div class="mt-2">
                        <span class="text-muted small">
                            <i class="fas fa-chalkboard me-1"></i>
                            {{ $teacher->teacherSections->count() }} ថ្នាក់
                        </span>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12">
            <div class="empty-section">
                <i class="fas fa-chalkboard-teacher fa-3x mb-3"></i>
                <p>គ្មានគ្រូក្នុងដេប៉ាតេម៉េននេះ</p>
            </div>
        </div>
        @endforelse
    </div>
</div>

<div id="tab-classes" class="tab-content-custom">
    @forelse($sections as $classId => $classSections)
        @php $class = $classSections->first()->clazz; @endphp
        <div class="class-card">
            <div class="class-header">
                <div>
                    <span class="class-name">{{ $class->name }}</span>
                    <span class="section-badge">{{ $classSections->count() }} ផ្នែក</span>
                </div>
                <div class="text-muted small">
                    {{ $classSections->sum(function($s) { return $s->studentEnrollments->count(); }) }} សិស្ស
                </div>
            </div>
            
            @forelse($classSections as $section)
            <div class="section-detail">
                <div class="section-name">
                    <i class="fas fa-layer-group me-2"></i>ផ្នែក {{ $section->name }}
                    <a href="{{ route('departments.class-details', [$department->id, $section->id]) }}" class="btn btn-sm btn-primary ms-2">
                        <i class="fas fa-eye"></i> មើល
                    </a>
                </div>
                
                <div class="mb-2">
                    <strong class="text-muted small">គ្រូបង្រៀន:</strong>
                    @if($section->teacher)
                        <span class="teacher-chip">
                            <i class="fas fa-user"></i>{{ $section->teacher->name }}
                        </span>
                    @else
                        <span class="text-muted">មិនមាន</span>
                    @endif
                </div>
                
                <div>
                    <strong class="text-muted small">សិស្ស:</strong>
                    <div class="mt-1">
                        @forelse($section->studentEnrollments->take(10) as $enrollment)
                            @if($enrollment->student)
                                <span class="student-chip">
                                    <i class="fas fa-user-graduate"></i>{{ $enrollment->student->name }}
                                </span>
                            @endif
                        @empty
                            <span class="text-muted">គ្មានសិស្ស</span>
                        @endforelse
                        @if($section->studentEnrollments->count() > 10)
                            <span class="text-muted">+{{ $section->studentEnrollments->count() - 10 }} ទៀត</span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            @endforelse
        </div>
    @empty
        <div class="empty-section">
            <i class="fas fa-door-open fa-3x mb-3"></i>
            <p>គ្មានថ្នាក់ក្នុងដេប៉ាតេម៉េននេះ</p>
        </div>
    @endforelse
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="info-card">
            <h5><i class="fas fa-tools me-2"></i>សកម្មភាព</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('departments.classes', $department->id) }}" class="btn btn-sm" style="background: #8b5cf6; color: white;">
                    <i class="fas fa-door-open me-1"></i>ថ្នាក់ និង សិស្ស
                </a>
                <a href="{{ route('majors.create') }}?department_id={{ $department->id }}" class="btn btn-sm" style="background: #10b981; color: white;">
                    <i class="fas fa-plus me-1"></i>ឯកទេស
                </a>
                <a href="{{ route('teachers.index') }}?department_id={{ $department->id }}" class="btn btn-sm" style="background: #059669; color: white;">
                    <i class="fas fa-chalkboard-teacher me-1"></i>គ្រូ
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="info-card">
            <h5><i class="fas fa-edit me-2"></i>គ្រប់គ្រង</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>កែប្រែ
                </a>
                <form action="{{ route('departments.destroy', $department->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('តើអ្នកពិតជាចង់លុប?')">
                        <i class="fas fa-trash me-2"></i>លុប
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    document.querySelectorAll('.nav-tab-custom').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-content-custom').forEach(content => content.classList.remove('active'));
    
    event.target.classList.add('active');
    document.getElementById('tab-' + tabName).classList.add('active');
}
</script>
@endsection
