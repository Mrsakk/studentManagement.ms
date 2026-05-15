@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .btn-back {
        background: white;
        color: #8b5cf6;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-back:hover { background: rgba(255,255,255,0.9); color: #7c3aed; }
    
    .info-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .info-card h5 { color: #475569; font-size: 0.875rem; text-transform: uppercase; margin-bottom: 12px; }
    
    .info-item { display: flex; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
    .info-item:last-child { border-bottom: none; }
    .info-label { width: 120px; color: #64748b; font-weight: 500; }
    .info-value { color: #1e293b; font-weight: 600; }
    
    .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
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
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">{{ $major->name }}</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $major->code }}</p>
        </div>
        <a href="{{ route('majors.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> ត្រលប់
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="info-card">
            <h5><i class="fas fa-info-circle me-2"></i>ព័ត៌មាន</h5>
            <div class="info-item">
                <span class="info-label">កូដ</span>
                <span class="info-value">{{ $major->code }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">ឈ្មោះ</span>
                <span class="info-value">{{ $major->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">ដេប៉ាតេម៉េន</span>
                <span class="info-value">{{ $major->department->name ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">ដេប៉ាតេម៉េនម្ចាស់</span>
                <span class="info-value">{{ $major->ownerDepartment->name ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">បរិយាយ</span>
                <span class="info-value">{{ $major->description ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">ស្ថានភាព</span>
                <span class="info-value">
                    @if($major->is_active)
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
            <h5><i class="fas fa-chalkboard-teacher me-2"></i>គ្រូ ({{ $major->teachers->count() }})</h5>
            @forelse($major->teachers->take(5) as $teacher)
                <div class="person-card">
                    <div class="person-avatar">{{ substr($teacher->name, 0, 1) }}</div>
                    <div>
                        <div style="font-weight: 600;">{{ $teacher->name }}</div>
                        <div style="font-size: 0.875rem; color: #64748b;">{{ $teacher->email }}</div>
                    </div>
                </div>
            @empty
                <p style="color: #64748b;">គ្មាន</p>
            @endforelse
        </div>
        
        <div class="info-card">
            <h5><i class="fas fa-user-graduate me-2"></i>សិស្ស ({{ $major->students->count() }})</h5>
            @forelse($major->students->take(5) as $student)
                <div class="person-card">
                    <div class="person-avatar" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">{{ substr($student->name, 0, 1) }}</div>
                    <div>
                        <div style="font-weight: 600;">{{ $student->name }}</div>
                        <div style="font-size: 0.875rem; color: #64748b;">{{ $student->email }}</div>
                    </div>
                </div>
            @empty
                <p style="color: #64748b;">គ្មាន</p>
            @endforelse
        </div>
    </div>
</div>

<div class="mt-4">
    <div class="info-card">
        <h5><i class="fas fa-tools me-2"></i>គ្រប់គ្រង</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('majors.edit', $major->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>កែប្រែ
            </a>
            <form action="{{ route('majors.destroy', $major->id) }}" method="POST">
                @csrf @method('DELETE')
                <button class="btn btn-danger" onclick="return confirm('តើអ្នកពិតជាចង់លុប?')">
                    <i class="fas fa-trash me-2"></i>លុប
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
