@extends('layouts.guest')

@section('content')
@if(session('status'))
<div class="alert alert-success">
    <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
</div>
@endif

<form method="POST" action="{{ route('login') }}">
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

    <div class="form-group">
        <label class="form-label">ពាក្យសំងាត់ <span class="required">*</span></label>
        <input type="password" name="password" class="form-control" 
               required autocomplete="current-password"
               placeholder="••••••••">
        @error('password')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-check">
        <input type="checkbox" name="remember" id="remember_me" class="form-check-input">
        <label for="remember_me" class="form-check-label">ចង់ចាំ</label>
    </div>

    <button type="submit" class="btn-login">
        <i class="fas fa-sign-in-alt me-2"></i>ចូល
    </button>

    @if(Route::has('password.request'))
    <div class="forgot-link">
        <a href="{{ route('password.request') }}">
            <i class="fas fa-key me-1"></i>ភ្លេចពាក្យសំងាត់?
        </a>
    </div>
    @endif
</form>
@endsection
