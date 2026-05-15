@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div><h1>📚 Edit Book</h1></div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('library.update', $book->id) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">ISBN *</label>
                    <input type="text" name="isbn" class="form-control" value="{{ $book->isbn }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Author *</label>
                    <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Publisher</label>
                    <input type="text" name="publisher" class="form-control" value="{{ $book->publisher }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" value="{{ $book->category }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Quantity *</label>
                    <input type="number" name="quantity" class="form-control" value="{{ $book->quantity }}" min="1" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Shelf Location</label>
                    <input type="text" name="shelf_location" class="form-control" value="{{ $book->shelf_location }}">
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Book</button>
                <a href="{{ route('library.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
