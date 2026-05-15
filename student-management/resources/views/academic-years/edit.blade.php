@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Edit Academic Year</h1></div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('academic-years.update', $academicYear->id) }}" method="POST">@csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ $academicYear->name }}" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Start Date</label><input type="date" name="start_date" class="form-control" value="{{ $academicYear->start_date }}" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">End Date</label><input type="date" name="end_date" class="form-control" value="{{ $academicYear->end_date }}" required></div>
            </div>
            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection