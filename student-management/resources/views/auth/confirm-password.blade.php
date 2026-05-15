@extends('layouts.guest')

@section('content')
<div class="text-center mb-4">
    <i class="fas fa-shield-halved" style="font-size: 3rem; color: #667eea; margin-bottom: 16px; display: block;"></i>
    <h5 style="color: #374151; font-weight: 600;">បញ្ជាក់ពាក្យសំងាត់</h5>
    <p style="color: #6b7280; font-size: 0.875rem; margin-top: 8px;">
        នេះគឺជាផ្នែកសុវត្ថិច សូមបញ្ជាក់ពាក្យសំងាត់របស់អ្នកមុនបន្ត
    </p>
</div>

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf

    <div class="form-group">
        <label class="form-label">ពាក្យសំងាត់ <span class="required">*</span></label>
        <input type="password" name="password" class="form-control" 
               required autocomplete="current-password"
               placeholder="••••••••">
        @error('password')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn-login">
        <i class="fas fa-check me-2"></i>បញ្ជាក់
    </button>
</form>
@endsection
