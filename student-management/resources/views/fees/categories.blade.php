@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div><h1>Fee Categories</h1></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#catModal">Add Category</button>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0"><thead><tr><th>Name</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>@forelse($categories as $cat)<tr><td>{{ $cat->name }}</td><td>{{ $cat->description ?? '-' }}</td><td>
                <form action="{{ route('fees.categories.destroy', $cat->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button></form>
            </td></tr>@empty<tr><td colspan="3" class="text-center">No categories</td></tr>@endforelse</tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="catModal" tabindex="-1"><div class="modal-dialog"><form action="{{ route('fees.categories.store') }}" method="POST" class="modal-content">@csrf
    <div class="modal-header"><h5 class="modal-title">Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div>
</form></div></div>
@endsection