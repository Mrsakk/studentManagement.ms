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
    
    .form-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    
    .form-group { margin-bottom: 20px; }
    
    .form-label {
        display: block;
        font-weight: 500;
        color: #374151;
        margin-bottom: 8px;
        font-size: 0.875rem;
    }
    
    .form-label .required { color: #dc2626; }
    
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.875rem;
        transition: all 0.2s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }
    
    .photo-upload {
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .photo-upload:hover { border-color: #10b981; background: #f8fafc; }
    
    .photo-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 12px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        color: white;
        font-size: 2.5rem;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 500;
    }
    
    .btn-save:hover { opacity: 0.9; }
    
    .btn-cancel {
        background: #f1f5f9;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        color: #64748b;
        font-weight: 500;
    }
    
    .btn-cancel:hover { background: #e2e8f0; color: #1e293b; }
    
    .form-control.is-invalid, .form-select.is-invalid { border-color: #dc2626; }
    .invalid-feedback { color: #dc2626; font-size: 0.875rem; margin-top: 4px; display: block; }
        border-radius: 10px;
        color: #64748b;
        font-weight: 500;
    }
    
    .btn-cancel:hover { background: #e2e8f0; color: #1e293b; }
    
    .gender-option { display: flex; gap: 12px; }
    .gender-option .form-check-input { display: none; }
    .gender-option .form-check-label {
        flex: 1;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        margin: 0;
        cursor: pointer;
        text-align: center;
        transition: all 0.2s;
    }
    .gender-option .form-check-label:hover { border-color: #cbd5e1; }
    .gender-option .form-check-input:checked + .form-check-label {
        border-color: #10b981;
        background: #ecfdf5;
        color: #10b981;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">បន្ថែមគ្រូថ្មី</h2>
            <p style="opacity: 0.9; margin: 0;">បំពេញព័ត៌មានគ្រូ</p>
        </div>
        <a href="{{ route('teachers.index') }}" class="btn" style="background: rgba(255,255,255,0.2); color: white;">
            <i class="fas fa-arrow-left me-2"></i>ត្រលប់
        </a>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('teachers.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group text-center">
                        <label class="form-label">រូបថត</label>
                        <div class="photo-upload" onclick="document.getElementById('photo').click()">
                            <input type="file" id="photo" name="photo" accept="image/*" style="display: none;" onchange="previewPhoto(event)">
                            <div class="photo-placeholder" id="photoPlaceholder">
                                <i class="fas fa-camera"></i>
                            </div>
                            <p class="mt-2 text-muted" style="font-size: 0.75rem;">ចុចដើម្បីផ្ទុក</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">ឈ្មោះ ពេញ <span class="required">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">អ៊ីមែល <span class="required">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">លេខទូរស័ព្ទ</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">ថ្ងៃខែឆ្នាំកំណើត</label>
                                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">ភេទ</label>
                        <div class="gender-option">
                            <input type="radio" name="gender" id="male" value="male" class="form-check-input" {{ old('gender') == 'male' ? 'checked' : '' }}>
                            <label for="male" class="form-check-label"><i class="fas fa-mars me-2"></i>ប្រុស</label>
                            
                            <input type="radio" name="gender" id="female" value="female" class="form-check-input" {{ old('gender') == 'female' ? 'checked' : '' }}>
                            <label for="female" class="form-check-label"><i class="fas fa-venus me-2"></i>ស្រី</label>
                            
                            <input type="radio" name="gender" id="other" value="other" class="form-check-input" {{ old('gender') == 'other' ? 'checked' : '' }}>
                            <label for="other" class="form-check-label"><i class="fas fa-venus-mars me-2"></i>ផ្សេងៗ</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">អាស័យដ្ឋាន</label>
                        <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">ដេប៉ាតេម៉េន</label>
                                <select name="department_id" id="department_id" class="form-select">
                                    <option value="">-- ជ្រើសរើសដេប៉ាតេម៉េន --</option>
                                    @forelse($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @empty
                                        <option value="">គ្មានដេប៉ាតេម៉េន</option>
                                    @endforelse
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">ឯកទេស</label>
                                <select name="major_id" id="major_id" class="form-select">
                                    <option value="">-- ជ្រើសរើសឯកទេស --</option>
                                    @forelse($majors as $major)
                                        <option value="{{ $major->id }}" data-department="{{ $major->department_id }}" {{ old('major_id') == $major->id ? 'selected' : '' }}>
                                            {{ $major->name }}
                                        </option>
                                    @empty
                                        <option value="">គ្មានឯកទេស</option>
                                    @endforelse
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-4 border-top d-flex justify-content-between">
            <a href="{{ route('teachers.index') }}" class="btn-cancel">
                <i class="fas fa-times me-2"></i>បោះបង់
            </a>
            <button type="submit" class="btn-save">
                <i class="fas fa-save me-2"></i>រក្សាទុក
            </button>
        </div>
    </form>
</div>

<script>
function previewPhoto(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photoPlaceholder').innerHTML = '<img src="' + e.target.result + '" style="width:120px;height:120px;border-radius:12px;object-fit:cover;">';
        }
        reader.readAsDataURL(file);
    }
}

document.getElementById('department_id')?.addEventListener('change', function() {
    const deptId = this.value;
    const majorSelect = document.getElementById('major_id');
    
    Array.from(majorSelect.options).forEach(option => {
        if (option.value === '') return;
        const optionDept = option.getAttribute('data-department');
        option.style.display = !deptId || optionDept === deptId ? '' : 'none';
    });
    
    if (majorSelect.value) {
        const selectedOption = majorSelect.options[majorSelect.selectedIndex];
        if (selectedOption.getAttribute('data-department') !== deptId) {
            majorSelect.value = '';
        }
    }
});
</script>
@endsection
