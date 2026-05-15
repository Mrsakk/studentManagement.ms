@extends('layouts.app')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .search-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .student-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        padding: 16px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .student-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    
    .student-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
    }
    
    .student-info {
        flex: 1;
        margin-left: 16px;
    }
    
    .student-name {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }
    
    .student-details {
        font-size: 0.875rem;
        color: #64748b;
    }
    
    .badge-gender {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .badge-male {
        background: #dbeafe;
        color: #1d4ed8;
    }
    
    .badge-female {
        background: #fce7f3;
        color: #db2777;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-action {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-view {
        background: #e0e7ff;
        color: #4f46e5;
    }
    
    .btn-view:hover {
        background: #4f46e5;
        color: white;
    }
    
    .btn-edit {
        background: #dcfce7;
        color: #16a34a;
    }
    
    .btn-edit:hover {
        background: #16a34a;
        color: white;
    }
    
    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .btn-delete:hover {
        background: #dc2626;
        color: white;
    }
</style>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">👨‍🎓 គ្រប់គ្រងសិស្ស</h2>
            <p style="opacity: 0.9; margin: 0;">បញ្ជីឈ្មោះសិស្ស និង គ្រប់គ្រង</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-light">
            <i class="fas fa-plus me-2"></i>បន្ថែមសិស្ស
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
</div>
@endif

<div class="search-card">
    <form method="GET" action="{{ route('students.index') }}" class="row g-3">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="ឈ្មោះ ឬ អ៊ីមែល" value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="department_id" class="form-select" onchange="loadMajors(this.value)">
                <option value="">-- ដេប៉ាតេម៉េន --</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="major_id" class="form-select" id="majorSelect">
                <option value="">-- ឯកទេស --</option>
                @foreach($majors as $major)
                    <option value="{{ $major->id }}" {{ request('major_id') == $major->id ? 'selected' : '' }}>
                        {{ $major->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-search me-1"></i> ស្វែងរក
            </button>
        </div>
    </form>
</div>

<div class="row">
    @forelse($students as $student)
    <div class="col-md-6 col-lg-4">
        <div class="student-card">
            <div class="d-flex align-items-center">
                @if($student->photo)
                    <img src="{{ asset('storage/' . $student->photo) }}" class="student-avatar" style="width:48px;height:48px;border-radius:50%;object-fit:cover;">
                @else
                    <div class="student-avatar">
                        {{ substr($student->name, 0, 1) }}
                    </div>
                @endif
                <div class="student-info">
                    <div class="student-name">{{ $student->name }}</div>
                    <div class="student-details">
                        <i class="fas fa-envelope me-1"></i>{{ $student->email }}
                    </div>
                    <div class="student-details">
                        <i class="fas fa-building me-1"></i>{{ $student->department->name ?? 'N/A' }}
                        @if($student->major)
                            - {{ $student->major->name }}
                        @endif
                    </div>
                    <div class="student-details mt-1">
                        <span class="badge-gender {{ $student->gender == 'male' ? 'badge-male' : 'badge-female' }}">
                            {{ $student->gender == 'male' ? 'ប្រុស' : 'ស្រី' }}
                        </span>
                        @if($student->phone)
                            <span class="ms-2"><i class="fas fa-phone me-1"></i>{{ $student->phone }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="action-buttons">
                <a href="{{ route('students.show', $student->id) }}" class="btn-action btn-view" title="មើល">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('students.edit', $student->id) }}" class="btn-action btn-edit" title="កែប្រែ">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action btn-delete" title="លុប" onclick="return confirm('តើអ្នកចង់លុបមែនទេ?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <i class="fas fa-user-graduate fa-3x text-muted mb-3"></i>
            <p class="text-muted">គ្មានសិស្ស</p>
        </div>
    </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $students->links() }}
</div>

<script>
function loadMajors(deptId) {
    var majorSelect = document.getElementById('majorSelect');
    majorSelect.innerHTML = '<option value="">-- ឯកទេស --</option>';
    
    if (deptId) {
        fetch('/students/get-majors/' + deptId)
            .then(response => response.json())
            .then(data => {
                data.forEach(function(major) {
                    var option = document.createElement('option');
                    option.value = major.id;
                    option.textContent = major.name;
                    majorSelect.appendChild(option);
                });
            });
    }
}
</script>
@endsection
