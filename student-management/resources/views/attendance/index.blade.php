@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    
    .form-select { border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 16px; }
    .form-select:focus { border-color: #22c55e; box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1); }
    .form-control { border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 16px; }
    .form-control:focus { border-color: #22c55e; box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1); }
    
    .btn-filter { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); border: none; padding: 12px 24px; border-radius: 10px; }
    
    .data-table {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    
    .data-table thead { background: #f8fafc; }
    .data-table thead th { border: none; padding: 16px; font-weight: 600; color: #475569; font-size: 0.75rem; text-transform: uppercase; }
    .data-table tbody td { padding: 16px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
    
    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }
    
    .status-select { width: auto; padding: 6px 12px; border-radius: 8px; font-size: 0.875rem; }
    .status-present { background: #d1fae5; color: #065f46; border-color: #d1fae5; }
    .status-absent { background: #fee2e2; color: #991b1b; border-color: #fee2e2; }
    .status-late { background: #fef3c7; color: #d97706; border-color: #fef3c7; }
    
    .btn-save { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); border: none; padding: 12px 32px; border-radius: 10px; font-weight: 500; }
</style>

<div class="page-header-card">
    <h2 style="font-weight: 700; margin-bottom: 4px;">វត្តមាន</h2>
    <p style="opacity: 0.9; margin: 0;">កត់វត្តមានសិស្ស</p>
</div>

<div class="filter-card">
    <form method="GET" class="row g-3">
        <div class="col-md-4">
            <select name="section_id" class="form-select">
                <option value="">-- ជ្រើសរើស --</option>
                @foreach($sections as $section)
                <option value="{{ $section->id }}" {{ $sectionId == $section->id ? 'selected' : '' }}>{{ $section->clazz->name }} - {{ $section->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" name="date" class="form-control" value="{{ $date }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-filter w-100">ផ្ទុក</button>
        </div>
    </form>
</div>

@if($sectionId && $date)
<div class="data-table">
    <form action="{{ route('attendance.mark') }}" method="POST">
        @csrf
        <input type="hidden" name="section_id" value="{{ $sectionId }}">
        <input type="hidden" name="date" value="{{ $date }}">
        
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>សិស្ស</th>
                        <th>ស្ថានភាព</th>
                        <th>ចំណាំ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar">{{ substr($attendance->student->name, 0, 1) }}</div>
                                <strong>{{ $attendance->student->name }}</strong>
                            </div>
                        </td>
                        <td>
                            <select name="attendances[{{ $attendance->student_id }}][status]" class="form-select status-select" style="width: 140px;">
                                <option value="present" {{ $attendance->status == 'present' ? 'selected' : '' }}>✓ មាន</option>
                                <option value="absent" {{ $attendance->status == 'absent' ? 'selected' : '' }}>✗ អវត្ត</option>
                                <option value="late" {{ $attendance->status == 'late' ? 'selected' : '' }}>⏰ យឺត</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="attendances[{{ $attendance->student_id }}][remarks]" class="form-control" placeholder="ចំណាំ" value="{{ $attendance->remarks }}">
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center py-4">គ្មានសិស្ស</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($attendances->count() > 0)
        <div class="p-3 border-top">
            <button type="submit" class="btn btn-save">
                <i class="fas fa-save me-2"></i>រក្សាទុក
            </button>
        </div>
        @endif
    </form>
</div>
@endif
@endsection
