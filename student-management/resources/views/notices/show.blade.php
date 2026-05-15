@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div><h1>Notice: {{ $notice->title }}</h1></div>
    <a href="{{ route('notices.index') }}" class="btn btn-secondary">Back</a>
</div>
<div class="card">
    <div class="card-body">
        <p class="text-muted">Posted for: <span class="badge bg-info">{{ $notice->publish_to }}</span> | Date: {{ $notice->publish_date->format('M d, Y') }}</p>
        <hr>
        <p>{{ $notice->content }}</p>
    </div>
</div>
@endsection