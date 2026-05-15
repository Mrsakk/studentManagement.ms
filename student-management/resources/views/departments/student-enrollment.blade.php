@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);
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
        color: #ec4899;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .student-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .student-table th {
        background: #f8fafc;
        padding: 12px;
        text-align: left;
        font-weight: 600;
        color: #475569;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .student-table td {
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .student-table tr:hover {
        background: #f8fafc;
    }
    
    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
    }
    
    .section-badge {
        background: #e0e7ff;
        color: #4f46e5;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .no-section {
        background: #fef3c7;
        color: #92400e;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .filter-form {
        background: #f8fafc;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .checkbox-cell {
        width: 40px;
        text-align: center;
    }
    
    .section-select-form {
        background: #f0fdf4;
        border: 2px solid #22c55e;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">👥 គ្រប់គ្រងសិស្ស</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $department->name }} - ចុះឈ្មោះសិស្ស ទៅថ្នាក់</p>
        </div>
        <a href="{{ route('departments.show', $department->id) }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> ត្រលប់
        </a>
    </div>
</div>

<div class="section-select-form">
    <h5 style="color: #166534; margin-bottom: 12px;">
        <i class="fas fa-plus-circle me-2"></i>ចុះឈ្មោះសិស្សទៅថ្នាក់
    </h5>
    <form action="{{ route('departments.bulk-enroll', $department->id) }}" method="POST" id="bulkEnrollForm">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label">ជ្រើសរើសថ្នាក់</label>
                <select name="section_id" class="form-select" required>
                    <option value="">-- ជ្រើសរើសថ្នាក់ --</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}">
                            {{ $section->clazz->name }} - ផ្នែក {{ $section->name }}
                            @if($section->teacher)
                                ({{ $section->teacher->name }})
                            @endif
                            - សិស្ស: {{ $section->studentEnrollments->count() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-success w-100" onclick="return confirm('តើអ្នកចង់ចុះឈ្មោះសិស្សដែលបានជ្រើសរើសទៅថ្នាក់នេះដែរឬទេ?')">
                    <i class="fas fa-user-plus me-1"></i> ចុះឈ្មោះ
                </button>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary w-100" onclick="selectAll()">
                    ជ្រើសទាំងអស់
                </button>
            </div>
        </div>
    </form>
</div>

<div class="info-card">
    <h5><i class="fas fa-filter me-2"></i>ស្វែងរក</h5>
    <form method="GET" class="filter-form">
        <div class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="ឈ្មោះ ឬ អ៊ីមែល" value="{{ request('search') }}">
            </div>
            <div class="col-md-5">
                <select name="major_id" class="form-select">
                    <option value="">ឯកទេសទាំងអស់</option>
                    @foreach($majors as $major)
                        <option value="{{ $major->id }}" {{ request('major_id') == $major->id ? 'selected' : '' }}>
                            {{ $major->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </form>
</div>

<div class="info-card">
    <h5>
        <i class="fas fa-users me-2"></i>បញ្ជីសិស្ស ({{ $students->total() }})
        <span class="text-muted ms-2">- ឆ្នាំសិក្សា: {{ $activeAcademicYear->name ?? 'N/A' }}</span>
    </h5>
    <div class="table-responsive">
        <table class="student-table">
            <thead>
                <tr>
                    <th class="checkbox-cell">
                        <input type="checkbox" id="selectAll" onchange="toggleAll(this)">
                    </th>
                    <th>ល.រ</th>
                    <th>ឈ្មោះ</th>
                    <th>ភេទ</th>
                    <th>ឯកទេស</th>
                    <th>ថ្នាក់បច្ចុប្បន្ន</th>
                    <th>ស្ថានភាព</th>
                    <th>សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $index => $student)
                    <tr>
                        <td class="checkbox-cell">
                            <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="student-checkbox">
                        </td>
                        <td>{{ $students->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar">{{ substr($student->name, 0, 1) }}</div>
                                <div>
                                    <strong>{{ $student->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $student->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $student->gender == 'male' ? 'ប្រុស' : 'ស្រី' }}</td>
                        <td>
                            @if($student->major)
                                <span class="section-badge">{{ $student->major->name }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $enrollment = $student->studentEnrollments->first();
                            @endphp
                            @if($enrollment && $enrollment->section)
                                <span class="section-badge">
                                    {{ $enrollment->section->clazz->name }} - {{ $enrollment->section->name }}
                                </span>
                            @else
                                <span class="no-section">មិនទាន់ចុះឈ្មោះ</span>
                            @endif
                        </td>
                        <td>
                            @if($enrollment && $enrollment->status == 'active')
                                <span class="badge bg-success">សកម្ម</span>
                            @else
                                <span class="badge bg-secondary">មិនសកម្ម</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#enrollModal{{ $student->id }}">
                                    <i class="fas fa-user-plus"></i>
                                </button>
                                @if($enrollment)
                                    <form action="{{ route('departments.unenroll-student', [$department->id, $student->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('តើអ្នកចង់លុចេញពីថ្នាក់ដែរឬទេ?')">
                                            <i class="fas fa-user-minus"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <div class="modal fade" id="enrollModal{{ $student->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">ចុះឈ្មោះ {{ $student->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('departments.enroll-student', $department->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <input type="hidden" name="user_id" value="{{ $student->id }}">
                                        <div class="mb-3">
                                            <label class="form-label">ជ្រើសរើសថ្នាក់</label>
                                            <select name="section_id" class="form-select" required>
                                                <option value="">-- ជ្រើសរើស --</option>
                                                @foreach($sections as $section)
                                                    <option value="{{ $section->id }}" {{ $enrollment && $enrollment->section_id == $section->id ? 'selected' : '' }}>
                                                        {{ $section->clazz->name }} - ផ្នែក {{ $section->name }}
                                                        @if($section->teacher)
                                                            ({{ $section->teacher->name }})
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បិទ</button>
                                        <button type="submit" class="btn btn-primary">រក្សាទុក</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">គ្មានសិស្ស</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($students->hasPages())
        <div class="mt-3">
            {{ $students->links() }}
        </div>
    @endif
</div>

<script>
function toggleAll(source) {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = source.checked;
    });
}

function selectAll() {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    checkboxes.forEach(checkbox => {
        checkbox.checked = !allChecked;
    });
    document.getElementById('selectAll').checked = !allChecked;
}

document.getElementById('bulkEnrollForm').addEventListener('submit', function(e) {
    const checked = document.querySelectorAll('.student-checkbox:checked');
    if (checked.length === 0) {
        e.preventDefault();
        alert('សូមជ្រើសរើសសិស្សយ៉ាងតិចម្នាក់!');
    }
});
</script>
@endsection
