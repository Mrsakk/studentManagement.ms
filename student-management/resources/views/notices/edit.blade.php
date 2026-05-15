@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Edit Notice</h1></div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('notices.update', $notice->id) }}" method="POST">@csrf @method('PUT')
            <div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="{{ $notice->title }}" required></div>
            <div class="mb-3"><label class="form-label">Content</label><textarea name="content" class="form-control" rows="5" required>{{ $notice->content }}</textarea></div>
            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection