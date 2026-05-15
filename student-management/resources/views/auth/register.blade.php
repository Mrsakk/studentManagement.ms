@extends('layouts.guest')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="form-group">
        <label class="form-label">ឈ្មោះ <span class="required">*</span></label>
        <input type="text" name="name" class="form-control" 
               value="{{ old('name') }}" required autofocus
               placeholder="ឈ្មោះ ពេញ">
        @error('name')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label">អ៊ីមែល <span class="required">*</span></label>
        <input type="email" name="email" class="form-control" 
               value="{{ old('email') }}" required
               placeholder="email@example.com">
        @error('email')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label">តួនាទី <span class="required">*</span></label>
        <select name="role" class="form-control" id="roleSelect" required onchange="toggleFields()">
            <option value="">-- ជ្រើសរើស --</option>
            <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>សិស្ស</option>
            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>គ្រូ</option>
            <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>បុគ្គលិកា</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>អាជ្ញាកណ្តាល</option>
        </select>
        @error('role')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <!-- Student Fields -->
    <div id="studentFields" style="display: none;">
        <div class="form-group">
            <label class="form-label">ដេប៉ាតេម៉េន</label>
            <select name="department_id" class="form-control" id="studentDeptSelect" onchange="loadStudentMajors()">
                <option value="">-- ជ្រើសរើស --</option>
                @foreach(App\Models\Department::all() as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">ឯកទេស</label>
            <select name="major_id" class="form-control" id="studentMajorSelect">
                <option value="">-- ជ្រើសរើស --</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">ថ្នាក់</label>
            <select name="class_id" class="form-control" id="studentClassSelect" onchange="loadStudentSections()">
                <option value="">-- ជ្រើសរើស --</option>
                @foreach(App\Models\Clazz::where('academic_year_id', App\Models\AcademicYear::where('is_active', true)->first()?->id)->get() as $clazz)
                    <option value="{{ $clazz->id }}">{{ $clazz->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">ផ្នែក</label>
            <select name="section_id" class="form-control" id="studentSectionSelect">
                <option value="">-- ជ្រើសរើស --</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">ពាក្យសំងាត់ <span class="required">*</span></label>
            <input type="password" name="password" class="form-control" autocomplete="new-password" placeholder="••••••••">
            @error('password')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">បញ្ជាក់ពាក្យសំងាត់ <span class="required">*</span></label>
            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" placeholder="••••••••">
        </div>
    </div>

    <!-- Teacher Fields -->
    <div id="teacherFields" style="display: none;">
        <div class="form-group">
            <label class="form-label">ដេប៉ាតេម៉េន</label>
            <select name="department_id" class="form-control" id="teacherDeptSelect" onchange="loadTeacherMajors()">
                <option value="">-- ជ្រើសរើស --</option>
                @foreach(App\Models\Department::all() as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">ឯកទេស</label>
            <select name="major_id" class="form-control" id="teacherMajorSelect">
                <option value="">-- ជ្រើសរើស --</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">ភេទ</label>
        <select name="gender" class="form-control">
            <option value="">-- ជ្រើសរើស --</option>
            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ប្រុស</option>
            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>ស្រី</option>
        </select>
    </div>

    <div class="form-group">
        <label class="form-label">លេខទូរស័ព្ទ</label>
        <input type="text" name="phone" class="form-control" 
               value="{{ old('phone') }}"
               placeholder="012 345 678">
    </div>

    <div class="form-group" id="mainPasswordField">
        <label class="form-label">ពាក្យសំងាត់ <span class="required">*</span></label>
        <input type="password" name="password" class="form-control" 
               required autocomplete="new-password"
               placeholder="••••••••">
        @error('password')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group" id="mainPasswordConfirmField">
        <label class="form-label">បញ្ជាក់ពាក្យសំងាត់ <span class="required">*</span></label>
        <input type="password" name="password_confirmation" class="form-control" 
               required autocomplete="new-password"
               placeholder="••••••••">
        @error('password_confirmation')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn-login">
        <i class="fas fa-user-plus me-2"></i>ចុះឈ្មោះ
    </button>

    <div class="forgot-link">
        <a href="{{ route('login') }}">
            <i class="fas fa-sign-in-alt me-1"></i>មានគណនីរួចហើយ?
        </a>
    </div>
</form>

<script>
function toggleFields() {
    var role = document.getElementById('roleSelect').value;
    document.getElementById('studentFields').style.display = (role === 'student') ? 'block' : 'none';
    document.getElementById('teacherFields').style.display = (role === 'teacher') ? 'block' : 'none';
    
    var mainPasswordField = document.getElementById('mainPasswordField');
    var mainPasswordConfirmField = document.getElementById('mainPasswordConfirmField');
    
    if (role === 'student') {
        mainPasswordField.style.display = 'none';
        mainPasswordConfirmField.style.display = 'none';
    } else {
        mainPasswordField.style.display = 'block';
        mainPasswordConfirmField.style.display = 'block';
    }
}

function loadStudentMajors() {
    var deptId = document.getElementById('studentDeptSelect').value;
    var majorSelect = document.getElementById('studentMajorSelect');
    majorSelect.innerHTML = '<option value="">-- ជ្រើសរើស --</option>';
    
    if (deptId) {
        fetch('/get-majors/' + deptId)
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

function loadStudentSections() {
    var classId = document.getElementById('studentClassSelect').value;
    var sectionSelect = document.getElementById('studentSectionSelect');
    sectionSelect.innerHTML = '<option value="">-- ជ្រើសរើស --</option>';
    
    if (classId) {
        fetch('/get-sections/' + classId)
            .then(response => response.json())
            .then(data => {
                data.forEach(function(section) {
                    var option = document.createElement('option');
                    option.value = section.id;
                    option.textContent = 'ផ្នែក ' + section.name;
                    sectionSelect.appendChild(option);
                });
            });
    }
}

function loadTeacherMajors() {
    var deptId = document.getElementById('teacherDeptSelect').value;
    var majorSelect = document.getElementById('teacherMajorSelect');
    majorSelect.innerHTML = '<option value="">-- ជ្រើសរើស --</option>';
    
    if (deptId) {
        fetch('/get-majors/' + deptId)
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

toggleFields();
</script>
@endsection
