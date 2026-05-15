<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\TeacherProfileController;
use App\Http\Controllers\UserController;
use App\Models\Major;
use App\Models\Section;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('register');
});

Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/get-majors/{departmentId}', function ($departmentId) {
        $majors = Major::where('department_id', $departmentId)->get();

        return response()->json($majors);
    });

    Route::get('/get-sections/{classId}', function ($classId) {
        $sections = Section::where('class_id', $classId)->get();

        return response()->json($sections);
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])->name('teacher.dashboard');
    Route::get('/teacher/sections/{section}', [TeacherDashboardController::class, 'myClass'])->name('teacher.my-class');
    Route::post('/teacher/sections/{section}/attendance', [TeacherDashboardController::class, 'markAttendance'])->name('teacher.mark-attendance');
    Route::post('/teacher/sections/{section}/marks', [TeacherDashboardController::class, 'saveMarks'])->name('teacher.save-marks');
    Route::get('/teacher/sections/{section}/export/students', [TeacherDashboardController::class, 'exportStudents'])->name('teacher.export-students');
    Route::get('/teacher/sections/{section}/export/attendance', [TeacherDashboardController::class, 'exportAttendance'])->name('teacher.export-attendance');
    Route::get('/teacher/sections/{section}/export/marks', [TeacherDashboardController::class, 'exportMarks'])->name('teacher.export-marks');

    Route::get('/teacher/profile', [TeacherProfileController::class, 'index'])->name('teacher.profile');
    Route::post('/teacher/profile/update', [TeacherProfileController::class, 'updateProfile'])->name('teacher.profile.update');
    Route::post('/teacher/assign-subject', [TeacherProfileController::class, 'assignSubject'])->name('teacher.assign-subject');
    Route::delete('/teacher/assignment/{assignment}', [TeacherProfileController::class, 'removeAssignment'])->name('teacher.assignment.remove');
    Route::get('/teacher/get-sections/{classId}', [TeacherProfileController::class, 'getSections']);
    Route::get('/teacher/get-subjects/{classId}', [TeacherProfileController::class, 'getSubjects']);

    Route::resource('academic-years', AcademicYearController::class);
    Route::get('/academic-years/{academicYear}/set-active', [AcademicYearController::class, 'setActive'])->name('academic-years.setActive');

    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::post('/classes', [ClassController::class, 'storeClass'])->name('classes.store');
    Route::put('/classes/{clazz}', [ClassController::class, 'updateClass'])->name('classes.update');
    Route::delete('/classes/{clazz}', [ClassController::class, 'destroyClass'])->name('classes.destroy');
    Route::get('/classes/get-students', [ClassController::class, 'getStudents'])->name('classes.get-students');
    Route::post('/classes/sections/{section}/enroll', [ClassController::class, 'enrollStudent'])->name('classes.enroll');
    Route::post('/classes/sections/{section}/bulk-enroll', [ClassController::class, 'bulkEnroll'])->name('classes.bulk-enroll');
    Route::delete('/classes/sections/{section}/unenroll', [ClassController::class, 'unenrollStudent'])->name('classes.unenroll');

    Route::get('/sections', [ClassController::class, 'sectionsIndex'])->name('sections.index');
    Route::post('/sections', [ClassController::class, 'storeSection'])->name('sections.store');
    Route::put('/sections/{section}', [ClassController::class, 'updateSection'])->name('sections.update');
    Route::delete('/sections/{section}', [ClassController::class, 'destroySection'])->name('sections.destroy');

    Route::get('/subjects', [ClassController::class, 'subjectsIndex'])->name('subjects.index');
    Route::post('/subjects', [ClassController::class, 'storeSubject'])->name('subjects.store');
    Route::put('/subjects/{subject}', [ClassController::class, 'updateSubject'])->name('subjects.update');
    Route::delete('/subjects/{subject}', [ClassController::class, 'destroySubject'])->name('subjects.destroy');

    Route::resource('teachers', TeacherController::class);

    Route::resource('students', StudentController::class);
    Route::get('/students/get-majors/{departmentId}', [StudentController::class, 'getMajors']);
    Route::get('/students/get-sections/{classId}', [StudentController::class, 'getSections']);
    Route::post('/students/{student}/enroll', [StudentController::class, 'enroll'])->name('students.enroll');
    Route::delete('/students/{student}/unenroll', [StudentController::class, 'unenroll'])->name('students.unenroll');

    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'mark'])->name('attendance.mark');
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
    Route::get('/my-attendance', [AttendanceController::class, 'myAttendance'])->name('attendance.my');

    Route::resource('exams', ExamController::class);
    Route::get('/exams/{exam}/schedule', [ExamController::class, 'schedule'])->name('exams.schedule');
    Route::post('/exams/{exam}/schedule', [ExamController::class, 'storeSchedule'])->name('exams.schedule.store');
    Route::get('/exams/{exam}/marks', [ExamController::class, 'marks'])->name('exams.marks');
    Route::post('/exams/{exam}/marks', [ExamController::class, 'storeMarks'])->name('exams.marks.store');
    Route::get('/my-marks', [ExamController::class, 'myMarks'])->name('exams.my-marks');
    Route::get('/report-card', [ExamController::class, 'reportCard'])->name('exams.report-card');

    Route::get('/fees/categories', [FeeController::class, 'categories'])->name('fees.categories');
    Route::post('/fees/categories', [FeeController::class, 'storeCategory'])->name('fees.categories.store');
    Route::put('/fees/categories/{category}', [FeeController::class, 'updateCategory'])->name('fees.categories.update');
    Route::delete('/fees/categories/{category}', [FeeController::class, 'destroyCategory'])->name('fees.categories.destroy');

    Route::get('/fees/structures', [FeeController::class, 'structures'])->name('fees.structures');
    Route::post('/fees/structures', [FeeController::class, 'storeStructure'])->name('fees.structures.store');
    Route::put('/fees/structures/{structure}', [FeeController::class, 'updateStructure'])->name('fees.structures.update');
    Route::delete('/fees/structures/{structure}', [FeeController::class, 'destroyStructure'])->name('fees.structures.destroy');

    Route::get('/fees/invoices', [FeeController::class, 'invoices'])->name('fees.invoices');
    Route::get('/fees/invoices/create', [FeeController::class, 'createInvoice'])->name('fees.invoices.create');
    Route::post('/fees/invoices', [FeeController::class, 'storeInvoice'])->name('fees.invoices.store');
    Route::get('/fees/get-sections/{classId}', [FeeController::class, 'getSections'])->name('fees.get-sections');
    Route::post('/fees/invoices/{invoice}/pay', [FeeController::class, 'payInvoice'])->name('fees.invoices.pay');
    Route::get('/fees/invoices/{invoice}/print', [FeeController::class, 'invoicePrint'])->name('fees.invoices.print');
    Route::get('/my-fees', [FeeController::class, 'myFees'])->name('fees.my-fees');

    Route::resource('notices', NoticeController::class);

    Route::resource('users', UserController::class);
    Route::post('/users/link-parent', [UserController::class, 'linkParent'])->name('users.link-parent');
    Route::post('/users/unlink-parent', [UserController::class, 'unlinkParent'])->name('users.unlink-parent');

    Route::get('/my-profile', [UserController::class, 'profile'])->name('my-profile');
    Route::post('/my-profile', [UserController::class, 'updateProfile'])->name('my-profile.update');
    Route::get('/my-profile/show', function () {
        return view('profile.show');
    })->name('my-profile.show');

    // New University Features
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/settings/remove-logo', [SettingsController::class, 'removeLogo'])->name('settings.remove-logo');

    Route::resource('departments', DepartmentController::class);

    Route::get('departments/{department}/classes', [DepartmentController::class, 'classList'])
        ->name('departments.classes');
    Route::get('departments/{department}/sections/{section}', [DepartmentController::class, 'classDetails'])
        ->name('departments.class-details');
    Route::get('departments/{department}/sections/{section}/roster', [DepartmentController::class, 'classRoster'])
        ->name('departments.class-roster');
    Route::get('departments/{department}/sections/{section}/attendance', [DepartmentController::class, 'classAttendance'])
        ->name('departments.class-attendance');
    Route::get('departments/{department}/sections/{section}/grades', [DepartmentController::class, 'classGrades'])
        ->name('departments.class-grades');
    Route::get('departments/{department}/sections/{section}/absences', [DepartmentController::class, 'classAbsences'])
        ->name('departments.class-absences');

    Route::resource('majors', MajorController::class);
    Route::resource('events', EventController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile-settings.edit');
    Route::patch('/profile/edit', [ProfileController::class, 'update'])->name('profile-settings.update');
    Route::delete('/profile/edit', [ProfileController::class, 'destroy'])->name('profile-settings.destroy');
});

require __DIR__.'/auth.php';
