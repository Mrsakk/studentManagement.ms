@extends('layouts.guest')

@section('content')
<div class="text-center mb-4">
    <i class="fas fa-envelope-circle-check" style="font-size: 3rem; color: #667eea; margin-bottom: 16px; display: block;"></i>
    <h5 style="color: #374151; font-weight: 600;">បញ្ជាក់អ៊ីមែល</h5>
    <p style="color: #6b7280; font-size: 0.875rem; margin-top: 8px;">
        អ្នកត្រូបានចុះឈ្មោះដោយជោគជ័យ! ម�ននេះ សូមបញ្ជាក់អ៊ីមែលរបស់អ្នក
    </p>
</div>

@if(session('status') == 'verification-link-sent')
<div class="alert alert-success">
    <i class="fas fa-check-circle me-2"></i>បានផ្ញើតំណភ្ជាប់បញ្ជាក់ទៅអ៊ីមែលរបស់អ្នកហើយ
</div>
@endif

<div class="d-grid gap-2">
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn-login">
            <i class="fas fa-paper-plane me-2"></i>ផ្ញើតំណភ្ជាប់ឡើងវិញ
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-link" style="color: #6b7280; text-decoration: none; width: 100%; padding: 12px;">
            <i class="fas fa-sign-out-alt me-2"></i>ចាកចេញ
        </button>
    </form>
</div>
@endsection
