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
    
    .btn-add { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    
    .notice-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        overflow: hidden;
    }
    
    .notice-header {
        background: #f8fafc;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .notice-title { font-weight: 600; color: #1e293b; margin: 0; }
    .notice-badge { background: #e0e7ff; color: #4f46e5; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; }
    .notice-body { padding: 20px; }
    .notice-content { color: #475569; line-height: 1.6; }
    .notice-date { color: #94a3b8; font-size: 0.875rem; margin-top: 12px; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">សេចក្តីជូនដំណឹង</h2>
            <p style="opacity: 0.9; margin: 0;">បង្កើត និងគ្រប់គ្រង</p>
        </div>
        @can('admin')
        <a href="{{ route('notices.create') }}" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>បោះពុម្ព
        </a>
        @endcan
    </div>
</div>

<div class="row">
    @forelse($notices as $notice)
    <div class="col-md-6">
        <div class="notice-card">
            <div class="notice-header">
                <h5 class="notice-title">{{ $notice->title }}</h5>
                <span class="notice-badge">{{ $notice->publish_to }}</span>
            </div>
            <div class="notice-body">
                <p class="notice-content">{{ Str::limit($notice->content, 150) }}</p>
                <div class="notice-date">
                    <i class="fas fa-calendar me-2"></i>{{ $notice->created_at->format('d M Y') }}
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center py-4">គ្មាន</div>
    </div>
    @endforelse
</div>

@if($notices->hasPages())
<div class="mt-3">{{ $notices->links() }}</div>
@endif
@endsection
