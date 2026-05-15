@extends('layouts.app')

@section('content')
<style>
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 32px;
        color: white;
        margin-bottom: 24px;
        text-align: center;
    }
    
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        border: 4px solid rgba(255,255,255,0.3);
    }
    
    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .profile-avatar-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        font-size: 3rem;
        color: white;
        font-weight: 700;
    }
    
    .profile-name {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .profile-role {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(255,255,255,0.2);
        border-radius: 20px;
        font-size: 0.875rem;
        text-transform: capitalize;
        margin-bottom: 12px;
    }
    
    .profile-email {
        opacity: 0.9;
        font-size: 0.875rem;
    }
    
    .info-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        padding: 24px;
        margin-bottom: 20px;
    }
    
    .info-card h5 {
        color: #475569;
        font-size: 0.875rem;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f1f5f9;
    }
    
    .info-item {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .info-item:last-child {
        border-bottom: none;
    }
    
    .info-label {
        width: 150px;
        color: #64748b;
        font-weight: 500;
    }
    
    .info-value {
        color: #1e293b;
        font-weight: 600;
        flex: 1;
    }
    
    .badge-info {
        background: #e0e7ff;
        color: #4f46e5;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .badge-success {
        background: #d1fae5;
        color: #065f46;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .btn-edit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 500;
        color: white;
    }
    
    .btn-edit:hover {
        opacity: 0.9;
        color: white;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 1.25rem;
    }
    
    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
    }
    
    .stat-label {
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
    }
</style>

<div class="profile-header">
    @if(Auth::user()->photo && file_exists(public_path('storage/' . Auth::user()->photo)))
        <div class="profile-avatar">
            <img src="{{ asset('storage/' . Auth::user()->photo) }}?v={{ time() }}" alt="{{ Auth::user()->name }}">
        </div>
    @else
        <div class="profile-avatar-placeholder">
            {{ substr(Auth::user()->name, 0, 1) }}
        </div>
    @endif
    <div class="profile-name">{{ Auth::user()->name }}</div>
    <div class="profile-role">{{ Auth::user()->role }}</div>
    <div class="profile-email">
        <i class="fas fa-envelope me-2"></i>{{ Auth::user()->email }}
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="info-card">
            <h5><i class="fas fa-user me-2"></i>ព័ត៌មានផ្ទាល់ខ្លួន</h5>
            <div class="info-item">
                <span class="info-label">ឈ្មោះ</span>
                <span class="info-value">{{ Auth::user()->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">អ៊ីមែល</span>
                <span class="info-value">{{ Auth::user()->email }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">លេខទូរស័ព្ទ</span>
                <span class="info-value">{{ Auth::user()->phone ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">ភេទ</span>
                <span class="info-value">
                    @if(Auth::user()->gender == 'male')
                        <span class="badge-info">ប្រុស</span>
                    @elseif(Auth::user()->gender == 'female')
                        <span class="badge-info">ស្រី</span>
                    @else
                        <span class="badge-info">ផ្សេងៗ</span>
                    @endif
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">ថ្ងៃខែឆ្នាំកំណើត</span>
                <span class="info-value">{{ Auth::user()->date_of_birth ? Auth::user()->date_of_birth->format('d/m/Y') : 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">អាស័យដ្ឋាន</span>
                <span class="info-value">{{ Auth::user()->address ?? 'N/A' }}</span>
            </div>
        </div>
        
        @if(Auth::user()->isStudent() || Auth::user()->isTeacher())
        <div class="info-card">
            <h5><i class="fas fa-building me-2"></i>ព័ត៌មានស្ថាប័ន</h5>
            <div class="info-item">
                <span class="info-label">ដេប៉ាតេម៉េន</span>
                <span class="info-value">
                    @if(Auth::user()->department)
                        {{ Auth::user()->department->name }}
                    @else
                        <span class="text-muted">N/A</span>
                    @endif
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">ឯកទេស</span>
                <span class="info-value">
                    @if(Auth::user()->major)
                        {{ Auth::user()->major->name }}
                    @else
                        <span class="text-muted">N/A</span>
                    @endif
                </span>
            </div>
        </div>
        @endif
        
        @if(Auth::user()->isStudent())
        <div class="info-card">
            <h5><i class="fas fa-graduation-cap me-2"></i>ព័ត៌មានសិក្សា</h5>
            @php
                $enrollment = Auth::user()->currentEnrollment();
            @endphp
            <div class="info-item">
                <span class="info-label">លេខសិស្ស</span>
                <span class="info-value">
                    @if($enrollment)
                        <code style="color: #4f46e5;">{{ $enrollment->student_id }}</code>
                    @else
                        <span class="text-muted">N/A</span>
                    @endif
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">ថ្នាក់</span>
                <span class="info-value">
                    @if($enrollment && $enrollment->section)
                        {{ $enrollment->section->clazz->name ?? 'N/A' }}
                    @else
                        <span class="text-muted">N/A</span>
                    @endif
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">ផ្នែក</span>
                <span class="info-value">
                    @if($enrollment && $enrollment->section)
                        {{ $enrollment->section->name ?? 'N/A' }}
                    @else
                        <span class="text-muted">N/A</span>
                    @endif
                </span>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-md-4">
        <div class="info-card">
            <h5><i class="fas fa-chart-pie me-2"></i>ស្ថិតិ</h5>
            <div class="row g-3">
                @if(Auth::user()->isStudent())
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #fef3c7; color: #d97706;">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <div class="stat-value">{{ Auth::user()->attendances()->count() }}</div>
                            <div class="stat-label">វត្តមាន</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #d1fae5; color: #059669;">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="stat-value">{{ Auth::user()->marks()->count() }}</div>
                            <div class="stat-label">ពិន្ទុ</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #e0e7ff; color: #4f46e5;">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="stat-value">{{ Auth::user()->feeInvoices()->count() }}</div>
                            <div class="stat-label">វិក្កយបត្រ</div>
                        </div>
                    </div>
                @endif
                
                @if(Auth::user()->isTeacher())
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #d1fae5; color: #059669;">
                                <i class="fas fa-chalkboard"></i>
                            </div>
                            <div class="stat-value">{{ Auth::user()->teacherSections()->count() }}</div>
                            <div class="stat-label">ថ្នាក់</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #e0e7ff; color: #4f46e5;">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-value">{{ Auth::user()->teacherSubjects()->count() }}</div>
                            <div class="stat-label">មុខវិជ្ជា</div>
                        </div>
                    </div>
                @endif
                
                @if(Auth::user()->isAdmin())
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #fce7f3; color: #db2777;">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="stat-value">{{\App\Models\User::where('role', 'student')->count()}}</div>
                            <div class="stat-label">សិស្ស</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #d1fae5; color: #059669;">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <div class="stat-value">{{\App\Models\User::where('role', 'teacher')->count()}}</div>
                            <div class="stat-label">គ្រូ</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="info-card">
            <h5><i class="fas fa-cog me-2"></i>សកម្មភាព</h5>
            <a href="{{ route('profile-settings.edit') }}" class="btn btn-edit w-100">
                <i class="fas fa-edit me-2"></i>កែប្រែប្រវត្តិរូប
            </a>
            <div class="mt-3">
                <a href="{{ route('profile-settings.edit') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-key me-2"></i>ផ្លាស់ប្តូរពាក្យសម្ងាត់
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
