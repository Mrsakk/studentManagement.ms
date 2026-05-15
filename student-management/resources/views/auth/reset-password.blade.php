@extends('layouts.guest')

@section('content')
<div class="text-center mb-4">
    <i class="fas fa-lock" style="font-size: 3rem; color: #667eea; margin-bottom: 16px; display: block;"></i>
    <h5 style="color: #374151; font-weight: 600;">កំណត់ពាក្យសំងាត់ឡើងវិញ</h5>
</div>

<form method="POST" action="{{ route('password.store') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="form-group">
        <label class="form-label">អ៊ីមែល <span class="required">*</span></label>
        <input type="email" name="email" class="form-control" 
               value="{{ old('email', $request->email) }}" required autofocus
               placeholder="email@example.com">
        @error('email')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label">ពាក្យសំងាត់ <span class="required">*</span></label>
        <input type="password" name="password" class="form-control" 
               required autocomplete="new-password"
               placeholder="••••••••">
        @error('password')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label">បញ្ជាក់ពាក្យសំងាត់ <span class="required">*</span></label>
        <input type="password" name="password_confirmation" class="form-control" 
               required autocomplete="new-password"
               placeholder="••••••••">
        @error('password_confirmation')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn-login">
        <i class="fas fa-save me-2"></i>កំណត់ឡើងវិញ
    </button>

    <div class="back-link">
        <a href="{{ route('login') }}">
            <i class="fas fa-arrow-left me-1"></i>ត្រលប់ទៅចូល
        </a>
    </div>
</form>
@endsection
