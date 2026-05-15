@extends('layouts.guest')

@section('content')
@if(session('status'))
<div class="alert alert-success">
    <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
</div>
@endif

<div class="text-center mb-4">
    <i class="fas fa-key" style="font-size: 3rem; color: #667eea; margin-bottom: 16px; display: block;"></i>
    <h5 style="color: #374151; font-weight: 600;">ភ្លេចពាក្យសំងាត់?</h5>
    <p style="color: #6b7280; font-size: 0.875rem; margin-top: 8px;">
        បញ្ចូលអ៊ីមែលរបស់អ្នក យើងនឹងផ្ញើតំណភ្ជាប់កំណត់ពាក្យសំងាត់ឡើងវិញ
    </p>
</div>

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="form-group">
        <label class="form-label">អ៊ីមែល <span class="required">*</span></label>
        <input type="email" name="email" class="form-control" 
               value="{{ old('email') }}" required autofocus
               placeholder="email@example.com">
        @error('email')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn-login">
        <i class="fas fa-paper-plane me-2"></i>ផ្ញើតំណភ្ជាប់
    </button>

    <div class="back-link">
        <a href="{{ route('login') }}">
            <i class="fas fa-arrow-left me-1"></i>ត្រលប់ទៅចូល
        </a>
    </div>
</form>
@endsection
