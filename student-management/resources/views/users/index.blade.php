@extends('layouts.app')

@section('content')
<style>
    .page-header-card {
        background: linear-gradient(135deg, #64748b 0%, #475569 100%);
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
    
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #64748b 0%, #475569 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }
    
    .badge-role {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    .badge-admin { background: #e0e7ff; color: #4f46e5; }
    .badge-teacher { background: #d1fae5; color: #065f46; }
    .badge-student { background: #fef3c7; color: #d97706; }
    .badge-parent { background: #fce7f3; color: #9d174d; }
    
    .btn-add { background: linear-gradient(135deg, #64748b 0%, #475569 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    
    .action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; }
    .action-btn:hover { transform: scale(1.1); }
    .action-btn-edit { background: #fef3c7; color: #d97706; }
    .action-btn-delete { background: #fee2e2; color: #dc2626; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">អ្នកប្រើប្រាស់</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងគណនី</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>បន្ថែម
        </a>
    </div>
</div>

<div class="bg-white rounded-3 p-3 mb-3 shadow-sm">
    <form method="GET" class="row g-3">
        <div class="col-md-3">
            <select name="role" class="form-select" onchange="this.form.submit()">
                <option value="">-- តួនាទី --</option>
                <option value="teacher" {{ request('role') == 'teacher' ? 'selected' : '' }}>គ្រូ</option>
                <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>សិស្ស</option>
                <option value="parent" {{ request('role') == 'parent' ? 'selected' : '' }}>ឪពុកម្តាយ</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="department_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- ដេប៉ាតឺម៉ង់ --</option>
                @foreach($departments ?? [] as $dept)
                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">កំណត់ឡើងវិញ</a>
        </div>
    </form>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>ឈ្មោះ</th>
                    <th>អ៊ីមែល</th>
                    <th>តួនាទី</th>
                    <th>ដេប៉ាតឺម៉ង់</th>
                    <th>ទូរស័ព្ទ</th>
                    <th style="width: 100px;">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="user-avatar">{{ substr($user->name, 0, 1) }}</div>
                            <div>
                                <div style="font-weight: 600; color: #1e293b;">{{ $user->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role == 'admin')
                            <span class="badge-role badge-admin">Admin</span>
                        @elseif($user->role == 'teacher')
                            <span class="badge-role badge-teacher">គ្រូ</span>
                        @elseif($user->role == 'student')
                            <span class="badge-role badge-student">សិស្ស</span>
                        @else
                            <span class="badge-role badge-parent">ឪពុកម្តាយ</span>
                        @endif
                    </td>
                    <td>
                        @if($user->department)
                            <span class="badge bg-info">{{ $user->department->name }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('users.edit', $user->id) }}" class="action-btn action-btn-edit" title="កែប្រែ">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុប?')">
                                @csrf @method('DELETE')
                                <button class="action-btn action-btn-delete" title="លុប">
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

@if($users->hasPages())
<div class="mt-3">{{ $users->links() }}</div>
@endif
@endsection
