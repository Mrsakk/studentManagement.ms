@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div><h1>{{ isset($exam) ? 'Edit Exam' : 'Create Exam' }}</h1></div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ isset($exam) ? route('exams.update', $exam->id) : route('exams.store') }}">
            @csrf @if(isset($exam)) @method('PUT') @endif
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Exam Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $exam->name ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Academic Year *</label>
                    <select name="academic_year_id" class="form-select" required>
                        @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" {{ old('academic_year_id', $exam->academic_year_id ?? '') == $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Start Date *</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $exam->start_date ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">End Date *</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $exam->end_date ?? '') }}" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $exam->description ?? '') }}</textarea>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ isset($exam) ? 'Update' : 'Create' }}</button>
                <a href="{{ route('exams.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection