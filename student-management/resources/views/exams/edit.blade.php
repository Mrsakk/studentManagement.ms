@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Edit Exam</h1></div>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('exams.update', $exam->id) }}">@csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ $exam->name }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Academic Year</label><select name="academic_year_id" class="form-select">@foreach($academicYears as $y)<option value="{{ $y->id }}" {{ $exam->academic_year_id == $y->id ? 'selected' : '' }}>{{ $y->name }}</option>@endforeach</select></div>
                <div class="col-md-6 mb-3"><label class="form-label">Start Date</label><input type="date" name="start_date" class="form-control" value="{{ $exam->start_date }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">End Date</label><input type="date" name="end_date" class="form-control" value="{{ $exam->end_date }}"></div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection