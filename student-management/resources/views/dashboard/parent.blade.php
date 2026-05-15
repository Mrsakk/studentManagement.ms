@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Parent Dashboard</h1>
            <p class="text-muted mb-0">Welcome, {{ auth()->user()->name }}!</p>
        </div>
    </div>
</div>

@if(count($childData) > 0)
<div class="row g-4 mb-4">
    @foreach($childData as $data)
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="user-avatar" style="width: 48px; height: 48px;">
                        {{ substr($data['child']->name, 0, 1) }}
                    </div>
                    <div>
                        <h5 class="mb-0">{{ $data['child']->name }}</h5>
                        @if($data['enrollment'])
                        <small class="text-muted">{{ $data['enrollment']->section->clazz->name }} - {{ $data['enrollment']->section->name }}</small>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-4 text-center">
                        <div class="h4 mb-1 text-primary">{{ $data['attendance'] }}%</div>
                        <small class="text-muted">Attendance</small>
                    </div>
                    <div class="col-4 text-center">
                        <div class="h4 mb-1 text-success">{{ $data['avg_marks'] }}</div>
                        <small class="text-muted">Avg. Marks</small>
                    </div>
                    <div class="col-4 text-center">
                        <div class="h4 mb-1 text-warning">${{ number_format($data['pending_fees'], 0) }}</div>
                        <small class="text-muted">Pending Fees</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bullhorn me-2"></i>Notices
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Content</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($notices as $notice)
                            <tr>
                                <td>{{ $notice->title }}</td>
                                <td>{{ Str::limit($notice->content, 50) }}</td>
                                <td>{{ $notice->created_at->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-3 text-muted">No notices</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>No children linked to your account. Please contact the school administration.
</div>
@endif
@endsection