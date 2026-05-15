@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Exam: {{ $exam->name }}</h1></div>

<div class="row g-4 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body"><h5>Start Date</h5><p>{{ $exam->start_date->format('M d, Y') }}</p></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><h5>End Date</h5><p>{{ $exam->end_date->format('M d, Y') }}</p></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><h5>Academic Year</h5><p>{{ $exam->academicYear->name }}</p></div></div></div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Exam Schedule</span>
        <a href="{{ route('exams.index') }}" class="btn btn-sm btn-secondary">Back</a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>Subject</th><th>Date</th><th>Time</th><th>Room</th></tr></thead>
            <tbody>
                @forelse($exam->schedules as $schedule)
                <tr><td>{{ $schedule->subject->name }}</td><td>{{ $schedule->date->format('M d, Y') }}</td><td>{{ $schedule->start_time }} - {{ $schedule->end_time }}</td><td>{{ $schedule->room ?? '-' }}</td></tr>
                @empty<tr><td colspan="4" class="text-center">No schedules</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection