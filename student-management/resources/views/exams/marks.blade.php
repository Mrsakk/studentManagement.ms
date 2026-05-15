@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div><h1>Enter Marks - {{ $exam->name }}</h1></div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4"><select name="section_id" class="form-select" onchange="this.form.submit()"><option value="">Select Section</option>@foreach($sections as $s)<option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->clazz->name }} - {{ $s->name }}</option>@endforeach</select></div>
        </form>
    </div>
</div>

@if($sectionId && $subjects->count() > 0)
<div class="card">
    <div class="card-body">
        <form action="{{ route('exams.marks.store', $exam->id) }}" method="POST">@csrf
            <input type="hidden" name="section_id" value="{{ $sectionId }}">
            <div class="mb-3">
                <label class="form-label">Subject</label>
                <select name="subject_id" class="form-select" onchange="this.form.submit()" style="width:auto;">
                    @foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                </select>
            </div>
        </form>
    </div>
</div>
@endif
@endsection