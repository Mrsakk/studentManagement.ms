@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .info-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .info-card h5 {
        color: #475569;
        font-size: 0.875rem;
        text-transform: uppercase;
        margin-bottom: 12px;
        font-weight: 600;
    }
    
    .btn-back {
        background: white;
        color: #10b981;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
    }
    
    .stat-label {
        color: #64748b;
        font-size: 0.875rem;
    }
    
    .student-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .student-table th {
        background: #f8fafc;
        padding: 12px;
        text-align: left;
        font-weight: 600;
        color: #475569;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .student-table td {
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .student-table tr:hover {
        background: #f8fafc;
    }
    
    .badge-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .badge-present { background: #d1fae5; color: #065f46; }
    .badge-absent { background: #fee2e2; color: #991b1b; }
    .badge-late { background: #fef3c7; color: #92400e; }
    
    .filter-form {
        background: #f8fafc;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">📅 វត្តមាន</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $department->name }} - {{ $section->clazz->name }} ផ្នែក {{ $section->name }}</p>
        </div>
        <a href="{{ route('departments.class-details', [$department->id, $section->id]) }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> ត្រលប់
        </a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-label">ចំនួនសរុប</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #10b981;">{{ $stats['present'] }}</div>
        <div class="stat-label">មករួម</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #ef4444;">{{ $stats['absent'] }}</div>
        <div class="stat-label">ខ្វះ</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #f59e0b;">{{ $stats['late'] }}</div>
        <div class="stat-label">យឺត</div>
    </div>
</div>

<div class="info-card">
    <h5><i class="fas fa-filter me-2"></i>តម្រ filters</h5>
    <form method="GET" class="filter-form">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">ថ្ងៃ</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">ស្ថានភាព</label>
                <select name="status" class="form-select">
                    <option value="">ទាំងអស់</option>
                    <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>មក</option>
                    <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>ខ្វះ</option>
                    <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>យឺត</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">សិស្ស</label>
                <select name="student_id" class="form-select">
                    <option value="">ទាំងអស់</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i> ស្វែងរក
                </button>
            </div>
        </div>
    </form>
</div>

<div class="info-card">
    <h5><i class="fas fa-calendar-check me-2"></i>បញ្ជីវត្តមាន</h5>
    <div class="table-responsive">
        <table class="student-table">
            <thead>
                <tr>
                    <th>ល.រ</th>
                    <th>ឈ្មោះ</th>
                    <th>ថ្ងៃ</th>
                    <th>ម៉ោង</th>
                    <th>ស្ថានភាព</th>
                    <th>ចំណាំ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $index => $attendance)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $attendance->student->name ?? 'N/A' }}</td>
                        <td>{{ $attendance->date }}</td>
                        <td>{{ $attendance->created_at->format('H:i') }}</td>
                        <td>
                            @if($attendance->status == 'present')
                                <span class="badge-status badge-present">មក</span>
                            @elseif($attendance->status == 'absent')
                                <span class="badge-status badge-absent">ខ្វះ</span>
                            @else
                                <span class="badge-status badge-late">យឺត</span>
                            @endif
                        </td>
                        <td>{{ $attendance->remarks ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">គ្មានទិន្នន័យ</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($attendances->hasPages())
        <div class="mt-3">
            {{ $attendances->links() }}
        </div>
    @endif
</div>
@endsection
