@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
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
    
    .btn-add { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    
    .action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; }
    .action-btn:hover { transform: scale(1.1); }
    .action-btn-view { background: #e0e7ff; color: #4f46e5; }
    .action-btn-edit { background: #fef3c7; color: #d97706; }
    .action-btn-delete { background: #fee2e2; color: #dc2626; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">ប្រឡង</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងប្រឡង</p>
        </div>
        <a href="{{ route('exams.create') }}" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>បង្កើត
        </a>
    </div>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>ឈ្មោះ</th>
                    <th>ឆ្នាំ</th>
                    <th>ថ្ងៃចាប់</h2l>
                    <th>ថ្ងៃបញ្ចប់</th>
                    <th style="width: 150px;">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exams as $exam)
                <tr>
                    <td><strong>{{ $exam->name }}</strong></td>
                    <td>{{ $exam->academicYear->name }}</td>
                    <td>{{ $exam->start_date->format('d M Y') }}</td>
                    <td>{{ $exam->end_date->format('d M Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('exams.show', $exam->id) }}" class="action-btn action-btn-view" title="មើល">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('exams.schedule', $exam->id) }}" class="action-btn action-btn-edit" title="កាលបរិច្ឆេទ">
                                <i class="fas fa-calendar"></i>
                            </a>
                            <a href="{{ route('exams.marks', $exam->id) }}" class="action-btn action-btn-edit" title="ពិន្ទុ">
                                <i class="fas fa-star"></i>
                            </a>
                            <form action="{{ route('exams.destroy', $exam->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="action-btn action-btn-delete" title="លុប" onclick="return confirm('តើអ្នកពិតជាចង់លុប?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4">គ្មាន</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($exams->hasPages())
<div class="mt-3">{{ $exams->links() }}</div>
@endif
@endsection
