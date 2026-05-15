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
        color: #ef4444;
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
        color: #ef4444;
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
    
    .badge-absent {
        background: #fee2e2;
        color: #991b1b;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .filter-form {
        background: #f8fafc;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .absence-warning {
        background: #fef2f2;
        border-left: 4px solid #ef4444;
        padding: 12px 16px;
        border-radius: 4px;
        margin-bottom: 16px;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">❌ ខ្វះ</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $department->name }} - {{ $section->clazz->name }} ផ្នែក {{ $section->name }}</p>
        </div>
        <a href="{{ route('departments.class-details', [$department->id, $section->id]) }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> ត្រលប់
        </a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $absences->total() }}</div>
        <div class="stat-label">ចំនួនខ្វះសរុប</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ collect($absenceStats)->sum() }}</div>
        <div class="stat-label">សិស្សខ្វះ</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ collect($absenceStats)->filter(fn($v) => $v >= 3)->count() }}</div>
        <div class="stat-label">ខ្វះ≥3 ថ្ងៃ</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ collect($absenceStats)->filter(fn($v) => $v >= 5)->count() }}</div>
        <div class="stat-label">ខ្វះ≥5 ថ្ងៃ</div>
    </div>
</div>

<div class="info-card">
    <h5><i class="fas fa-exclamation-triangle me-2"></i>សិស្សដែលខ្វះច្រើន</h5>
    <div class="table-responsive">
        <table class="student-table">
            <thead>
                <tr>
                    <th>ឈ្មោះ</th>
                    <th>ចំនួនខ្វះ</th>
                    <th>ស្ថានភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absenceStats as $studentId => $count)
                    @if($count > 0)
                    <tr>
                        <td>
                            @php $student = $section->studentEnrollments->firstWhere('student_id', $studentId)->student ?? null; @endphp
                            {{ $student->name ?? 'N/A' }}
                        </td>
                        <td><strong>{{ $count }}</strong> ថ្ងៃ</td>
                        <td>
                            @if($count >= 5)
                                <span class="badge-absent" style="background: #fee2e2; color: #991b1b;">គ្រប់គ្រាយ</span>
                            @elseif($count >= 3)
                                <span class="badge-absent" style="background: #fef3c7; color: #92400e;">ប្រុងប្រៀប</span>
                            @else
                                <span class="badge-absent" style="background: #d1fae5; color: #065f46;">ធម្មតា</span>
                            @endif
                        </td>
                    </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">គ្មាន</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="info-card">
    <h5><i class="fas fa-filter me-2"></i>តម្រ filters</h5>
    <form method="GET" class="filter-form">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">ថ្ងៃចាប់ផ្តើម</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">ថ្ងៃបញ្ចប់</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">សិស្ស</label>
                <select name="student_id" class="form-select">
                    <option value="">ទាំងអស់</option>
                    @foreach($section->studentEnrollments as $enrollment)
                        @if($enrollment->student)
                            <option value="{{ $enrollment->student->id }}" {{ request('student_id') == $enrollment->student->id ? 'selected' : '' }}>
                                {{ $enrollment->student->name }}
                            </option>
                        @endif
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
    <h5><i class="fas fa-user-times me-2"></i>បញ្ជីខ្វះ</h5>
    <div class="table-responsive">
        <table class="student-table">
            <thead>
                <tr>
                    <th>ល.រ</th>
                    <th>ឈ្មោះ</th>
                    <th>ថ្ងៃ</th>
                    <th>ចំណាំ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absences as $index => $absence)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $absence->student->name ?? 'N/A' }}</td>
                        <td>{{ $absence->date }}</td>
                        <td>{{ $absence->remarks ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">គ្មានទិន្នន័យ</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($absences->hasPages())
        <div class="mt-3">
            {{ $absences->links() }}
        </div>
    @endif
</div>
@endsection
