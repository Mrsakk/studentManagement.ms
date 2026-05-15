@extends('layouts.app')

@section('content')
<div class="page-header"><h1>My Marks</h1></div>
<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0"><thead><tr><th>Subject</th><th>Exam</th><th>Marks</th><th>Grade</th></tr></thead>
            <tbody>@forelse($marks as $m)<tr><td>{{ $m->subject->name }}</td><td>{{ $m->exam->name }}</td><td>{{ $m->marks_obtained }}/{{ $m->subject->full_mark }}</td><td><span class="badge bg-{{ $m->marks_obtained >= $m->subject->pass_mark ? 'success' : 'danger' }}">{{ $m->marks_obtained >= $m->subject->pass_mark ? 'Pass' : 'Fail' }}</span></td></tr>@empty<tr><td colspan="4" class="text-center">No marks</td></tr>@endforelse</tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $marks->links() }}</div>
@endsection