@extends('layouts.app')

@section('content')
<div class="page-header"><h1>My Attendance</h1></div>

<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-value">{{ $total }}</div><div class="stat-label">Total Days</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-success">{{ $present }}</div><div class="stat-label">Present</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-danger">{{ $absent }}</div><div class="stat-label">Absent</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-warning">{{ $percentage }}%</div><div class="stat-label">Percentage</div></div></div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>Date</th><th>Status</th><th>Remarks</th></tr></thead>
            <tbody>
                @forelse($attendances as $att)
                <tr>
                    <td>{{ $att->date->format('M d, Y') }}</td>
                    <td><span class="badge bg-{{ $att->status == 'present' ? 'success' : ($att->status == 'absent' ? 'danger' : 'warning') }}">{{ ucfirst($att->status) }}</span></td>
                    <td>{{ $att->remarks ?? '-' }}</td>
                </tr>
                @empty<tr><td colspan="3" class="text-center">No records</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $attendances->links() }}</div>
@endsection