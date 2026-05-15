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
    
    .form-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        padding: 24px;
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
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }
    
    .btn-save { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border: none; padding: 12px 32px; border-radius: 10px; font-weight: 500; color: white; }
    .btn-save:hover { opacity: 0.9; }
    .btn-cancel { background: #f1f5f9; border: none; padding: 12px 24px; border-radius: 10px; color: #64748b; font-weight: 500; }
    .btn-cancel:hover { background: #e2e8f0; color: #1e293b; }
    .form-control.is-invalid, .form-select.is-invalid { border-color: #dc2626; }
    .invalid-feedback { color: #dc2626; font-size: 0.875rem; margin-top: 4px; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">បង្កើតឯកទេសថ្មី</h2>
            <p style="opacity: 0.9; margin: 0;">បំពេញព័ត៌មានឯកទេស</p>
        </div>
        <a href="{{ route('majors.index') }}" class="btn" style="background: rgba(255,255,255,0.2); color: white;">
            <i class="fas fa-arrow-left me-2"></i>ត្រលប់
        </a>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('majors.store') }}">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">ឈ្មោះ <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="ឧ. វិទ្យាសាស្ត្រកុំព្យូទ័រ">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">កូដ <span class="required">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" required placeholder="ឧ. CS">
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">ដេប៉ាតេម៉េន <span class="required">*</span></label>
                    <select name="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
                        <option value="">-- ជ្រើសរើស --</option>
                        @forelse($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @empty
                            <option value="" disabled>គ្មានដេប៉ាតេម៉េន</option>
                        @endforelse
                    </select>
                    @error('department_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">ដេប៉ាតេម៉េនម្ចាស់</label>
                    <select name="owner_department_id" class="form-select">
                        <option value="">-- ជ្រើសរើស --</option>
                        @forelse($ownerDepartments as $dept)
                            <option value="{{ $dept->id }}" {{ old('owner_department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @empty
                            <option value="" disabled>គ្មានដេប៉ាតេម៉េន</option>
                        @endforelse
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">ស្ថានភាព</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>សកម្ម</option>
                        <option value="0" {{ old('is_active', 1) == 0 ? 'selected' : '' }}>មិនសកម្ម</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">បរិយាយ</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>
        <div class="d-flex justify-content-between">
            <a href="{{ route('majors.index') }}" class="btn-cancel">
                <i class="fas fa-times me-2"></i>បោះបង់
            </a>
            <button type="submit" class="btn-save">
                <i class="fas fa-save me-2"></i>រក្សាទុក
            </button>
        </div>
    </form>
</div>
@endsection
