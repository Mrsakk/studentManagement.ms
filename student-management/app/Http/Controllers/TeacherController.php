<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Major;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
    }

    public function index(Request $request)
    {
        if (! $this->isAdmin()) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិមើលទិន្នន័យនេះទេ។');
        }
        $search = $request->get('search');
        $department_id = $request->get('department_id');

        $teachers = User::where('role', 'teacher')
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->when($department_id, function ($q) use ($department_id) {
                $q->where('department_id', $department_id);
            })
            ->latest()
            ->paginate(15);

        $departments = Department::all();

        return view('teachers.index', compact('teachers', 'departments'));
    }

    public function create()
    {
        if (! $this->isAdmin()) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិបន្ថែមគ្រូទេ។');
        }

        $departments = Department::where('is_active', true)->get();
        $majors = Major::where('is_active', true)->get();

        return view('teachers.create', compact('departments', 'majors'));
    }

    public function store(Request $request)
    {
        if (! $this->isAdmin()) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិបន្ថែមគ្រូទេ។');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'department_id' => 'nullable|exists:departments,id',
            'major_id' => 'nullable|exists:majors,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos/teachers', 'public');
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password ?? Str::random(10)),
            'role' => 'teacher',
            'phone' => $request->phone,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'photo' => $photoPath,
            'department_id' => $request->department_id,
            'major_id' => $request->major_id,
        ]);

        return redirect()->route('teachers.index')->with('success', 'Teacher created successfully');
    }

    public function show(User $teacher)
    {
        $teacher->load(['teacherSections', 'teacherSubjects', 'teacherAssignments.subject', 'teacherAssignments.section']);

        return view('teachers.show', compact('teacher'));
    }

    public function edit(User $teacher)
    {
        $departments = Department::where('is_active', true)->get();
        $majors = Major::where('is_active', true)->get();

        return view('teachers.edit', compact('teacher', 'departments', 'majors'));
    }

    public function update(Request $request, User $teacher)
    {
        if (! $this->isAdmin() && $this->currentUser()->id !== $teacher->id) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិកែសម្គួរទិន្នន័យនេះទេ។');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$teacher->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'department_id' => 'nullable|exists:departments,id',
            'major_id' => 'nullable|exists:majors,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except(['photo', '_token', '_method']);

        if ($request->hasFile('photo')) {
            if ($teacher->photo) {
                Storage::disk('public')->delete($teacher->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos/teachers', 'public');
        }

        $teacher->update($data);

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully');
    }

    public function destroy(User $teacher)
    {
        if (! $this->isAdmin()) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិលុបទិន្នន័យនេះទេ។');
        }

        if ($this->currentUser()->id === $teacher->id) {
            return $this->respondError('អ្នកមិនអាចលុបគណនីខ្លួនឯងបានទេ។');
        }

        if ($teacher->photo) {
            Storage::disk('public')->delete($teacher->photo);
        }

        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully');
    }
}
