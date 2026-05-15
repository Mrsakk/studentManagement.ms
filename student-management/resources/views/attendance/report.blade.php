@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div><h1>Attendance Report</h1></div>
    <a href="{{ route('attendance.index') }}" class="btn btn-primary">Mark Attendance</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="section_id" class="form-select">
                    <option value="">All Sections</option>
                    @foreach($sections as $s)<option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->clazz->name }} - {{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="date" name="from_date" class="form-control" value="{{ $fromDate }}"></div>
            <div class="col-md-2"><input type="date" name="to_date" class="form-control" value="{{ $toDate }}"></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-value">{{ $stats['total'] }}</div><div class="stat-label">Total</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-success">{{ $stats['present'] }}</div><div class="stat-label">Present</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-danger">{{ $stats['absent'] }}</div><div class="stat-label">Absent</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-warning">{{ $stats['late'] }}</div><div class="stat-label">Late</div></div></div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>Date</th><th>Student</th><th>Section</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($attendances as $att)
                <tr>
                    <td>{{ $att->date->format('M d, Y') }}</td>
                    <td>{{ $att->student->name }}</td>
                    <td>{{ $att->section->clazz->name }} - {{ $att->section->name }}</td>
                    <td><span class="badge bg-{{ $att->status == 'present' ? 'success' : ($att->status == 'absent' ? 'danger' : 'warning') }}">{{ ucfirst($att->status) }}</span></td>
                </tr>
                @empty<tr><td colspan="4" class="text-center">No records</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $attendances->links() }}</div>
@endsection