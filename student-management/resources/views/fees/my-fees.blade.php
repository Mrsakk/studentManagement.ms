@extends('layouts.app')

@section('content')
<div class="page-header"><h1>My Fees</h1></div>
<div class="row g-4 mb-4">
    <div class="col-md-4"><div class="stat-card"><div class="stat-value">${{ number_format($totalPending, 2) }}</div><div class="stat-label">Pending</div></div></div>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0"><thead><tr><th>Invoice #</th><th>Fee Type</th><th>Amount</th><th>Paid</th><th>Due Date</th><th>Status</th></tr></thead>
            <tbody>@forelse($invoices as $inv)<tr><td>{{ $inv->invoice_number }}</td><td>{{ $inv->feeStructure->feeCategory->name }}</td><td>${{ $inv->amount }}</td><td>${{ $inv->paid_amount }}</td><td>{{ $inv->due_date->format('M d') }}</td><td><span class="badge bg-{{ $inv->status == 'paid' ? 'success' : 'warning' }}">{{ $inv->status }}</span></td></tr>@empty<tr><td colspan="6" class="text-center">No invoices</td></tr>@endforelse</tbody>
        </table>
    </div>
</div>
@endsection