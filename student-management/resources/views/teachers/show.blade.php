@extends('layouts.app')

@section('content')
<style>
    .profile-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 20px;
        padding: 32px;
        color: white;
        margin-bottom: 24px;
    }
    
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 20px;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    }
    
    .profile-avatar-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 20px;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        border: 4px solid white;
    }
    
    .profile-name { font-size: 2rem; font-weight: 700; margin-bottom: 4px; }
    
    .info-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        overflow: hidden;
    }
    
    .info-card-header {
        background: #f8fafc;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .info-card-body { padding: 20px; }
    
    .info-item { display: flex; padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
    .info-item:last-child { border-bottom: none; }
    
    .info-label { width: 140px; color: #64748b; font-weight: 500; font-size: 0.875rem; }
    .info-value { flex: 1; color: #1e293b; font-weight: 500; }
    
    .badge-subject {
        background: #e0e7ff;
        color: #4f46e5;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
    }
    
    .btn-action { padding: 10px 20px; border-radius: 10px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; }
    .btn-edit { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border: none; }
    .btn-back { background: #f1f5f9; color: #64748b; border: none; }
    .btn-back:hover { background: #e2e8f0; color: #1e293b; }
</style>

<div class="profile-header">
    <div class="row align-items-center">
        <div class="col-auto">
            @if($teacher->photo && file_exists(public_path('storage/' . $teacher->photo)))
                <img src="{{ asset('storage/' . $teacher->photo) }}" class="profile-avatar" alt="{{ $teacher->name }}">
            @else
                <div class="profile-avatar-placeholder">{{ substr($teacher->name, 0, 1) }}</div>
            @endif
        </div>
        <div class="col">
            <div class="profile-name">{{ $teacher->name }}</div>
            <span class="badge bg-white text-success">គ្រូបង្រៀន</span>
        </div>
        <div class="col-auto">
            <div class="d-flex gap-2">
                <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-action btn-edit">
                    <i class="fas fa-edit"></i>កែប្រែ
                </a>
                <a href="{{ route('teachers.index') }}" class="btn btn-action btn-back">
                    <i class="fas fa-arrow-left"></i>ត្រលប់
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="info-card">
            <div class="info-card-header">
                <i class="fas fa-address-card"></i>ព័ត៌មានទំនាក់ទំនង
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-envelope me-2"></i>អ៊ីមែល</span>
                    <span class="info-value">{{ $teacher->email }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-phone me-2"></i>ទូរស័ព្ទ</span>
                    <span class="info-value">{{ $teacher->phone ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label"><i class="fas fa-map-marker-alt me-2"></i>អាស័យដ្ឋាន</span>
                    <span class="info-value">{{ $teacher->address ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="info-card">
            <div class="info-card-header">
                <i class="fas fa-school"></i>ថ្នាក់ដែលបានចាត់តាំង
            </div>
            <div class="info-card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>ថ្នាក់</th>
                            <th>ផ្នែក</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teacher->teacherSections as $section)
                        <tr>
                            <td><span class="badge-subject">{{ $section->clazz->name ?? 'N/A' }}</span></td>
                            <td>{{ $section->name }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4">គ្មានថ្នាក់</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
