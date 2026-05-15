@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div><h1>📅 Edit Event</h1></div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('events.update', $event->id) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Event Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ $event->title }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Event Type *</label>
                    <select name="event_type" class="form-select" required>
                        <option value="academic" {{ $event->event_type == 'academic' ? 'selected' : '' }}>Academic</option>
                        <option value="social" {{ $event->event_type == 'social' ? 'selected' : '' }}>Social</option>
                        <option value="sports" {{ $event->event_type == 'sports' ? 'selected' : '' }}>Sports</option>
                        <option value="cultural" {{ $event->event_type == 'cultural' ? 'selected' : '' }}>Cultural</option>
                        <option value="other" {{ $event->event_type == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Start Date *</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $event->start_date->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">End Date *</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $event->end_date->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" value="{{ $event->location }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Organizer</label>
                    <input type="text" name="organizer" class="form-control" value="{{ $event->organizer }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $event->description }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Event</button>
                <a href="{{ route('events.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
