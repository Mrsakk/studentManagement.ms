@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Fee Structures</h1></div>
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('fees.structures.store') }}" method="POST" class="row g-3">@csrf
            <div class="col-md-3"><select name="fee_category_id" class="form-select">@foreach(App\Models\FeeCategory::all() as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-2"><select name="class_id" class="form-select">@foreach(App\Models\Clazz::all() as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-2"><input type="number" name="amount" class="form-control" placeholder="Amount" required></div>
            <div class="col-md-2"><select name="type" class="form-select"><option value="one-time">One-time</option><option value="monthly">Monthly</option></select></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0"><thead><tr><th>Category</th><th>Class</th><th>Amount</th><th>Type</th></tr></thead>
            <tbody>@forelse($structures as $s)<tr><td>{{ $s->feeCategory->name }}</td><td>{{ $s->clazz->name }}</td><td>${{ $s->amount }}</td><td>{{ $s->type }}</td></tr>@empty<tr><td colspan="4" class="text-center">No structures</td></tr>@endforelse</tbody>
        </table>
    </div>
</div>
@endsection