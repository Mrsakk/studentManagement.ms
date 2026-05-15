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
    
    .avatar-lg {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
    }
    
    .assignment-card {
        background: #f8fafc;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 8px;
        border-left: 3px solid #059669;
    }
    
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">👨‍🏫 ប្រវត្តិរូបគ្រូ</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រង ប្រវត្តិរូប និង មុខវិជ្ជា</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
</div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="info-card text-center">
            <div class="avatar-lg mx-auto mb-3">
                {{ substr($user->name, 0, 1) }}
            </div>
            <h4>{{ $user->name }}</h4>
            <p class="text-muted">{{ $user->email }}</p>
            <span class="badge bg-success">គ្រូ</span>
            
            <hr>
            
            <div class="text-start">
                <p><strong>ដេប៉ាតេម៉េន:</strong> {{ $user->department->name ?? 'N/A' }}</p>
                <p><strong>ឯកទេស:</strong> {{ $user->major->name ?? 'N/A' }}</p>
                <p><strong>លេខទូរស័ព្ទ:</strong> {{ $user->phone ?? 'N/A' }}</p>
                <p><strong>ភេទ:</strong> {{ $user->gender == 'male' ? 'ប្រុស' : ($user->gender == 'female' ? 'ស្រី' : 'N/A') }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="info-card">
            <h5><i class="fas fa-user-edit me-2"></i>កែប្រែ ប្រវត្តិរូប</h5>
            
            <form action="{{ route('teacher.profile.update') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">ឈ្មោះ</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">លេខទូរស័ព្ទ</label>
                            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">ដេប៉ាតេម៉េន</label>
                            <select name="department_id" class="form-select" id="deptSelect">
                                <option value="">-- ជ្រើសរើស --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $user->department_id == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">ឯកទេស</label>
                            <select name="major_id" class="form-select" id="majorSelect">
                                <option value="">-- ជ្រើសរើស --</option>
                                @foreach($majors as $major)
                                    <option value="{{ $major->id }}" {{ $user->major_id == $major->id ? 'selected' : '' }}>
                                        {{ $major->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">ភេទ</label>
                            <select name="gender" class="form-select">
                                <option value="">-- ជ្រើសរើស --</option>
                                <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>ប្រុស</option>
                                <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>ស្រី</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">ថ្ងៃកំណើត</label>
                            <input type="date" name="date_of_birth" class="form-control" value="{{ $user->date_of_birth }}">
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">អាស័យដ្ឋាន</label>
                    <textarea name="address" class="form-control" rows="2">{{ $user->address }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> រក្សាទុក
                </button>
            </form>
        </div>
        
        <div class="info-card">
            <h5><i class="fas fa-book me-2"></i>មុខវិជ្ជា និង ថ្នាក់</h5>
            
            <form action="{{ route('teacher.assign-subject') }}" method="POST" class="mb-4">
                @csrf
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="flex-fill" style="min-width: 150px;">
                        <select name="class_id" class="form-select" id="classSelect" onchange="loadSections()">
                            <option value="">-- ជ្រើសរើសថ្នាក់ --</option>
                            @foreach($classes as $clazz)
                                <option value="{{ $clazz->id }}">{{ $clazz->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-fill" style="min-width: 120px;">
                        <select name="section_id" class="form-select" id="sectionSelect">
                            <option value="">-- ផ្នែក --</option>
                        </select>
                    </div>
                    <div class="flex-fill" style="min-width: 150px;">
                        <select name="subject_id" class="form-select" id="subjectSelect">
                            <option value="">-- មុខវិជ្ជា --</option>
                        </select>
                    </div>
                    <div style="min-width: 100px;">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-plus me-1"></i> បន្ថែម
                        </button>
                    </div>
                </div>
            </form>
            
            <h6>មុខវិជ្ជា ដែលបានចាត់តាំង:</h6>
            
            @forelse($assignments as $assignment)
                <div class="assignment-card d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $assignment->subject->name ?? 'N/A' }}</strong>
                        <br>
                        <small class="text-muted">
                            {{ $assignment->section->clazz->name ?? '' }} - ផ្នែក {{ $assignment->section->name ?? '' }}
                        </small>
                    </div>
                    <form action="{{ route('teacher.assignment.remove', $assignment->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('តើអ្នកចង់លុប?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-muted text-center">មិនមានមុខវិជ្ជាទេ</p>
            @endforelse
        </div>
    </div>
</div>

<script>
function loadSections() {
    var classId = document.getElementById('classSelect').value;
    var sectionSelect = document.getElementById('sectionSelect');
    var subjectSelect = document.getElementById('subjectSelect');
    
    sectionSelect.innerHTML = '<option value="">-- ផ្នែក --</option>';
    subjectSelect.innerHTML = '<option value="">-- មុខវិជ្ជា --</option>';
    
    if (classId) {
        fetch('/teacher/get-sections/' + classId)
            .then(response => response.json())
            .then(data => {
                data.forEach(function(section) {
                    var option = document.createElement('option');
                    option.value = section.id;
                    option.textContent = 'ផ្នែក ' + section.name;
                    sectionSelect.appendChild(option);
                });
            });
        
        fetch('/teacher/get-subjects/' + classId)
            .then(response => response.json())
            .then(data => {
                data.forEach(function(subject) {
                    var option = document.createElement('option');
                    option.value = subject.id;
                    option.textContent = subject.name;
                    subjectSelect.appendChild(option);
                });
            });
    }
}
</script>
@endsection
