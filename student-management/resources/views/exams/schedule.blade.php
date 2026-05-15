@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Exam Schedule - {{ $exam->name }}</h1></div>
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('exams.schedule.store', $exam->id) }}" method="POST" class="row g-3">@csrf
            <div class="col-md-3"><select name="subject_id" class="form-select">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><input type="date" name="date" class="form-control" required></div>
            <div class="col-md-2"><input type="time" name="start_time" class="form-control" required></div>
            <div class="col-md-2"><input type="time" name="end_time" class="form-control" required></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Add</button></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0"><thead><tr><th>Subject</th><th>Date</th><th>Time</th><th>Room</th></tr></thead>
            <tbody>@forelse($schedules as $s)<tr><td>{{ $s->subject->name }}</td><td>{{ $s->date->format('M d') }}</td><td>{{ $s->start_time }} - {{ $s->end_time }}</td><td>{{ $s->room ?? '-' }}</td></tr>@empty<tr><td colspan="4" class="text-center">No schedules</td></tr>@endforelse</tbody>
        </table>
    </div>
</div>
@endsection