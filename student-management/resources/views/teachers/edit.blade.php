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
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-weight: 500; color: #374151; margin-bottom: 8px; font-size: 0.875rem; }
    .form-label .required { color: #dc2626; }
    
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.875rem;
        transition: all 0.2s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
    
    .photo-current {
        width: 120px;
        height: 120px;
        border-radius: 12px;
        object-fit: cover;
        margin: 0 auto;
        display: block;
    }
    
    .photo-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 12px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        color: white;
        font-size: 2.5rem;
    }
    
    .btn-save { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none; padding: 12px 32px; border-radius: 10px; font-weight: 500; color: white; }
    .btn-save:hover { background: linear-gradient(135deg, #d97706 0%, #b45309 100%); }
    .btn-cancel { background: #f1f5f9; border: none; padding: 12px 24px; border-radius: 10px; color: #64748b; font-weight: 500; }
    .btn-cancel:hover { background: #e2e8f0; color: #1e293b; }
    .form-control.is-invalid, .form-select.is-invalid { border-color: #dc2626; }
    .invalid-feedback { color: #dc2626; font-size: 0.875rem; margin-top: 4px; display: block; }
    .btn-cancel { background: #f1f5f9; border: none; padding: 12px 24px; border-radius: 10px; color: #64748b; font-weight: 500; }
    .btn-cancel:hover { background: #e2e8f0; color: #1e293b; }
    
    .gender-option { display: flex; gap: 12px; }
    .gender-option .form-check-input { display: none; }
    .gender-option .form-check-label {
        flex: 1; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 10px; margin: 0; cursor: pointer; text-align: center; transition: all 0.2s;
    }
    .gender-option .form-check-label:hover { border-color: #cbd5e1; }
    .gender-option .form-check-input:checked + .form-check-label { border-color: #f59e0b; background: #fffbeb; color: #f59e0b; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">កែប្រែគ្រូ</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $teacher->name }}</p>
        </div>
        <a href="{{ route('teachers.index') }}" class="btn" style="background: rgba(255,255,255,0.2); color: white;">
            <i class="fas fa-arrow-left me-2"></i>ត្រលប់
        </a>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('teachers.update', $teacher->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group text-center">
                        <label class="form-label">រូបថត</label>
                        @if($teacher->photo && file_exists(public_path('storage/' . $teacher->photo)))
                            <img src="{{ asset('storage/' . $teacher->photo) }}" class="photo-current mb-2" alt="{{ $teacher->name }}">
                        @else
                            <div class="photo-placeholder mb-2">
                                {{ substr($teacher->name, 0, 1) }}
                            </div>
                        @endif
                        <label for="photo" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-camera me-2"></i>ផ្លាស់ប្តូរ
                        </label>
                        <input type="file" id="photo" name="photo" accept="image/*" style="display: none;">
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">ឈ្មោះ ពេញ <span class="required">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $teacher->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">អ៊ីមែល <span class="required">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $teacher->email) }}" required>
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
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->phone) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">ថ្ងៃខែឆ្នាំកំណើត</label>
                                <input type="date" name="date_of_birth" class="form-control" value="{{ $teacher->date_of_birth }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">ភេទ</label>
                        <div class="gender-option">
                            <input type="radio" name="gender" id="male" value="male" class="form-check-input" {{ old('gender', $teacher->gender) == 'male' ? 'checked' : '' }}>
                            <label for="male" class="form-check-label"><i class="fas fa-mars me-2"></i>ប្រុស</label>
                            <input type="radio" name="gender" id="female" value="female" class="form-check-input" {{ old('gender', $teacher->gender) == 'female' ? 'checked' : '' }}>
                            <label for="female" class="form-check-label"><i class="fas fa-venus me-2"></i>ស្រី</label>
                            <input type="radio" name="gender" id="other" value="other" class="form-check-input" {{ old('gender', $teacher->gender) == 'other' ? 'checked' : '' }}>
                            <label for="other" class="form-check-label"><i class="fas fa-venus-mars me-2"></i>ផ្សេងៗ</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">អាស័យដ្ឋាន</label>
                        <textarea name="address" class="form-control" rows="2">{{ $teacher->address }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">ដេប៉ាតេម៉េន</label>
                                <select name="department_id" id="department_id" class="form-select">
                                    <option value="">-- ជ្រើសរើសដេប៉ាតេម៉េន --</option>
                                    @forelse($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', $teacher->department_id) == $dept->id ? 'selected' : '' }}>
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
                                        <option value="{{ $major->id }}" data-department="{{ $major->department_id }}" {{ old('major_id', $teacher->major_id) == $major->id ? 'selected' : '' }}>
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
            <a href="{{ route('teachers.index') }}" class="btn-cancel"><i class="fas fa-times me-2"></i>បោះបង់</a>
            <button type="submit" class="btn-save"><i class="fas fa-save me-2"></i>ធ្វើបច្ចុប្បន្នភាព</button>
        </div>
    </form>
</div>
@endsection
