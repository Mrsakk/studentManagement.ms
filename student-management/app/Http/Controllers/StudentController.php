<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Clazz;
use App\Models\Department;
use App\Models\Major;
use App\Models\Section;
use App\Models\StudentEnrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
    }

    public function index(Request $request)
    {
        if (! $this->isAdmin() && ! $this->isTeacher()) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិមើលទិន្នន័យនេះទេ។');
        }

        $query = User::where('role', 'student')->with(['department', 'major']);

        if ($request->department_id) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->major_id) {
            $query->where('major_id', $request->major_id);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $students = $query->latest()->paginate(20);
        $departments = Department::all();
        $majors = Major::all();

        return view('students.index', compact('students', 'departments', 'majors'));
    }

    public function create(Request $request)
    {
        if (! $this->isAdmin()) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិបន្ថែមសិស្សទេ។');
        }

        $departments = Department::all();
        $majors = Major::where('department_id', $request->department_id)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        $classes = Clazz::where('academic_year_id', $academicYears->first()?->id)->get();

        return view('students.create', compact('departments', 'majors', 'academicYears', 'classes'));
    }

    public function store(Request $request)
    {
        if (! $this->isAdmin()) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិបន្ថែមសិស្សទេ។');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'department_id' => 'required|exists:departments,id',
            'major_id' => 'required|exists:majors,id',
            'gender' => 'required|in:male,female',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('profile_image')) {
            $photoPath = $request->file('profile_image')->store('profile-photos', 'public');
        }

        $student = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password ?? Str::random(10)),
            'role' => 'student',
            'department_id' => $request->department_id,
            'major_id' => $request->major_id,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'address' => $request->address,
            'photo' => $photoPath,
        ]);

        if ($request->section_id) {
            $academicYear = AcademicYear::where('is_active', true)->first();
            $studentId = 'STU-'.strtoupper(Str::random(8));

            StudentEnrollment::create([
                'user_id' => $student->id,
                'student_id' => $studentId,
                'section_id' => $request->section_id,
                'academic_year_id' => $academicYear?->id,
                'enrollment_date' => now(),
                'status' => 'active',
            ]);
        }

        return redirect()->route('students.index')->with('success', 'បានបន្ថែមសិស្សដោយជោគជ័យ');
    }

    public function show(User $student)
    {
        $student->load(['department', 'major', 'studentEnrollments.section.clazz', 'studentEnrollments.academicYear']);

        $enrollments = $student->studentEnrollments()->with(['section.clazz', 'academicYear'])->get();

        return view('students.show', compact('student', 'enrollments'));
    }

    public function edit(User $student)
    {
        $departments = Department::all();
        $majors = Major::where('department_id', $student->department_id)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();

        $enrolledSectionId = $student->studentEnrollments()->where('status', 'active')->first()?->section_id;

        return view('students.edit', compact('student', 'departments', 'majors', 'academicYears', 'enrolledSectionId'));
    }

    public function update(Request $request, User $student)
    {
        if (! $this->isAdmin() && ! $this->isTeacher() && $this->currentUser()->id !== $student->id) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិកែសម្គួរទិន្នន័យនេះទេ។');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($student->id)],
            'department_id' => 'required|exists:departments,id',
            'major_id' => 'required|exists:majors,id',
            'gender' => 'required|in:male,female',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
            'password' => 'nullable|string|min:8',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('password', 'profile_image');
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_image')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('profile_image')->store('profile-photos', 'public');
        }

        $student->update($data);

        if ($request->section_id) {
            $academicYear = AcademicYear::where('is_active', true)->first();

            $student->studentEnrollments()->update(['status' => 'dropped']);

            StudentEnrollment::updateOrCreate(
                [
                    'user_id' => $student->id,
                    'section_id' => $request->section_id,
                    'academic_year_id' => $academicYear?->id,
                ],
                [
                    'student_id' => $student->id,
                    'enrollment_date' => now(),
                    'status' => 'active',
                ]
            );
        }

        return redirect()->route('students.index')->with('success', 'បានធ្វើបច្ចុប្បន្នភាពដោយជោគជ័យ');
    }

    public function destroy(User $student)
    {
        if (! $this->isAdmin()) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិលុបទិន្នន័យនេះទេ។');
        }

        if ($this->currentUser()->id === $student->id) {
            return $this->respondError('អ្នកមិនអាចលុបគណនីខ្លួនឯងបានទេ។');
        }

        $student->studentEnrollments()->delete();
        $student->delete();

        return redirect()->route('students.index')->with('success', 'បានលុបដោយជោគជ័យ');
    }

    public function getMajors($departmentId)
    {
        $majors = Major::where('department_id', $departmentId)->get();

        return response()->json($majors);
    }

    public function getSections($classId)
    {
        $sections = Section::where('class_id', $classId)->get();

        return response()->json($sections);
    }

    public function enroll(Request $request, User $student)
    {
        if (! $this->isAdmin() && ! $this->isTeacher()) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិចុះឈ្មោះថ្នាក់ទេ។');
        }

        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $student->studentEnrollments()->update(['status' => 'dropped']);

        StudentEnrollment::updateOrCreate(
            [
                'user_id' => $student->id,
                'section_id' => $request->section_id,
                'academic_year_id' => $request->academic_year_id,
            ],
            [
                'student_id' => $student->id,
                'enrollment_date' => now(),
                'status' => 'active',
            ]
        );

        return back()->with('success', 'បានចុះឈ្មោះថ្នាក់ដោយជោគជ័យ');
    }

    public function unenroll(Request $request, User $student)
    {
        if (! $this->isAdmin() && ! $this->isTeacher()) {
            return $this->respondUnauthorized('អ្នកមិនមានសិទ្ធិលុបចេញពីថ្នាក់ទេ។');
        }

        $student->studentEnrollments()->where('section_id', $request->section_id)->delete();

        return back()->with('success', 'បានលុបចេញពីថ្នាក់ដោយជោគជ័យ');
    }
}
