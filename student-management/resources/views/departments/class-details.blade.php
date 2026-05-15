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
        color: #4f46e5;
    }
    
    .nav-tab-custom.active {
        background: #4f46e5;
        color: white;
    }
    
    .tab-content-custom {
        display: none;
    }
    
    .tab-content-custom.active {
        display: block;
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
    
    .progress-bar-custom {
        height: 8px;
        background: #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
    }
    
    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        transition: width 0.3s;
    }
    
    .btn-back {
        background: white;
        color: #6366f1;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-back:hover {
        background: rgba(255,255,255,0.9);
        color: #4f46e5;
    }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">🏛️ {{ $department->name }}</h2>
            <p style="opacity: 0.9; margin: 0;">{{ $section->clazz->name }} - ផ្នែក {{ $section->name }}</p>
        </div>
        <div>
            <a href="{{ route('departments.classes', $department->id) }}" class="btn-back me-2">
                <i class="fas fa-door-open"></i> ថ្នាក់
            </a>
            <a href="{{ route('departments.show', $department->id) }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> ត្រលប់
            </a>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-value">{{ $section->studentEnrollments->count() }}</div>
            <div class="stat-label">ចំនួនសិស្ស</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-value">{{ $section->attendances->count() }}</div>
            <div class="stat-label">ការចូលរួម</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-value">{{ $marks->count() }}</div>
            <div class="stat-label">ពិន្ទុ</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-value">{{ $section->teacherAssignments->count() }}</div>
            <div class="stat-label">មុខវិជ្ជា</div>
        </div>
    </div>
</div>

<div class="info-card">
    <h5><i class="fas fa-info-circle me-2"></i>ព័ត៌មានថ្នាក់</h5>
    <div class="row">
        <div class="col-md-6">
            <p><strong>ថ្នាក់:</strong> {{ $section->clazz->name }}</p>
            <p><strong>ផ្នែក:</strong> {{ $section->name }}</p>
        </div>
        <div class="col-md-6">
            <p><strong>គ្រូបង្រៀន:</strong> {{ $section->teacher->name ?? 'មិនមាន' }}</p>
            <p><strong>�្នាំសិក្សា:</strong> {{ $section->clazz->academicYear->name ?? 'N/A' }}</p>
        </div>
    </div>
</div>

<div class="nav-tabs-custom">
    <button class="nav-tab-custom active" onclick="showTab('roster')">
        <i class="fas fa-users me-2"></i>បញ្ជីសិស្ស
    </button>
    <button class="nav-tab-custom" onclick="showTab('attendance')">
        <i class="fas fa-calendar-check me-2"></i>វត្តមាន
    </button>
    <button class="nav-tab-custom" onclick="showTab('grades')">
        <i class="fas fa-chart-line me-2"></i>ពិន្ទុ
    </button>
</div>

<div id="tab-roster" class="tab-content-custom active">
    <div class="info-card">
        <h5><i class="fas fa-users me-2"></i>បញ្ជីសិស្ស (Student Roster)</h5>
        <div class="table-responsive">
            <table class="student-table">
                <thead>
                    <tr>
                        <th>ល.រ</th>
                        <th>ឈ្មោះ</th>
                        <th>ភេទ</th>
                        <th>ថ្ងៃចូល</th>
                        <th>ស្ថានភាព</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($section->studentEnrollments as $index => $enrollment)
                        @if($enrollment->student)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $enrollment->student->name }}</td>
                            <td>{{ $enrollment->student->gender == 'male' ? 'ប្រុស' : 'ស្រី' }}</td>
                            <td>{{ $enrollment->enrollment_date }}</td>
                            <td>
                                <span class="badge-status {{ $enrollment->status == 'active' ? 'badge-present' : 'badge-absent' }}">
                                    {{ $enrollment->status == 'active' ? 'សកម្ម' : 'មិនសកម្ម' }}
                                </span>
                            </td>
                        </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">គ្មានសិស្ស</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="tab-attendance" class="tab-content-custom">
    <div class="info-card">
        <h5><i class="fas fa-calendar-check me-2"></i>វត្តមាន (Attendance)</h5>
        
        <div class="table-responsive">
            <table class="student-table">
                <thead>
                    <tr>
                        <th>ល.រ</th>
                        <th>ឈ្មោះ</th>
                        <th>ថ្ងៃ</th>
                        <th>ស្ថានភាព</th>
                        <th>ចំណាំ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAttendances as $index => $attendance)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $attendance->student->name ?? 'N/A' }}</td>
                            <td>{{ $attendance->date }}</td>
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
                            <td colspan="5" class="text-center text-muted">គ្មានទិន្នន័យ</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="tab-grades" class="tab-content-custom">
    <div class="info-card">
        <h5><i class="fas fa-chart-line me-2"></i>ពិន្ទុ (Grades)</h5>
        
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
                            <td><strong>{{ $mark->marks_obtained }}</strong></td>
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
    </div>
</div>

<div class="info-card">
    <h5><i class="fas fa-chart-pie me-2"></i>ស្ថានភាពវត្តមាន (Attendance Summary)</h5>
    <div class="table-responsive">
        <table class="student-table">
            <thead>
                <tr>
                    <th>ល.រ</th>
                    <th>ឈ្មោះ</th>
                    <th>ចំនួនមក</th>
                    <th>ចំនួនខ្វះ</th>
                    <th>ភាគរយ</th>
                    <th>វឌ្ឍនភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($section->studentEnrollments as $index => $enrollment)
                    @if($enrollment->student && isset($attendanceStats[$enrollment->student->id]))
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $enrollment->student->name }}</td>
                        <td>{{ $attendanceStats[$enrollment->student->id]['present'] }}</td>
                        <td>{{ $attendanceStats[$enrollment->student->id]['absent'] }}</td>
                        <td>
                            <span class="badge-status {{ $attendanceStats[$enrollment->student->id]['percentage'] >= 75 ? 'badge-present' : 'badge-absent' }}">
                                {{ $attendanceStats[$enrollment->student->id]['percentage'] }}%
                            </span>
                        </td>
                        <td>
                            <div class="progress-bar-custom" style="width: 100px;">
                                <div class="progress-bar-fill" style="width: {{ $attendanceStats[$enrollment->student->id]['percentage'] }}%"></div>
                            </div>
                        </td>
                    </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">គ្មានទិន្នន័យ</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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
