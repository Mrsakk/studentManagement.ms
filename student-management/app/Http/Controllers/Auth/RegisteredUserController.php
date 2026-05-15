<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\StudentEnrollment;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'role' => ['required', 'in:student,teacher,staff'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'gender' => ['nullable', 'in:male,female'],
            'phone' => ['nullable', 'string', 'max:20'],
        ];

        if ($request->role === 'student') {
            $rules['password'] = ['required', 'string', 'min:8'];
            $rules['section_id'] = ['nullable', 'exists:sections,id'];
        } else {
            $rules['password'] = ['required', 'confirmed', Rules\Password::defaults()];
        }

        $request->validate($rules);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'department_id' => $request->department_id,
            'major_id' => $request->major_id,
            'gender' => $request->gender,
            'phone' => $request->phone,
        ]);

        if ($request->role === 'student' && $request->section_id) {
            $academicYear = AcademicYear::where('is_active', true)->first();

            StudentEnrollment::create([
                'student_id' => $user->id,
                'section_id' => $request->section_id,
                'academic_year_id' => $academicYear?->id,
                'status' => 'active',
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
