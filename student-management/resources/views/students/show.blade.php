@extends('layouts.app')

@section('content')
<style>
    .page-header {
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
        margin-bottom: 16px;
        font-weight: 600;
    }
    
    .avatar-lg {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
        object-fit: cover;
    }
    
    .stat-box {
        background: #f8fafc;
        border-radius: 8px;
        padding: 16px;
        text-align: center;
    }
    
    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #6366f1;
    }
    
    .stat-label {
        font-size: 0.875rem;
        color: #64748b;
    }
    
    .enrollment-item {
        background: #f8fafc;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .btn-sm-custom {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.875rem;
    }
</style>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">👨‍🎓 {{ $student->name }}</h2>
            <p style="opacity: 0.9; margin: 0;">ព័ត៌មានលម្អិតរបស់សិស្ស</p>
        </div>
        <div>
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-light me-2">
                <i class="fas fa-edit me-1"></i>កែប្រែ
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-outline-light">
                <i class="fas fa-arrow-left me-1"></i>ត្រលប់
            </a>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
</div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="info-card text-center">
            @if($student->photo)
                <img src="{{ asset('storage/' . $student->photo) }}" class="avatar-lg mx-auto mb-3">
            @else
                <div class="avatar-lg mx-auto mb-3">
                    {{ substr($student->name, 0, 1) }}
                </div>
            @endif
            <h4>{{ $student->name }}</h4>
            <p class="text-muted">{{ $student->email }}</p>
            <span class="badge bg-primary">សិស្ស</span>
            
            <hr>
            
            <div class="text-start">
                <p><strong>ដេប៉ាតឹម៉ង:</strong> {{ $student->department->name ?? 'N/A' }}</p>
                <p><strong>ឯកទេស:</strong> {{ $student->major->name ?? 'N/A' }}</p>
                <p><strong>ភេទ:</strong> {{ $student->gender == 'male' ? 'ប្រុស' : ($student->gender == 'female' ? 'ស្រី' : 'N/A') }}</p>
                <p><strong>លេខទូរស័ព្ទ:</strong> {{ $student->phone ?? 'N/A' }}</p>
                <p><strong>ថ្ងៃកំណើត:</strong> {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d/m/Y') : 'N/A' }}</p>
                <p><strong>អាស័យដ្ឋាន:</strong> {{ $student->address ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="info-card">
            <h5><i class="fas fa-door-open me-2"></i>ថ្នាក់ដែលបានចុះឈ្មោះ</h5>
            
            @forelse($enrollments as $enrollment)
            <div class="enrollment-item">
                <div>
                    <strong>{{ $enrollment->section->clazz->name ?? 'N/A' }}</strong>
                    <br>
                    <small class="text-muted">
                        ផ្នែក {{ $enrollment->section->name ?? 'N/A' }} | 
                        {{ $enrollment->academicYear->name ?? 'N/A' }}
                    </small>
                </div>
                <span class="badge bg-success">សកម្ម</span>
            </div>
            @empty
            <p class="text-muted text-center">មិនទាន់មានថ្នាក់ទេ</p>
            @endforelse
            
            <button class="btn btn-sm btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#enrollModal">
                <i class="fas fa-plus me-1"></i>ចុះឈ្មោះថ្នាក់
            </button>
        </div>
        
        <div class="info-card">
            <h5><i class="fas fa-chart-line me-2"></i>ពិន្ទុ</h5>
            @php
                $marks = \App\Models\Mark::where('student_id', $student->id)->with('exam', 'subject')->get();
            @endphp
            
            @forelse($marks->groupBy('exam_id') as $examId => $examMarks)
            <div class="mb-3">
                <strong>{{ $examMarks->first()->exam->name ?? 'Exam' }}</strong>
                <table class="table table-sm mt-2">
                    <thead>
                        <tr>
                            <th>មុខវិជ្ជា</th>
                            <th>ពិន្ទុ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($examMarks as $mark)
                        <tr>
                            <td>{{ $mark->subject->name ?? 'N/A' }}</td>
                            <td>{{ $mark->marks }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @empty
            <p class="text-muted text-center">មិនទាន់មានពិន្ទុ</p>
            @endforelse
        </div>
        
        <div class="info-card">
            <h5><i class="fas fa-money-bill-wave me-2"></i>ប្រាក់សំណាក</h5>
            @php
                $invoices = \App\Models\FeeInvoice::where('student_id', $student->id)->with('feeStructure')->get();
            @endphp
            
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>ប្រភេទ</th>
                        <th>ចំនួន</th>
                        <th>ស្ថានភាព</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->feeStructure->name ?? 'N/A' }}</td>
                        <td>${{ number_format($invoice->amount, 2) }}</td>
                        <td>
                            @if($invoice->status == 'paid')
                                <span class="badge bg-success">បានបង់</span>
                            @else
                                <span class="badge bg-warning">មិនទាន់បង់</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center">គ្មាន</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="enrollModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ចុះឈ្មោះថ្នាក់</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('students.enroll', $student->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ឆ្នាំសិក្សា</label>
                        <select name="academic_year_id" class="form-select" required>
                            @foreach(\App\Models\AcademicYear::all() as $ay)
                                <option value="{{ $ay->id }}">{{ $ay->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ថ្នាក់</label>
                        <select name="class_id" class="form-select" id="enrollClassSelect" onchange="loadEnrollSections()">
                            <option value="">-- ជ្រើសរើស --</option>
                            @foreach(\App\Models\Clazz::all() as $clazz)
                                <option value="{{ $clazz->id }}">{{ $clazz->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ផ្នែក</label>
                        <select name="section_id" class="form-select" id="enrollSectionSelect" required>
                            <option value="">-- ជ្រើសរើស --</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn btn-primary">រក្សាទុក</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function loadEnrollSections() {
    var classId = document.getElementById('enrollClassSelect').value;
    var sectionSelect = document.getElementById('enrollSectionSelect');
    sectionSelect.innerHTML = '<option value="">-- ជ្រើសរើស --</option>';
    
    if (classId) {
        fetch('/students/get-sections/' + classId)
            .then(response => response.json())
            .then(data => {
                data.forEach(function(section) {
                    var option = document.createElement('option');
                    option.value = section.id;
                    option.textContent = 'ផ្នែក ' + section.name;
                    sectionSelect.appendChild(option);
                });
            });
    }
}
</script>
@endsection
