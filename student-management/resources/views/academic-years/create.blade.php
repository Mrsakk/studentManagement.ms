@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Add Academic Year</h1></div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('academic-years.store') }}" method="POST">@csrf
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" placeholder="e.g. 2024-2025" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Start Date</label><input type="date" name="start_date" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">End Date</label><input type="date" name="end_date" class="form-control" required></div>
            </div>
            <button class="btn btn-primary">Create</button>
        </form>
    </div>
</div>
@endsection