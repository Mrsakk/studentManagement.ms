<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .invoice-header { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .invoice-info { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; }
        .total { font-weight: bold; font-size: 1.2em; }
        .print-btn { margin-bottom: 20px; }
        @media print { .print-btn { display: none; } }
    </style>
</head>
<body>
    <div class="print-btn">
        <button onclick="window.print()" class="btn btn-primary">Print</button>
        <a href="{{ route('fees.invoices') }}" class="btn btn-secondary">Back</a>
    </div>
    
    <div class="invoice-header">
        <div>
            <h1>School Fee Invoice</h1>
            <p>Academic Year: {{ $invoice->academicYear->name ?? 'N/A' }}</p>
        </div>
        <div class="invoice-info">
            <p><strong>Invoice #:</strong> {{ $invoice->invoice_number }}</p>
            <p><strong>Date:</strong> {{ $invoice->created_at->format('M d, Y') }}</p>
            <p><strong>Due Date:</strong> {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') : 'N/A' }}</p>
            <p><strong>Status:</strong> <span class="badge bg-{{ $invoice->status == 'paid' ? 'success' : ($invoice->status == 'partial' ? 'warning' : 'danger') }}">{{ ucfirst($invoice->status) }}</span></p>
        </div>
    </div>
    
    <table>
        <tr>
            <th>Student Name</th>
            <td>{{ $invoice->student->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Student Email</th>
            <td>{{ $invoice->student->email ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Fee Category</th>
            <td>{{ $invoice->feeStructure->feeCategory->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $invoice->feeStructure->description ?? 'N/A' }}</td>
        </tr>
    </table>
    
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Fee</td>
                <td style="text-align: right;">${{ number_format($invoice->amount, 2) }}</td>
            </tr>
            <tr>
                <td>Paid Amount</td>
                <td style="text-align: right;">-${{ number_format($invoice->paid_amount, 2) }}</td>
            </tr>
            <tr class="total">
                <td>Balance Due</td>
                <td style="text-align: right;">${{ number_format($invoice->amount - $invoice->paid_amount, 2) }}</td>
            </tr>
        </tbody>
    </table>
    
    @if($invoice->payments->count() > 0)
    <h3>Payment History</h3>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Amount</th>
                <th>Received By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->payments as $payment)
            <tr>
                <td>{{ $payment->created_at->format('M d, Y') }}</td>
                <td>${{ number_format($payment->amount, 2) }}</td>
                <td>{{ $payment->receivedBy->name ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</body>
</html>
