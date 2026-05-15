@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .workflow-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    
    .workflow-steps {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .workflow-step {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        background: #f8fafc;
        border-radius: 10px;
        font-size: 0.875rem;
        color: #475569;
    }
    
    .workflow-step .number {
        width: 24px;
        height: 24px;
        background: #6366f1;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .workflow-step.active {
        background: #e0e7ff;
        color: #4f46e5;
    }
    
    .workflow-arrow {
        color: #cbd5e1;
        font-size: 1.25rem;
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
    
    .btn-add { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    
    .badge-code { background: #e0e7ff; color: #4f46e5; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
    .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
    .badge-active { background: #d1fae5; color: #065f46; }
    .badge-inactive { background: #f3f4f6; color: #6b7280; }
    
    .action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; }
    .action-btn:hover { transform: scale(1.1); }
    .action-btn-view { background: #e0e7ff; color: #4f46e5; }
    .action-btn-edit { background: #fef3c7; color: #d97706; }
    .action-btn-delete { background: #fee2e2; color: #dc2626; }
    
    .quick-stats {
        display: flex;
        gap: 20px;
        margin-top: 16px;
    }
    
    .quick-stat {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: rgba(255,255,255,0.2);
        border-radius: 8px;
    }
    
    .quick-stat .icon { font-size: 1rem; }
    .quick-stat .count { font-weight: 700; }
    .quick-stat .label { font-size: 0.875rem; opacity: 0.9; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">🏛️ ដេប៉ាតឺម៉ង់</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រង</p>
            <div class="quick-stats">
                <div class="quick-stat">
                    <span class="icon">🏛️</span>
                    <span class="count">{{ $departments->total() }}</span>
                    <span class="label">ដេប៉ាតឺម៉ង់</span>
                </div>
            </div>
        </div>
        <a href="{{ route('departments.create') }}" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>បន្ថែម
        </a>
    </div>
</div>

<div class="workflow-card">
    <div style="font-weight: 600; color: #1e293b; margin-bottom: 12px;">
        <i class="fas fa-sitemap me-2"></i>ដំណើរការគ្រប់គ្រងដេប៉ាតឺម៉ង់
    </div>
    <div class="workflow-steps">
        <div class="workflow-step active">
            <span class="number">1</span>
            <span>បង្កើតដេប៉ាតឺម៉ង់</span>
        </div>
        <span class="workflow-arrow">→</span>
        <div class="workflow-step">
            <span class="number">2</span>
            <span>បន្ថែមមុខវិជ្ជា</span>
        </div>
        <span class="workflow-arrow">→</span>
        <div class="workflow-step">
            <span class="number">3</span>
            <span>ចាត់គ្រូ</span>
        </div>
        <span class="workflow-arrow">→</span>
        <div class="workflow-step">
            <span class="number">4</span>
            <span>ចុះឈ្មោះសិស្ស</span>
        </div>
        <span class="workflow-arrow">→</span>
        <div class="workflow-step">
            <span class="number">5</span>
            <span>គ្រប់គ្រង</span>
        </div>
    </div>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>កូដ</th>
                    <th>ឈ្មោះ</th>
                    <th>ប្រធាន</th>
                    <th>ស្ថានភាព</th>
                    <th style="width: 100px;">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $department)
                <tr>
                    <td><span class="badge-code">{{ $department->code }}</span></td>
                    <td><strong>{{ $department->name }}</strong></td>
                    <td>{{ $department->head->name ?? 'N/A' }}</td>
                    <td>
                        @if($department->is_active)
                            <span class="badge-status badge-active">សកម្ម</span>
                        @else
                            <span class="badge-status badge-inactive">មិនសកម្ម</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('departments.show', $department->id) }}" class="action-btn action-btn-view" title="មើល">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('departments.edit', $department->id) }}" class="action-btn action-btn-edit" title="កែ">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('departments.destroy', $department->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="action-btn action-btn-delete" title="លុប" onclick="return confirm('តើអ្នកពិតជាចង់លុប {{ $department->name }} មែនទេ?')">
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

@if($departments->hasPages())
<div class="mt-3">{{ $departments->links() }}</div>
@endif
@endsection
