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
    
    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        padding: 24px;
    }
    
    .form-card h5 {
        color: #475569;
        font-size: 1rem;
        text-transform: uppercase;
        margin-bottom: 20px;
        font-weight: 600;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
    }
    
    .form-label {
        font-weight: 500;
        color: #374151;
        margin-bottom: 6px;
    }
    
    .required {
        color: #dc2626;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        border: none;
        padding: 12px 32px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
    }
    
    .profile-upload {
        text-align: center;
        margin-bottom: 20px;
    }
    
    .profile-preview {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #e2e8f0;
        margin-bottom: 10px;
    }
    
    .profile-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
        font-weight: 700;
        margin: 0 auto 10px;
    }
    
    .flex-form .mb-3 {
        margin-bottom: 1rem;
    }
    
    .flex-form .form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .flex-form .form-row > div {
        flex: 1;
        min-width: 200px;
    }
</style>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">👨‍🎓 កែប្រែព័ត៌មានសិស្ស</h2>
            <p style="opacity: 0.9; margin: 0;">កែប្រែព័ត៌មាន {{ $student->name }}</p>
        </div>
        <a href="{{ route('students.index') }}" class="btn btn-light">
            <i class="fas fa-arrow-left me-2"></i>ត្រលប់
        </a>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data" class="flex-form">
        @csrf
        @method('PUT')
        
        <div class="profile-upload">
            <input type="file" name="profile_image" id="profileImageInput" accept="image/*" style="display: none;" onchange="previewProfileImage(event)">
            @if($student->photo)
                <img src="{{ asset('storage/' . $student->photo) }}" class="profile-preview" id="profilePreview">
            @else
                <div class="profile-placeholder" id="profilePreview">
                    <span>{{ substr($student->name, 0, 1) }}</span>
                </div>
            @endif
            <label for="profileImageInput" class="btn btn-sm btn-outline-primary mt-2" style="cursor: pointer;">
                <i class="fas fa-camera me-1"></i> បង្ហោះរូបភាព
            </label>
        </div>
        
        <h5><i class="fas fa-user me-2"></i>ព័ត៌មានផាសាស</h5>
        
        <div class="form-row">
            <div>
                <div class="mb-3">
                    <label class="form-label">ឈ្មោះ <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div>
                <div class="mb-3">
                    <label class="form-label">អ៊ីមែល <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ $student->email }}" required>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        
        <div class="form-row">
            <div>
                <div class="mb-3">
                    <label class="form-label">ភេទ <span class="required">*</span></label>
                    <select name="gender" class="form-select" required>
                        <option value="">-- ជ្រើសរើស --</option>
                        <option value="male" {{ $student->gender == 'male' ? 'selected' : '' }}>ប្រុស</option>
                        <option value="female" {{ $student->gender == 'female' ? 'selected' : '' }}>ស្រី</option>
                    </select>
                    @error('gender')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div>
                <div class="mb-3">
                    <label class="form-label">លេខទូរស័ព្ទ</label>
                    <input type="text" name="phone" class="form-control" value="{{ $student->phone }}">
                </div>
            </div>
        </div>
        
        <div class="form-row">
            <div>
                <div class="mb-3">
                    <label class="form-label">ដេប៉ាតេម៉េន <span class="required">*</span></label>
                    <select name="department_id" class="form-select" id="deptSelect" onchange="loadMajors()" required>
                        <option value="">-- ជ្រើសរើស --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ $student->department_id == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div>
                <div class="mb-3">
                    <label class="form-label">ឯកទេស <span class="required">*</span></label>
                    <select name="major_id" class="form-select" id="majorSelect" required>
                        <option value="">-- ជ្រើសរើស --</option>
                        @foreach($majors as $major)
                            <option value="{{ $major->id }}" {{ $student->major_id == $major->id ? 'selected' : '' }}>
                                {{ $major->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('major_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        
        <div class="form-row">
            <div>
                <div class="mb-3">
                    <label class="form-label">ថ្ងៃកំណើត</label>
                    <input type="date" name="date_of_birth" class="form-control" value="{{ $student->date_of_birth }}">
                </div>
            </div>
            <div>
                <div class="mb-3">
                    <label class="form-label">អាស័យដ្ឋាន</label>
                    <input type="text" name="address" class="form-control" value="{{ $student->address }}">
                </div>
            </div>
        </div>
        
        <div class="mt-4 text-end">
            <button type="submit" class="btn-save">
                <i class="fas fa-save me-2"></i>រក្សាទុក
            </button>
        </div>
    </form>
</div>

<script>
function loadMajors() {
    var deptId = document.getElementById('deptSelect').value;
    var majorSelect = document.getElementById('majorSelect');
    majorSelect.innerHTML = '<option value="">-- ជ្រើសរើស --</option>';
    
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

function previewProfileImage(event) {
    var reader = new FileReader();
    reader.onload = function() {
        var output = document.getElementById('profilePreview');
        output.outerHTML = '<img src="' + reader.result + '" class="profile-preview" id="profilePreview">';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
