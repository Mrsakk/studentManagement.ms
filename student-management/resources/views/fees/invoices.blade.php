@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .stats-row { margin-bottom: 24px; }
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    .stat-card h3 { font-size: 2rem; font-weight: 700; margin: 0; }
    .stat-card p { color: #64748b; margin: 0; font-size: 0.875rem; }
    .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    
    .data-table {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    
    .data-table thead { background: #f8fafc; }
    .data-table thead th { border: none; padding: 16px; font-weight: 600; color: #475569; font-size: 0.75rem; text-transform: uppercase; }
    .data-table tbody td { padding: 16px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
    .data-table tbody tr:hover { background: #f8fafc; }
    
    .btn-add { background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    
    .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
    .badge-paid { background: #d1fae5; color: #065f46; }
    .badge-partial { background: #fef3c7; color: #d97706; }
    .badge-unpaid { background: #fee2e2; color: #991b1b; }
    .badge-waived { background: #e0e7ff; color: #4338ca; }
    
    .btn-pay { background: #10b981; border: none; padding: 6px 12px; border-radius: 6px; color: white; font-size: 0.875rem; }
    .btn-pay:hover { background: #059669; }
    .btn-print { background: #3b82f6; border: none; padding: 6px 12px; border-radius: 6px; color: white; }
    .btn-print:hover { background: #2563eb; }
    .btn-view { background: #8b5cf6; border: none; padding: 6px 12px; border-radius: 6px; color: white; }
    
    .pay-input { width: 80px !important; padding: 6px 10px !important; border-radius: 6px !important; }
    
    .due-amount { color: #dc2626; font-weight: 600; }
    .paid-amount { color: #059669; font-weight: 600; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">វិក្កយបត្រ</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងការបង់ប្រាក់</p>
        </div>
        <a href="{{ route('fees.invoices.create') }}" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>បង្កើតវិក្កយបត្រ
        </a>
    </div>
</div>

<div class="stats-row row g-3">
    @php
        $totalPending = $invoices->whereIn('status', ['pending', 'partial'])->sum('due_amount');
        $totalPaid = $invoices->where('status', 'paid')->sum('paid_amount');
        $totalUnpaid = $invoices->where('status', 'pending')->count();
        $totalPartial = $invoices->where('status', 'partial')->count();
    @endphp
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3 class="text-warning">${{ number_format($totalPending, 2) }}</h3>
                    <p>ប្រាក់នៅខ្វះ</p>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3 class="text-success">${{ number_format($totalPaid, 2) }}</h3>
                    <p>បានបង់រួច</p>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3 class="text-danger">{{ $totalUnpaid }}</h3>
                    <p>មិនទាន់បង់</p>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3 class="text-warning">{{ $totalPartial }}</h3>
                    <p>បង់ខ្លះ</p>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-hourglass-half"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>លេខ</th>
                    <th>សិស្ស</th>
                    <th>ប្រភេទ</th>
                    <th>ថ្ងៃផុតកំណត់</th>
                    <th>សរុប</th>
                    <th>បានបង់</th>
                    <th>នៅខ្វះ</th>
                    <th>ស្ថានភាព</th>
                    <th style="width: 200px;">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                <tr>
                    <td><code>{{ $inv->invoice_number }}</code></td>
                    <td>
                        <strong>{{ $inv->student->name }}</strong>
                        <div style="font-size: 0.75rem; color: #64748b;">{{ $inv->student->email }}</div>
                    </td>
                    <td>{{ $inv->feeStructure->feeCategory->name }}</td>
                    <td>{{ $inv->due_date ? $inv->due_date->format('d/m/Y') : 'N/A' }}</td>
                    <td class="paid-amount">${{ number_format($inv->amount, 2) }}</td>
                    <td class="paid-amount">${{ number_format($inv->paid_amount, 2) }}</td>
                    <td class="{{ $inv->due_amount > 0 ? 'due-amount' : '' }}">
                        ${{ number_format($inv->due_amount, 2) }}
                    </td>
                    <td>
                        @if($inv->status == 'paid')
                            <span class="badge-status badge-paid">បានបង់</span>
                        @elseif($inv->status == 'partial')
                            <span class="badge-status badge-partial">បង់ខ្លះ</span>
                        @elseif($inv->status == 'waived')
                            <span class="badge-status badge-waived">បានលុប</span>
                        @else
                            <span class="badge-status badge-unpaid">មិនទាន់</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2 align-items-center">
                            @if($inv->status != 'paid' && $inv->status != 'waived')
                            <form action="{{ route('fees.invoices.pay', $inv->id) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                <input type="number" name="amount" class="form-control pay-input" placeholder="$" step="0.01" required>
                                <button type="submit" class="btn-pay">បង់</button>
                            </form>
                            @endif
                            <a href="{{ route('fees.invoices.print', $inv->id) }}" class="btn-print" target="_blank">
                                <i class="fas fa-print"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-4">គ្មានវិក្កយបត្រ</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($invoices->hasPages())
<div class="mt-3">{{ $invoices->links() }}</div>
@endif
@endsection
