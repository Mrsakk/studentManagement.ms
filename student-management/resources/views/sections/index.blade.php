@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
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
    
    .btn-add { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    
    .badge-class { background: #e0e7ff; color: #4f46e5; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; }
    .badge-teacher { background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; }
    
    .action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; }
    .action-btn:hover { transform: scale(1.1); }
    .action-btn-edit { background: #fef3c7; color: #d97706; }
    .action-btn-delete { background: #fee2e2; color: #dc2626; }
    
    .modal-header { background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
    .modal-header .modal-title { font-weight: 600; color: #1e293b; }
    .form-label { font-weight: 500; color: #374151; margin-bottom: 8px; }
    .form-control, .form-select { border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 16px; }
    .form-control:focus, .form-select:focus { border-color: #06b6d4; box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1); }
    .btn-primary { background: #06b6d4; border: none; border-radius: 10px; padding: 10px 20px; }
    .btn-primary:hover { background: #0891b2; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">ផ្នែក</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងផ្នែក</p>
        </div>
        <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#sectionModal">
            <i class="fas fa-plus me-2"></i>បន្ថែម
        </button>
    </div>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>ឈ្មោះ</th>
                    <th>ថ្នាក់</th>
                    <th>គ្រូ</th>
                    <th>សិស្ស</th>
                    <th style="width: 100px;">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @php $sections = \App\Models\Section::with(['clazz', 'teacher', 'enrollments'])->latest()->get(); @endphp
                @forelse($sections as $section)
                <tr>
                    <td><strong>{{ $section->name }}</strong></td>
                    <td><span class="badge-class">{{ $section->clazz->name ?? 'N/A' }}</span></td>
                    <td><span class="badge-teacher">{{ $section->teacher->name ?? 'មិនបានចាត់' }}</span></td>
                    <td>{{ $section->enrollments->count() }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="#" class="action-btn action-btn-edit" data-bs-toggle="modal" data-bs-target="#editSection{{ $section->id }}" title="កែប្រែ">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('sections.destroy', $section->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="action-btn action-btn-delete" title="លុប" onclick="return confirm('តើអ្នកពិតជាចង់លុប?')">
                                    <i class="fas fa-trash"></i>
                                </button>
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

<div class="modal fade" id="sectionModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('sections.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">បន្ថែមផ្នែក</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">ឈ្មោះ *</label>
                    <input type="text" name="name" class="form-control" required>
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
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">រក្សាទុក</button>
            </div>
        </form>
    </div>
</div>
@endsection
