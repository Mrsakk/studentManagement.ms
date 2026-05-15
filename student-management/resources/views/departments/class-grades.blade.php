@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
        color: #f59e0b;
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
    
    .marks-high { color: #10b981; font-weight: 700; }
    .marks-medium { color: #f59e0b; font-weight: 700; }
    .marks-low { color: #ef4444; font-weight: 700; }
    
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
            <h2 style="font-weight: 700; margin-bottom: 4px;">📊 ពិន្ទុ</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $department->name }} - {{ $section->clazz->name }} ផ្នែក {{ $section->name }}</p>
        </div>
        <a href="{{ route('departments.class-details', [$department->id, $section->id]) }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> ត្រលប់
        </a>
    </div>
</div>

<div class="info-card">
    <h5><i class="fas fa-filter me-2"></i>តម្រ filters</h5>
    <form method="GET" class="filter-form">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">ប្រឡេក</label>
                <select name="exam_id" class="form-select">
                    <option value="">ទាំងអស់</option>
                    @foreach($exams as $exam)
                        <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                            {{ $exam->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">មុខវិជ្ជា</label>
                <select name="subject_id" class="form-select">
                    <option value="">ទាំងអស់</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i> ស្វែងរក
                </button>
            </div>
        </div>
    </form>
</div>

<div class="info-card">
    <h5><i class="fas fa-chart-line me-2"></i>បញ្ជីពិន្ទុ</h5>
    <div class="table-responsive">
        <table class="student-table">
            <thead>
                <tr>
                    <th>ល.រ</th>
                    <th>ឈ្មោះ</th>
                    <th>មុខវិជ្ជា</th>
                    <th>ប្រឡេក</th>
                    <th>ពិន្ទុ</th>
                    <th>ចំណាំ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($marks as $index => $mark)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $mark->student->name ?? 'N/A' }}</td>
                        <td>{{ $mark->subject->name ?? 'N/A' }}</td>
                        <td>{{ $mark->exam->name ?? 'N/A' }}</td>
                        <td>
                            @php
                                $marksClass = '';
                                if ($mark->marks_obtained >= 80) $marksClass = 'marks-high';
                                elseif ($mark->marks_obtained >= 60) $marksClass = 'marks-medium';
                                else $marksClass = 'marks-low';
                            @endphp
                            <span class="{{ $marksClass }}">{{ $mark->marks_obtained }}</span>
                        </td>
                        <td>{{ $mark->remarks ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">គ្មានទិន្នន័យ</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($marks->hasPages())
        <div class="mt-3">
            {{ $marks->links() }}
        </div>
    @endif
</div>
@endsection
