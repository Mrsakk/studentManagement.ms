@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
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
    
    .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
    .badge-active { background: #d1fae5; color: #065f46; }
    .badge-inactive { background: #f3f4f6; color: #6b7280; }
    
    .btn-add { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    .btn-active { background: #10b981; border: none; padding: 6px 12px; border-radius: 6px; color: white; font-size: 0.875rem; }
    .btn-active:hover { background: #059669; }
    .btn-danger { background: #ef4444; border: none; padding: 6px 12px; border-radius: 6px; color: white; }
    .btn-danger:hover { background: #dc2626; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">ឆ្នាំសិក្សា</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងឆ្នាំសិក្សា</p>
        </div>
        <a href="{{ route('academic-years.create') }}" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>បន្ថែម
        </a>
    </div>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>ឈ្មោះ</th>
                    <th>ថ្ងៃចាប់ផ្តើម</th>
                    <th>ថ្ងៃបញ្ចប់</th>
                    <th>ស្ថានភាព</th>
                    <th>សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($academicYears as $year)
                <tr>
                    <td><strong>{{ $year->name }}</strong></td>
                    <td>{{ $year->start_date->format('d M Y') }}</td>
                    <td>{{ $year->end_date->format('d M Y') }}</td>
                    <td>
                        @if($year->is_active)
                            <span class="badge-status badge-active">
                                <span class="w-2 h-2 rounded-circle bg-success d-inline-block me-1"></span>
                                សកម្ម
                            </span>
                        @else
                            <span class="badge-status badge-inactive">មិនសកម្ម</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            @if(!$year->is_active)
                            <a href="{{ route('academic-years.setActive', $year->id) }}" class="btn-active">
                                <i class="fas fa-check me-1"></i>កំណត់
                            </a>
                            @endif
                            <form action="{{ route('academic-years.destroy', $year->id) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុប?')">
                                @csrf @method('DELETE')
                                <button class="btn-danger">លុប</button>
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
@endsection
