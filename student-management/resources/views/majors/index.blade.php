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
    
    .btn-add { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border: none; padding: 10px 24px; border-radius: 8px; }
    
    .badge-active { background: #d1fae5; color: #065f46; }
    .badge-inactive { background: #f3f4f6; color: #6b7280; }
    
    .btn-sm-custom { padding: 6px 12px; border-radius: 6px; font-size: 0.875rem; }
</style>

<div class="page-header-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 4px;">ឯកទេស</h2>
            <p style="opacity: 0.9; margin: 0;">គ្រប់គ្រងឯកទេស</p>
        </div>
        <a href="{{ route('majors.create') }}" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>បង្កើតថ្មី
        </a>
    </div>
</div>

<div class="mb-4">
    <form method="GET" action="{{ route('majors.index') }}" class="row g-3">
        <div class="col-md-4">
            <select name="department_id" class="form-select" onchange="this.form.submit()">
                <option value="">ទាំងអស់</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>
</div>

<div class="data-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>លេខ</th>
                    <th>ឈ្មោះ</th>
                    <th>កូដ</th>
                    <th>ដេប៉ាតេម៉េន</th>
                    <th>ដេប៉ាតេម៉េនម្ចាស់</th>
                    <th>គ្រូ</th>
                    <th>សិស្ស</th>
                    <th>ស្ថានភាព</th>
                    <th>សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                @forelse($majors as $major)
                <tr>
                    <td>{{ $major->id }}</td>
                    <td><strong>{{ $major->name }}</strong></td>
                    <td><code>{{ $major->code }}</code></td>
                    <td>{{ $major->department->name ?? 'N/A' }}</td>
                    <td>{{ $major->ownerDepartment->name ?? 'N/A' }}</td>
                    <td><span class="badge bg-success">{{ $major->teachers->count() }}</span></td>
                    <td><span class="badge bg-primary">{{ $major->students->count() }}</span></td>
                    <td>
                        @if($major->is_active)
                            <span class="badge badge-active">សកម្ម</span>
                        @else
                            <span class="badge badge-inactive">មិនសកម្ម</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('majors.show', $major->id) }}" class="btn btn-sm btn-info btn-sm-custom me-1">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('majors.edit', $major->id) }}" class="btn btn-sm btn-warning btn-sm-custom me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('majors.destroy', $major->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger btn-sm-custom" onclick="return confirm('តើអ្នកពិតជាចង់លុប?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-4">គ្មានឯកទេស</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($majors->hasPages())
<div class="mt-3">{{ $majors->links() }}</div>
@endif
@endsection
