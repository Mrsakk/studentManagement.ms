@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Report Card</h1></div>
<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4"><select name="exam_id" class="form-select">@foreach($exams as $e)<option value="{{ $e->id }}" {{ $examId == $e->id ? 'selected' : '' }}>{{ $e->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><select name="student_id" class="form-select"><option value="">Select Student</option></select></div>
            <div class="col-md-2"><button class="btn btn-primary">Generate</button></div>
        </form>
        @if(isset($marks))
        <div class="card"><div class="card-body text-center"><h3>{{ $student->name }}</h3><p>Total: {{ $totalMarks }} | Percentage: {{ $percentage }}%</p></div></div>
        <table class="table mt-3"><thead><tr><th>Subject</th><th>Marks Obtained</th><th>Full Marks</th></tr></thead>
            <tbody>@foreach($marks as $m)<tr><td>{{ $m->subject->name }}</td><td>{{ $m->marks_obtained }}</td><td>{{ $m->subject->full_mark }}</td></tr>@endforeach</tbody>
        </table>
        @endif
    </div>
</div>
@endsection