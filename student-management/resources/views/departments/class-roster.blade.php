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
        color: #8b5cf6;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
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
    
    .badge-active { background: #d1fae5; color: #065f46; }
    .badge-inactive { background: #fee2e2; color: #991b1b; }
    
    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">👥 បញ្ជីសិស្ស</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $department->name }} - {{ $section->clazz->name }} ផ្នែក {{ $section->name }}</p>
        </div>
        <a href="{{ route('departments.class-details', [$department->id, $section->id]) }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> ត្រលប់
        </a>
    </div>
</div>

<div class="info-card">
    <h5><i class="fas fa-users me-2"></i>បញ្ជីសិស្ស (Student Roster)</h5>
    <div class="table-responsive">
        <table class="student-table">
            <thead>
                <tr>
                    <th>ល.រ</th>
                    <th>ឈ្មោះ</th>
                    <th>ភេទ</th>
                    <th>ថ្ងៃកំណើត</th>
                    <th>លេខទូរស័ព្ទ</th>
                    <th>ថ្ងៃចូល</th>
                    <th>ស្ថានភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roster as $index => $enrollment)
                    @if($enrollment->student)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar">{{ substr($enrollment->student->name, 0, 1) }}</div>
                                <div>
                                    <strong>{{ $enrollment->student->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $enrollment->student->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $enrollment->student->gender == 'male' ? 'ប្រុស' : 'ស្រី' }}</td>
                        <td>{{ $enrollment->student->dob ?? 'N/A' }}</td>
                        <td>{{ $enrollment->student->phone ?? 'N/A' }}</td>
                        <td>{{ $enrollment->enrollment_date }}</td>
                        <td>
                            <span class="badge-status {{ $enrollment->status == 'active' ? 'badge-active' : 'badge-inactive' }}">
                                {{ $enrollment->status == 'active' ? 'សកម្ម' : 'មិនសកម្ម' }}
                            </span>
                        </td>
                    </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">គ្មានសិស្ស</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
