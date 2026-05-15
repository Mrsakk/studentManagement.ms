@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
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
    
    .btn-add { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    
    .action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; }
    .action-btn:hover { transform: scale(1.1); }
    .action-btn-edit { background: #fef3c7; color: #d97706; }
    .action-btn-delete { background: #fee2e2; color: #dc2626; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">📚 បណ្ណាល័យ</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រង</p>
        </div>
        <a href="{{ route('library.create') }}" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>បន្ថែម
        </a>
    </div>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>ចំណង</th>
                    <th>អ្នក</th>
                    <th>ប្រ</th>
                    <th>ទំ</th>
                    <th>សរ</th>
                    <th style="width: 100px;">-</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td><code>{{ $book->isbn }}</code></td>
                    <td><strong>{{ $book->title }}</strong></td>
                    <td>{{ $book->author }}</td>
                    <td><span class="badge bg-secondary">{{ $book->category ?? 'N/A' }}</span></td>
                    <td><span class="text-success fw-bold">{{ $book->available }}</span></td>
                    <td>{{ $book->quantity }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('library.edit', $book->id) }}" class="action-btn action-btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('library.destroy', $book->id) }}" method="POST">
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

@if($books->hasPages())
<div class="mt-3">{{ $books->links() }}</div>
@endif
@endsection
