@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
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
    
    .btn-add { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    
    .badge-class { background: #e0e7ff; color: #4f46e5; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; }
    .badge-type { background: #fef3c7; color: #d97706; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; }
    
    .action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; }
    .action-btn:hover { transform: scale(1.1); }
    .action-btn-edit { background: #fef3c7; color: #d97706; }
    .action-btn-delete { background: #fee2e2; color: #dc2626; }
    
    .modal-header { background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
    .modal-header .modal-title { font-weight: 600; color: #1e293b; }
    .form-label { font-weight: 500; color: #374151; margin-bottom: 8px; }
    .form-control, .form-select { border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 16px; }
    .form-control:focus, .form-select:focus { border-color: #f97316; box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1); }
    .btn-primary { background: #f97316; border: none; border-radius: 10px; padding: 10px 20px; }
    .btn-primary:hover { background: #ea580c; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="margin-bottom: 4px;">
                    <li class="breadcrumb-item"><a href="{{ route('departments.index') }}" style="color: rgba(255,255,255,0.8);">ដេប៉ាតឺម៉ង់</a></li>
                    @if(request('department_id'))
                        @php $dept = \App\Models\Department::find(request('department_id')); @endphp
                        @if($dept)
                        <li class="breadcrumb-item"><a href="{{ route('departments.show', $dept->id) }}" style="color: rgba(255,255,255,0.8);">{{ $dept->name }}</a></li>
                        @endif
                    @endif
                    <li class="breadcrumb-item active" style="color: white;">មុខវិជ្ជា</li>
                </ol>
            </nav>
            <h2 style="font-weight: 700; margin-bottom: 4px;">📚 មុខវិជ្ជា</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងមុខវិជ្ជា</p>
        </div>
        <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#subjectModal">
            <i class="fas fa-plus me-2"></i>បន្ថែម
        </button>
    </div>
</div>

<div class="bg-white rounded-3 p-3 mb-3 shadow-sm">
    <form method="GET" class="row g-3">
        <div class="col-md-4">
            <select name="department_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- ដេប៉ាតឺម៉ង់ --</option>
                @foreach($departments ?? [] as $dept)
                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="class_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- ថ្នាក់ --</option>
                @foreach($classes ?? [] as $c)
                <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">កំណត់ឡើងវិញ</a>
        </div>
    </form>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>ឈ្មោះ</th>
                    <th>កូដ</th>
                    <th>ថ្នាក់</th>
                    <th>គ្រូ</th>
                    <th>ប្រភេទ</th>
                    <th style="width: 100px;">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)
                <tr>
                    <td><strong>{{ $subject->name }}</strong></td>
                    <td><code>{{ $subject->code }}</code></td>
                    <td><span class="badge-class">{{ $subject->clazz->name ?? 'N/A' }}</span></td>
                    <td>{{ $subject->teacher->name ?? 'មិនបានចាត់' }}</td>
                    <td><span class="badge-type">{{ ucfirst($subject->type ?? 'theory') }}</span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="#" class="action-btn action-btn-edit" title="កែប្រែ">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="action-btn action-btn-delete" title="លុប" onclick="return confirm('តើអ្នកពិតជាចង់លុប?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4">គ្មាន</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="subjectModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('subjects.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">បន្ថែមមុខវិជ្ជា</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">ឈ្មោះ *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">កូដ *</label>
                    <input type="text" name="code" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">ថ្នាក់ *</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">-- ជ្រើសរើស --</option>
                        @foreach(\App\Models\Clazz::all() as $clazz)
                        <option value="{{ $clazz->id }}">{{ $clazz->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">គ្រូ</label>
                    <select name="teacher_id" class="form-select">
                        <option value="">-- ជ្រើសរើស --</option>
                        @foreach(\App\Models\User::where('role', 'teacher')->get() as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">ប្រភេទ</label>
                    <select name="type" class="form-select">
                        <option value="theory">ទិច</option>
                        <option value="practical">ការងារ</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">រក្សាទុក</button>
            </div>
        </form>
    </div>
</div>
@endsection
