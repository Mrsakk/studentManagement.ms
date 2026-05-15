@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #eab308 0%, #ca8a04 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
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
    
    .btn-add { background: linear-gradient(135deg, #eab308 0%, #ca8a04 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    
    .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
    .badge-active { background: #d1fae5; color: #065f46; }
    .badge-inactive { background: #f3f4f6; color: #6b7280; }
    
    .action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; }
    .action-btn:hover { transform: scale(1.1); }
    .action-btn-edit { background: #fef3c7; color: #d97706; }
    .action-btn-delete { background: #fee2e2; color: #dc2626; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">📅 </h2>
            <p style="opacity: 0.9; margin: 0;">​&#8204;</p>
        </div>
        <a href="{{ route('events.create') }}" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>​​&#8204;
        </a>
    </div>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>​&#8204;</th>
                    <th>​&#8204;</th>
                    <th>​&#8204;</th>
                    <th>​&#8204;</th>
                    <th>​&#8204;</th>
                    <th>​&#8204;</th>
                    <th style="width: 100px;">​&#8204;</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                <tr>
                    <td><strong>{{ $event->title }}</strong></td>
                    <td><span class="badge bg-info">{{ ucfirst($event->event_type) }}</span></td>
                    <td>{{ $event->start_date->format('d M Y') }}</td>
                    <td>{{ $event->end_date->format('d M Y') }}</td>
                    <td>{{ $event->location ?? 'N/A' }}</td>
                    <td>
                        @if($event->is_active)
                            <span class="badge-status badge-active">​&#8204;</span>
                        @else
                            <span class="badge-status badge-inactive">​&#8204;</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('events.edit', $event->id) }}" class="action-btn action-btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('events.destroy', $event->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="action-btn action-btn-delete" onclick="return confirm('?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4">​&#8204;</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($events->hasPages())
<div class="mt-3">{{ $events->links() }}</div>
@endif
@endsection
