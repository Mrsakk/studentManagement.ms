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
    
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    
    .class-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        overflow: hidden;
    }
    
    .class-header {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        padding: 16px 20px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .section-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        margin-top: 12px;
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    
    .student-badge {
        background: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
    }
    
    .modal-header { background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
    .modal-header .modal-title { font-weight: 600; color: #1e293b; }
    .form-label { font-weight: 500; color: #374151; margin-bottom: 8px; }
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
    }
    .form-control:focus, .form-select:focus { border-color: #8b5cf6; box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1); }
    .btn-primary { background: #8b5cf6; border: none; border-radius: 10px; padding: 10px 20px; }
    .btn-primary:hover { background: #7c3aed; }
    
    .student-list {
        max-height: 300px;
        overflow-y: auto;
    }
    
    .student-item {
        display: flex;
        align-items: center;
        padding: 8px 12px;
        border-radius: 8px;
        margin-bottom: 4px;
    }
    
    .student-item:hover { background: #f1f5f9; }
    
    .student-item.enrolled {
        background: #dcfce7;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">ថ្នាក់ & ផ្នែក</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងថ្នាក់ និងផ្នែក</p>
        </div>
        <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#classModal">
            <i class="fas fa-plus me-2"></i>បន្ថែមថ្នាក់
        </button>
    </div>
</div>

<div class="filter-card">
    <form method="GET" action="{{ route('classes.index') }}" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">ឆ្នាំសិក្សា</label>
            <select name="academic_year_id" class="form-select" onchange="this.form.submit()">
                @foreach($academicYears as $year)
                <option value="{{ $year->id }}" {{ $academicYearId == $year->id ? 'selected' : '' }}>
                    {{ $year->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">ដេប៉ាតឺម៉ង់</label>
            <select name="department_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- ទាំងអស់ --</option>
                @foreach($departments as $department)
                <option value="{{ $department->id }}" {{ $departmentId == $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <a href="{{ route('classes.index') }}" class="btn btn-outline-secondary">សំអាត</a>
        </div>
    </form>
</div>

@forelse($classes as $clazz)
<div class="class-card">
    <div class="class-header">
        <div>
            <h5 class="mb-0">{{ $clazz->name }}</h5>
            <small>លេខ: {{ $clazz->numeric_name }}</small>
            @if($clazz->department || $clazz->major)
                <small class="ms-2">
                    {{ $clazz->department->name ?? '' }} {{ $clazz->major->name ? ' - ' . $clazz->major->name : '' }}
                </small>
            @endif
        </div>
        <div>
            <button class="btn btn-sm btn-light me-2" data-bs-toggle="modal" data-bs-target="#editClassModal{{ $clazz->id }}">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-light me-2" data-bs-toggle="modal" data-bs-target="#sectionModal{{ $clazz->id }}">
                <i class="fas fa-plus"></i> ផ្នែក
            </button>
            <form action="{{ route('classes.destroy', $clazz->id) }}" method="POST" class="d-inline" onsubmit="return confirm('តើអ្នកពិតជាចង់លុប {{ $clazz->name }} មែនទេ?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">លុប</button>
            </form>
        </div>
    </div>
    <div class="card-body">
        @forelse($clazz->sections as $section)
        <div class="section-card">
            <div class="section-header">
                <div>
                    <strong>{{ $section->name }}</strong>
                    <span class="student-badge ms-2">
                        <i class="fas fa-users"></i> {{ $section->enrollments->count() }} នាក់
                    </span>
                    @if($section->teacher)
                    <small class="text-muted ms-2">គ្រូ: {{ $section->teacher->name }}</small>
                    @endif
                </div>
                <div>
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#enrollModal{{ $section->id }}">
                        <i class="fas fa-user-plus"></i> ចុះឈ្មោះ
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteSection({{ $section->id }})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            
            @if($section->enrollments->count() > 0)
            <div class="mt-2">
                <small class="text-muted">សិស្ស:</small>
                <div class="d-flex flex-wrap gap-1 mt-1">
                    @foreach($section->enrollments as $enrollment)
                        <span class="student-badge">
                            {{ $enrollment->student->name ?? 'N/A' }}
                        </span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="modal fade" id="enrollModal{{ $section->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <form action="{{ route('classes.bulk-enroll', $section->id) }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">ចុះឈ្មោះសិស្សចូល {{ $section->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">ដេប៉ាតឺម៉ង់</label>
                            <select class="form-select" id="enrollDept{{ $section->id }}" onchange="loadStudentsForEnroll({{ $section->id }})">
                                <option value="">-- ជ្រើសរើស --</option>
                                @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ជំនាញ</label>
                            <select class="form-select" id="enrollMajor{{ $section->id }}" onchange="loadStudentsForEnroll({{ $section->id }})">
                                <option value="">-- ទាំងអស់ --</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">សិស្ស</label>
                            <div class="student-list" id="studentList{{ $section->id }}">
                                <p class="text-muted">ជ្រើសរើសដេប៉ាតឺម៉ង់ជាមុនសិន</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">ចុះឈ្មោះ</button>
                    </div>
                </form>
            </div>
        </div>
        @empty
        <p class="text-muted">គ្មានផ្នែក</p>
        @endforelse
    </div>
</div>

<div class="modal fade" id="editClassModal{{ $clazz->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('classes.update', $clazz->id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">កែប្រែថ្នាក់</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">ឈ្មោះថ្នាក់</label>
                    <input type="text" name="name" class="form-control" value="{{ $clazz->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">លេខ</label>
                    <input type="text" name="numeric_name" class="form-control" value="{{ $clazz->numeric_name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">ដេប៉ាតឺម៉ង់</label>
                    <select name="department_id" class="form-select edit-dept-select" data-clazz-id="{{ $clazz->id }}">
                        <option value="">-- ជ្រើសរើស ដេប៉ាតឺម៉ង់ --</option>
                        @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ $clazz->department_id == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">ជំនាញ</label>
                    <select name="major_id" class="form-select edit-major-select" id="editMajor{{ $clazz->id }}">
                        <option value="">-- ជ្រើសរើស ជំនាញ --</option>
                        @foreach($majors as $major)
                        <option value="{{ $major->id }}" data-department="{{ $major->department_id }}" {{ $clazz->major_id == $major->id ? 'selected' : '' }}>
                            {{ $major->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">រក្សាទុក</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="sectionModal{{ $clazz->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('sections.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">បន្ថែមផ្នែក</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="class_id" value="{{ $clazz->id }}">
                <div class="mb-3">
                    <label class="form-label">ឈ្មោះផ្នែក</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">គ្រូបង្រៀន</label>
                    <select name="teacher_id" class="form-select">
                        <option value="">-- ជ្រើសរើស --</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">បង្កើត</button>
            </div>
        </form>
    </div>
</div>
@empty
<div class="alert alert-info">គ្មានថ្នាក់ ។ ចុះបន្ថែម</div>
@endforelse

<div class="modal fade" id="classModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('classes.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">បន្ថែមថ្នាក់</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">ឈ្មោះថ្នាក់</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">លេខ</label>
                    <input type="text" name="numeric_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">ឆ្នាំសិក្សា</label>
                    <select name="academic_year_id" class="form-select">
                        @foreach($academicYears as $year)
                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">ដេប៉ាតឺម៉ង់</label>
                    <select name="department_id" class="form-select" id="departmentSelect" onchange="filterMajors()">
                        <option value="">-- ជ្រើសរើស ដេប៉ាតឺម៉ង់ --</option>
                        @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">ជំនាញ</label>
                    <select name="major_id" class="form-select" id="majorSelect">
                        <option value="">-- ជ្រើសរើស ជំនាញ --</option>
                        @foreach($majors as $major)
                        <option value="{{ $major->id }}" data-department="{{ $major->department_id }}">{{ $major->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">បង្កើត</button>
            </div>
        </form>
    </div>
</div>

<script>
function filterMajors() {
    const deptId = document.getElementById('departmentSelect').value;
    const majorSelect = document.getElementById('majorSelect');
    const majorOptions = majorSelect.querySelectorAll('option');
    
    majorOptions.forEach(option => {
        if (option.value === '') return;
        if (deptId === '' || option.dataset.department === deptId) {
            option.style.display = '';
        } else {
            option.style.display = 'none';
        }
    });
    majorSelect.value = '';
}

function filterEditMajors(selectElement) {
    const clazzId = selectElement.dataset.clazzId;
    const deptId = selectElement.value;
    const majorSelect = document.getElementById('editMajor' + clazzId);
    const majorOptions = majorSelect.querySelectorAll('option');
    
    majorOptions.forEach(option => {
        if (option.value === '') return;
        if (deptId === '' || option.dataset.department === deptId) {
            option.style.display = '';
        } else {
            option.style.display = 'none';
        }
    });
}

document.querySelectorAll('.edit-dept-select').forEach(select => {
    select.addEventListener('change', function() {
        filterEditMajors(this);
    });
    filterEditMajors(select);
});

document.getElementById('departmentSelect')?.addEventListener('change', filterMajors);

function loadStudentsForEnroll(sectionId) {
    const deptId = document.getElementById('enrollDept' + sectionId).value;
    const majorSelect = document.getElementById('enrollMajor' + sectionId);
    const studentList = document.getElementById('studentList' + sectionId);
    
    if (!deptId) {
        studentList.innerHTML = '<p class="text-muted">ជ្រើសរើសដេប៉ាតេម៉េនជាមុនសិន</p>';
        majorSelect.innerHTML = '<option value="">-- ទាំងអស់ --</option>';
        return;
    }
    
    studentList.innerHTML = '<p class="text-center"><i class="fas fa-spinner fa-spin"></i> កំពុងផ្ទុក...</p>';
    
    fetch('/get-majors/' + deptId)
        .then(response => response.json())
        .then(majors => {
            majorSelect.innerHTML = '<option value="">-- ទាំងអស់ --</option>';
            majors.forEach(major => {
                const option = document.createElement('option');
                option.value = major.id;
                option.textContent = major.name;
                majorSelect.appendChild(option);
            });
        });
    
    const majorId = majorSelect.value;
    fetch('{{ route("classes.get-students") }}?department_id=' + deptId + '&major_id=' + majorId + '&section_id=' + sectionId)
        .then(response => response.json())
        .then(data => {
            if (data.students.length === 0) {
                studentList.innerHTML = '<p class="text-muted">គ្មានសិស្ស</p>';
                return;
            }
            
            let html = '';
            data.students.forEach(student => {
                const isEnrolled = data.enrolled_student_ids.includes(student.id);
                html += `
                    <div class="student-item ${isEnrolled ? 'enrolled' : ''}">
                        <input type="checkbox" name="student_ids[]" value="${student.id}" ${isEnrolled ? 'checked' : ''} class="me-2">
                        <span>${student.name}</span>
                        <small class="text-muted ms-auto">${student.major ? student.major.name : ''}</small>
                    </div>
                `;
            });
            studentList.innerHTML = html;
        });
}

function deleteSection(sectionId) {
    if (confirm('តើអ្នកពិតជាចង់លុបផ្នែកនេះមែនទេ? សិស្សទាំងអស់នឹងត្រូវដោះចេញ។')) {
        fetch('/sections/' + sectionId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('កំហុសក្នុងការលុប');
            }
        })
        .catch(error => {
            alert('កំហុសក្នុងការលុប');
        });
    }
}
</script>
@endsection
