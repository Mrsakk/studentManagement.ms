@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .settings-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        padding: 24px;
        margin-bottom: 20px;
    }
    
    .settings-card h5 {
        color: #475569;
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f1f5f9;
    }
    
    .form-label {
        font-weight: 500;
        color: #374151;
        margin-bottom: 8px;
    }
    
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.875rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    
    .logo-preview {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        overflow: hidden;
        border: 3px solid #e2e8f0;
    }
    
    .logo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .logo-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: white;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 500;
        color: white;
    }
    
    .btn-save:hover {
        opacity: 0.9;
        color: white;
    }
    
    .btn-remove {
        background: #ef4444;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        color: white;
        font-size: 0.875rem;
    }
    
    .btn-remove:hover {
        background: #dc2626;
    }
    
    .info-box {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 20px;
    }
    
    .info-box i {
        color: #0284c7;
        margin-right: 8px;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">⚙️ ការកំណត់ប្រព័ន្ធ</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងការកំណត់សាកលវិទ្យាល័យ</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="settings-card">
            <h5><i class="fas fa-school me-2"></i>ព័ត៌មានសាកលវិទ្យាល័យ</h5>
            
            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label">ឈ្មោះសាកលវិទ្យាល័យ <span class="text-danger">*</span></label>
                    <input type="text" name="school_name" class="form-control" 
                           value="{{ old('school_name', $schoolName) }}" 
                           placeholder="ឧ. N P I A" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">រូបតំណាង (Logo)</label>
                    
                    <div class="text-center mb-3">
                        @if($schoolLogo && Storage::exists('public/' . $schoolLogo))
                            <div class="logo-preview" id="logoPreview">
                                <img src="{{ asset('storage/' . $schoolLogo) }}?v={{ time() }}" alt="Logo" id="previewImg">
                            </div>
                        @else
                            <div class="logo-preview" id="logoPreview">
                                <div class="logo-placeholder" id="placeholderDiv">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <img src="" alt="" id="previewImg" style="display: none;">
                            </div>
                        @endif
                    </div>
                    
                    @if($schoolLogo)
                        <input type="hidden" name="existing_logo" value="{{ $schoolLogo }}">
                    @endif
                    <input type="file" name="school_logo" class="form-control" 
                           accept="image/*" onchange="previewLogo(this)">
                    <small class="text-muted mt-2 d-block">
                        <i class="fas fa-info-circle me-1"></i>
                        ទំហំផ្ទុកអតិបរមា 2MB (jpg, png, gif, svg)
                    </small>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save me-2"></i>រក្សាទុក
                    </button>
                    
                    @if($schoolLogo)
                        <a href="{{ route('settings.remove-logo') }}" class="btn-remove" 
                           onclick="return confirm('តើអ្នកពិតជាចង់លុបរូបតំណាង?')">
                            <i class="fas fa-trash me-2"></i>លុបរូបតំណាង
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="settings-card">
            <h5><i class="fas fa-eye me-2"></i>ការមើលជាមុន</h5>
            
            <div class="text-center p-4" style="background: #1e293b; border-radius: 12px;">
                <div style="padding: 20px;">
                    @if($schoolLogo && Storage::exists('public/' . $schoolLogo))
                        <div style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; margin: 0 auto 12px; background: white;">
                            <img src="{{ asset('storage/' . $schoolLogo) }}?v={{ time() }}" 
                                 alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    @else
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-size: 2rem; color: white;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                    @endif
                    <div style="color: white; font-weight: 700; font-size: 1.25rem;">{{ $schoolName }}</div>
                    <div style="color: #94a3b8; font-size: 0.75rem;">ប្រព័ន្ធគ្រប់គ្រង</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewImg').style.display = 'block';
            var placeholder = document.getElementById('placeholderDiv');
            if (placeholder) {
                placeholder.style.display = 'none';
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
