@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .form-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }
    
    .form-select, .form-control {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
    }
    
    .form-select:focus, .form-control:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        color: white;
        font-weight: 600;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }
</style>

<div class="page-header-card">
    <h2 style="font-weight: 700; margin-bottom: 4px;">បង្កើតវិក្កយបត្រ</h2>
    <p style="opacity: 0.9; margin: 0;">បង្កើតវិក្កយបត្រថ្លៃសេវា</p>
</div>

<div class="form-card">
    <form action="{{ route('fees.invoices.store') }}" method="POST">@csrf
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">ថ្នាក់ <span class="text-danger">*</span></label>
                <select id="class_id" class="form-select" required>
                    <option value="">-- ជ្រើសរើស --</option>
                    @php
                    $classes = App\Models\Clazz::where('academic_year_id', $academicYearId)->get();
                    @endphp
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label">បន្ទប់ <span class="text-danger">*</span></label>
                <select id="section_id" name="section_id" class="form-select" required disabled>
                    <option value="">-- ជ្រើសរើស --</option>
                </select>
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label">សិស្ស <span class="text-danger">*</span></label>
                <select id="student_id" name="student_id" class="form-select" required disabled>
                    <option value="">-- ជ្រើសរើស --</option>
                </select>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">ប្រភេទថ្លៃសេវា <span class="text-danger">*</span></label>
                <select name="fee_structure_id" class="form-select" required>
                    <option value="">-- ជ្រើសរើស --</option>
                    @foreach($structures as $s)
                    <option value="{{ $s->id }}">{{ $s->feeCategory->name }} - ${{ $s->amount }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">ថ្ងៃផុតកំណត់ <span class="text-danger">*</span></label>
                <input type="date" name="due_date" class="form-control" required>
            </div>
            
            <input type="hidden" name="academic_year_id" value="{{ $academicYearId }}">
        </div>
        
        <button type="submit" class="btn btn-submit">
            <i class="fas fa-plus me-2"></i>បង្កើត
        </button>
        <a href="{{ route('fees.invoices') }}" class="btn btn-secondary ms-2">បោះបង់</a>
    </form>
</div>

<script>
document.getElementById('class_id').addEventListener('change', function() {
    const classId = this.value;
    const sectionSelect = document.getElementById('section_id');
    const studentSelect = document.getElementById('student_id');
    
    sectionSelect.innerHTML = '<option value="">-- ជ្រើសរើស --</option>';
    studentSelect.innerHTML = '<option value="">-- ជ្រើសរើស --</option>';
    studentSelect.disabled = true;
    
    if (classId) {
        sectionSelect.disabled = false;
        fetch(`/fees/get-sections/${classId}`)
            .then(response => response.json())
            .then(data => {
                data.forEach(section => {
                    const option = document.createElement('option');
                    option.value = section.id;
                    option.textContent = section.name;
                    sectionSelect.appendChild(option);
                });
            });
    } else {
        sectionSelect.disabled = true;
    }
});

document.getElementById('section_id').addEventListener('change', function() {
    const sectionId = this.value;
    const studentSelect = document.getElementById('student_id');
    
    studentSelect.innerHTML = '<option value="">-- ជ្រើសរើស --</option>';
    
    if (sectionId) {
        studentSelect.disabled = false;
        fetch(`/fees/get-students/${sectionId}`)
            .then(response => response.json())
            .then(data => {
                data.forEach(student => {
                    const option = document.createElement('option');
                    option.value = student.id;
                    option.textContent = student.name;
                    studentSelect.appendChild(option);
                });
            });
    } else {
        studentSelect.disabled = true;
    }
});
</script>
@endsection