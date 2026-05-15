@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 24px;
    }
    
    .nav-tabs-custom {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 8px;
    }
    
    .nav-tab-custom {
        padding: 10px 20px;
        border-radius: 8px;
        background: none;
        border: none;
        color: #64748b;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .nav-tab-custom:hover {
        background: #f1f5f9;
        color: #059669;
    }
    
    .nav-tab-custom.active {
        background: #059669;
        color: white;
    }
    
    .tab-content-custom {
        display: none;
    }
    
    .tab-content-custom.active {
        display: block;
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
    
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 12px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
    }
    
    .btn-save {
        background: #059669;
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 500;
    }
    
    .btn-save:hover {
        background: #047857;
    }
    
    .badge-present { background: #d1fae5; color: #065f46; }
    .badge-absent { background: #fee2e2; color: #991b1b; }
    .badge-late { background: #fef3c7; color: #92400e; }
    
    .status-radio {
        display: inline-flex;
        align-items: center;
        margin-right: 12px;
        cursor: pointer;
    }
    
    .status-radio input {
        margin-right: 4px;
    }
    
    .export-btns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-export {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.875rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">📚 {{ $section->clazz->name }} - ផ្នែក {{ $section->name }}</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $section->teacher->name ?? '' }} | {{ $students->count() }} សិស្ស</p>
        </div>
        <a href="{{ route('teacher.dashboard') }}" class="btn btn-light">
            <i class="fas fa-arrow-left me-1"></i> ត្រលប់
        </a>
    </div>
</div>

<div class="nav-tabs-custom">
    <button class="nav-tab-custom active" onclick="showTab('attendance')">
        <i class="fas fa-calendar-check me-2"></i> វត្តមាន
    </button>
    <button class="nav-tab-custom" onclick="showTab('marks')">
        <i class="fas fa-chart-line me-2"></i> ពិន្ទុ
    </button>
    <button class="nav-tab-custom" onclick="showTab('export')">
        <i class="fas fa-download me-2"></i> ទាញយក
    </button>
</div>

<div id="tab-attendance" class="tab-content-custom active">
    <form action="{{ route('teacher.mark-attendance', $section->id) }}" method="POST">
        @csrf
        <div class="info-card">
            <div class="row g-3 align-items-end mb-3">
                <div class="col-md-4">
                    <label class="form-label">ថ្ងៃ</label>
                    <input type="date" name="date" class="form-control" value="{{ request('attendance_date', now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-save me-1"></i> រក្សាទុក
                    </button>
                </div>
            </div>
        </div>
        
        <div class="info-card">
            <h5><i class="fas fa-users me-2"></i> បញ្ជីសិស្ស</h5>
            <table class="student-table">
                <thead>
                    <tr>
                        <th>ល.រ</th>
                        <th>ឈ្មោះ</th>
                        <th>ស្ថានភាព</th>
                        <th>ចំណាំ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $enrollment)
                        @php
                            $student = $enrollment->student;
                            $existing = $attendances->get($student->id);
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $student->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $enrollment->student_id }}</small>
                            </td>
                            <td>
                                <label class="status-radio">
                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="present" 
                                        {{ $existing && $existing->status == 'present' ? 'checked' : '' }}>
                                    <span class="badge-present">មក</span>
                                </label>
                                <label class="status-radio">
                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="absent"
                                        {{ $existing && $existing->status == 'absent' ? 'checked' : '' }}>
                                    <span class="badge-absent">ខ្វះ</span>
                                </label>
                                <label class="status-radio">
                                    <input type="radio" name="attendances[{{ $student->id }}][status]" value="late"
                                        {{ $existing && $existing->status == 'late' ? 'checked' : '' }}>
                                    <span class="badge-late">យឺត</span>
                                </label>
                            </td>
                            <td>
                                <input type="text" name="attendances[{{ $student->id }}][remarks]" 
                                    class="form-control" placeholder="ចំណាំ" 
                                    value="{{ $existing->remarks ?? '' }}">
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">គ្មានសិស្ស</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>
</div>

<div id="tab-marks" class="tab-content-custom">
    <form action="{{ route('teacher.save-marks', $section->id) }}" method="POST">
        @csrf
        <div class="info-card">
            <div class="row g-3 align-items-end mb-3">
                <div class="col-md-3">
                    <label class="form-label">ប្រឡេក</label>
                    <select name="exam_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- ជ្រើសរើស --</option>
                        @foreach($exams as $exam)
                            <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                                {{ $exam->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="subject_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- ជ្រើសរើស --</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if($subjectId && $examId)
                <div class="col-md-3">
                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-save me-1"></i> រក្សាទុក
                    </button>
                </div>
                @endif
            </div>
        </div>
        
        @if($subjectId && $examId)
        <div class="info-card">
            <h5><i class="fas fa-chart-line me-2"></i> ពិន្ទុសិស្ស</h5>
            <table class="student-table">
                <thead>
                    <tr>
                        <th>ល.រ</th>
                        <th>ឈ្មោះ</th>
                        <th>ពិន្ទុ</th>
                        <th>ចំណាំ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $enrollment)
                        @php
                            $student = $enrollment->student;
                            $existingMark = $marks->get($student->id);
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $student->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $enrollment->student_id }}</small>
                            </td>
                            <td>
                                <input type="number" name="marks[{{ $student->id }}][marks_obtained]" 
                                    class="form-control" placeholder="0" min="0" max="100"
                                    value="{{ $existingMark->marks_obtained ?? '' }}">
                            </td>
                            <td>
                                <input type="text" name="marks[{{ $student->id }}][remarks]" 
                                    class="form-control" placeholder="ចំណាំ" 
                                    value="{{ $existingMark->remarks ?? '' }}">
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">គ្មានសិស្ស</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @else
        <div class="info-card">
            <div class="text-center py-5 text-muted">
                <i class="fas fa-chart-line fa-3x mb-3"></i>
                <p>សូមជ្រើសរើសប្រឡេក និង មុខវិជ្ជា</p>
            </div>
        </div>
        @endif
    </form>
</div>

<div id="tab-export" class="tab-content-custom">
    <div class="info-card">
        <h5><i class="fas fa-download me-2"></i> ទាញយកទិន្នន័យ</h5>
        
        <div class="export-btns">
            <a href="{{ route('teacher.export-students', $section->id) }}" class="btn-export" style="background: #8b5cf6; color: white;">
                <i class="fas fa-users"></i> បញ្ជីសិស្ស (CSV)
            </a>
            
            <a href="{{ route('teacher.export-attendance', $section->id) }}" class="btn-export" style="background: #10b981; color: white;">
                <i class="fas fa-calendar-check"></i> វត្តមាន (CSV)
            </a>
            
            <a href="{{ route('teacher.export-marks', $section->id) }}?exam_id={{ request('exam_id', $exams->first()->id ?? '') }}" 
                class="btn-export" style="background: #f59e0b; color: white;">
                <i class="fas fa-chart-line"></i> ពិន្ទុ (CSV)
            </a>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    document.querySelectorAll('.nav-tab-custom').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-content-custom').forEach(content => content.classList.remove('active'));
    
    event.target.classList.add('active');
    document.getElementById('tab-' + tabName).classList.add('active');
}
</script>
@endsection
