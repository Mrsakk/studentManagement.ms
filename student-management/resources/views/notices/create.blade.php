@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Post Notice</h1></div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('notices.store') }}" method="POST">@csrf
            <div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Content</label><textarea name="content" class="form-control" rows="5" required></textarea></div>
            <div class="row mb-3">
                <div class="col-md-6"><label class="form-label">Publish To</label><select name="publish_to" class="form-select"><option value="all">All</option><option value="teachers">Teachers</option><option value="students">Students</option><option value="parents">Parents</option></select></div>
                <div class="col-md-6"><label class="form-label">Publish Date</label><input type="date" name="publish_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
            </div>
            <button class="btn btn-primary">Post Notice</button>
        </form>
    </div>
</div>
@endsection