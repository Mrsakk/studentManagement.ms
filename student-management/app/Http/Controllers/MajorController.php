<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Major;
use Illuminate\Http\Request;

class MajorController extends Controller
{
    public function index(Request $request)
    {
        $departmentId = $request->get('department_id');

        $majors = Major::with(['department', 'ownerDepartment'])
            ->when($departmentId, function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })
            ->latest()
            ->paginate(15);

        $departments = Department::where('is_active', true)->get();

        return view('majors.index', compact('majors', 'departments', 'departmentId'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->get();
        $ownerDepartments = Department::where('is_active', true)->get();

        return view('majors.create', compact('departments', 'ownerDepartments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:majors',
            'description' => 'nullable|string',
            'department_id' => 'required|exists:departments,id',
            'owner_department_id' => 'nullable|exists:departments,id',
        ]);

        Major::create($request->only(['name', 'code', 'description', 'department_id', 'owner_department_id', 'is_active']));

        return redirect()->route('majors.index')->with('success', 'Major created successfully');
    }

    public function show(Major $major)
    {
        $major->load(['department', 'ownerDepartment', 'teachers', 'students']);

        return view('majors.show', compact('major'));
    }

    public function edit(Major $major)
    {
        $departments = Department::where('is_active', true)->get();
        $ownerDepartments = Department::where('is_active', true)->get();

        return view('majors.edit', compact('major', 'departments', 'ownerDepartments'));
    }

    public function update(Request $request, Major $major)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:majors,code,'.$major->id,
            'description' => 'nullable|string',
            'department_id' => 'required|exists:departments,id',
            'owner_department_id' => 'nullable|exists:departments,id',
        ]);

        $major->update($request->only(['name', 'code', 'description', 'department_id', 'owner_department_id', 'is_active']));

        return redirect()->route('majors.index')->with('success', 'Major updated successfully');
    }

    public function destroy(Major $major)
    {
        $major->delete();

        return redirect()->route('majors.index')->with('success', 'Major deleted successfully');
    }
}
