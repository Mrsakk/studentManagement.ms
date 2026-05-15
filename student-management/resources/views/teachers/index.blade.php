@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .search-box {
        background: white;
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    
    .search-box .form-control, .search-box .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
    }
    
    .search-box .btn-primary {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
    }
    
    .data-table {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    
    .data-table thead {
        background: #f8fafc;
    }
    
    .data-table thead th {
        border: none;
        padding: 16px;
        font-weight: 600;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .data-table tbody td {
        padding: 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .data-table tbody tr:hover {
        background: #f8fafc;
    }
    
    .teacher-avatar {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        object-fit: cover;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        overflow: hidden;
    }
    
    .teacher-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .badge-gender {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .badge-male {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-female {
        background: #fce7f3;
        color: #9d174d;
    }
    
    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .action-btn-view { background: #e0e7ff; color: #4f46e5; }
    .action-btn-edit { background: #fef3c7; color: #d97706; }
    .action-btn-delete { background: #fee2e2; color: #dc2626; }
    .action-btn:hover { transform: scale(1.1); }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    
    .empty-state i { font-size: 4rem; color: #cbd5e1; margin-bottom: 16px; }
    .empty-state h5 { color: #64748b; }
    
    .pagination-custom { margin-top: 20px; }
    .pagination-custom .page-link {
        border: none;
        padding: 8px 14px;
        margin: 0 4px;
        border-radius: 8px;
        color: #64748b;
    }
    .pagination-custom .page-link:hover { background: #f1f5f9; }
    .pagination-custom .page-item.active .page-link {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="margin-bottom: 4px;">
                    <li class="breadcrumb-item"><a href="{{ route('departments.index') }}" style="color: rgba(255,255,255,0.8);">ដេប៉ាតឺម៉ង់</a></li>
                    @if(request('department_id'))
                        @php $dept = \App\Models\Department::find(request('department_id')); @endphp
                        @if($dept)
                        <li class="breadcrumb-item"><a href="{{ route('departments.show', $dept->id) }}" style="color: rgba(255,255,255,0.8);">{{ $dept->name }}</a></li>
                        @endif
                    @endif
                    <li class="breadcrumb-item active" style="color: white;">គ្រូ</li>
                </ol>
            </nav>
            <h2 style="font-weight: 700; margin-bottom: 4px;">👨‍🏫 គ្រូបង្រៀន</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងគ្រូ</p>
        </div>
        <a href="{{ route('teachers.create') }}" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>បន្ថែម
        </a>
    </div>
</div>

    <form method="GET" class="row g-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control border-start-0" 
                       placeholder="ស្វែងរក..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-4">
            <select name="department_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- ដេប៉ាតឺម៉ង់ --</option>
                @foreach($departments ?? [] as $dept)
                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-search me-2"></i>ស្វែងរក
            </button>
        </div>
        <div class="col-md-1">
            <a href="{{ route('teachers.index') }}" class="btn btn-outline-secondary w-100">
                <i class="fas fa-redo"></i>
            </a>
        </div>
    </form>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>គ្រូបង្រៀន</th>
                    <th>អ៊ីមែល</th>
                    <th>ដេប៉ាតឺម៉ង់</th>
                    <th>ឯកទេស</th>
                    <th>ទូរស័ព្ទ</th>
                    <th>ភេទ</th>
                    <th style="width: 120px;">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $teacher)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="teacher-avatar">
                                @if($teacher->photo && file_exists(public_path('storage/' . $teacher->photo)))
                                    <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}">
                                @else
                                    {{ substr($teacher->name, 0, 1) }}
                                @endif
                            </div>
                            <div>
                                <div style="font-weight: 600; color: #1e293b;">{{ $teacher->name }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">ID: {{ $teacher->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $teacher->email }}</td>
                    <td>
                        @if($teacher->department)
                            <span class="badge bg-info">{{ $teacher->department->name }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($teacher->major)
                            <span class="badge" style="background: #8b5cf6; color: white;">{{ $teacher->major->name }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $teacher->phone ?? 'N/A' }}</td>
                    <td>
                        @if($teacher->gender == 'male')
                            <span class="badge-gender badge-male">ប្រុស</span>
                        @elseif($teacher->gender == 'female')
                            <span class="badge-gender badge-female">ស្រី</span>
                        @else
                            <span class="badge bg-secondary">N/A</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('teachers.show', $teacher->id) }}" class="action-btn action-btn-view" title="មើល">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('teachers.edit', $teacher->id) }}" class="action-btn action-btn-edit" title="កែប្រែ">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn action-btn-delete" title="លុប"
                                        onclick="return confirm('តើអ្នកពិតជាចង់លុប {{ $teacher->name }} មែនទេ?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <h5>គ្មានគ្រូ</h5>
                            <a href="{{ route('teachers.create') }}" class="btn btn-primary mt-2">
                                <i class="fas fa-plus me-2"></i>បន្ថែម
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($teachers->hasPages())
<div class="pagination-custom">
    {{ $teachers->links() }}
</div>
@endif
@endsection
