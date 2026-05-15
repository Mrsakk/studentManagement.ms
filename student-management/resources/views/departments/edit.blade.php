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
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #dc2626;
    }
    .invalid-feedback { color: #dc2626; font-size: 0.875rem; margin-top: 4px; }
    .btn-save { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none; padding: 12px 32px; border-radius: 10px; font-weight: 500; color: white; }
    .btn-save:hover { opacity: 0.9; }
    .btn-cancel { background: #f1f5f9; border: none; padding: 12px 24px; border-radius: 10px; color: #64748b; font-weight: 500; }
    .btn-cancel:hover { background: #e2e8f0; color: #1e293b; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">កែប្រែដេប៉ាតេម៉េន</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $department->name }}</p>
        </div>
        <a href="{{ route('departments.index') }}" class="btn" style="background: rgba(255,255,255,0.2); color: white;">
            <i class="fas fa-arrow-left me-2"></i>ត្រលប់
        </a>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('departments.update', $department->id) }}">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">ឈ្មោះ <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $department->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">កូដ <span class="required">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $department->code) }}" required>
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">បរិយាយ</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $department->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $department->is_active) ? 'checked' : '' }}>
                <label class="form-check-label">សកម្ម</label>
            </div>
        </div>
        <div class="d-flex justify-content-between">
            <a href="{{ route('departments.index') }}" class="btn-cancel">
                <i class="fas fa-times me-2"></i>បោះបង់
            </a>
            <button type="submit" class="btn-save">
                <i class="fas fa-save me-2"></i>ធ្វើបច្ចុប្បន្នភាព
            </button>
        </div>
    </form>
</div>
@endsection
