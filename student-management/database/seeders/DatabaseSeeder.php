<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Clazz;
use App\Models\Section;
use App\Models\Subject;
use App\Models\StudentEnrollment;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\FeeCategory;
use App\Models\FeeStructure;
use App\Models\FeeInvoice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AcademicYearSeeder::class,
            ClassSeeder::class,
            StudentSeeder::class,
            AttendanceSeeder::class,
            ExamSeeder::class,
            NoticeSeeder::class,
            FeeSeeder::class,
        ]);
    }
}

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@school.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '1234567890',
            'address' => 'Admin Address',
        ]);

    }
}

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::create([
            'name' => '2025-2026',
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
        ]);

        AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'is_active' => false,
        ]);
    }
}

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = User::where('role', 'teacher')->get();
        $year = AcademicYear::where('is_active', true)->first();

        $class10 = Clazz::create(['name' => 'Class 10', 'numeric_name' => '10', 'academic_year_id' => $year->id]);
        $class9 = Clazz::create(['name' => 'Class 9', 'numeric_name' => '9', 'academic_year_id' => $year->id]);

        $sectionA10 = Section::create(['name' => 'Section A', 'class_id' => $class10->id, 'teacher_id' => $teachers->first()->id]);
        $sectionB10 = Section::create(['name' => 'Section B', 'class_id' => $class10->id, 'teacher_id' => $teachers->last()->id]);
        $sectionA9 = Section::create(['name' => 'Section A', 'class_id' => $class9->id, 'teacher_id' => $teachers->first()->id]);

        Subject::create(['name' => 'Mathematics', 'code' => 'MATH', 'class_id' => $class10->id, 'teacher_id' => $teachers->first()->id, 'full_mark' => 100, 'pass_mark' => 33]);
        Subject::create(['name' => 'English', 'code' => 'ENG', 'class_id' => $class10->id, 'teacher_id' => $teachers->last()->id, 'full_mark' => 100, 'pass_mark' => 33]);
        Subject::create(['name' => 'Science', 'code' => 'SCI', 'class_id' => $class10->id, 'teacher_id' => $teachers->first()->id, 'full_mark' => 100, 'pass_mark' => 33]);
        Subject::create(['name' => 'Mathematics', 'code' => 'MATH9', 'class_id' => $class9->id, 'teacher_id' => $teachers->first()->id, 'full_mark' => 100, 'pass_mark' => 33]);
        Subject::create(['name' => 'English', 'code' => 'ENG9', 'class_id' => $class9->id, 'teacher_id' => $teachers->last()->id, 'full_mark' => 100, 'pass_mark' => 33]);
    }
}

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::where('is_active', true)->first();
        $sections = Section::all();

        for ($i = 1; $i <= 20; $i++) {
            $student = User::create([
                'name' => "Student $i",
                'email' => "student$i@school.test",
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => "12345678" . str_pad($i, 2, '0', STR_PAD_LEFT),
                'gender' => $i % 2 == 0 ? 'male' : 'female',
                'date_of_birth' => '2010-01-01',
                'address' => "Address $i",
            ]);

            $section = $sections->random();

            StudentEnrollment::create([
                'user_id' => $student->id,
                'section_id' => $section->id,
                'academic_year_id' => $year->id,
                'student_id' => 'STU-' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'enrollment_date' => Carbon::today(),
                'status' => 'active',
            ]);
        }
    }
}

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $enrollments = StudentEnrollment::with('section')->get();

        foreach ($enrollments as $enrollment) {
            Attendance::create([
                'student_id' => $enrollment->user_id,
                'section_id' => $enrollment->section_id,
                'date' => Carbon::today(),
                'status' => ['present', 'present', 'present', 'absent', 'late'][array_rand(['present', 'present', 'present', 'absent', 'late'])],
                'marked_by' => 1,
            ]);
        }
    }
}

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::where('is_active', true)->first();
        $subjects = Subject::all();

        $exam = Exam::create([
            'name' => 'Mid Term Exam',
            'academic_year_id' => $year->id,
            'start_date' => Carbon::today()->subDays(7),
            'end_date' => Carbon::today()->addDays(7),
            'description' => 'Mid term examination',
        ]);

        foreach ($subjects as $subject) {
            $class = Clazz::find($subject->class_id);
            $section = $class ? Section::where('class_id', $class->id)->first() : null;
            if (!$section) continue;
            $students = User::where('role', 'student')
                ->whereHas('studentEnrollments', function($q) use ($section) {
                    $q->where('section_id', $section->id);
                })->get();

            foreach ($students as $student) {
                Mark::create([
                    'student_id' => $student->id,
                    'exam_id' => $exam->id,
                    'subject_id' => $subject->id,
                    'marks_obtained' => rand(50, 95),
                    'entered_by' => 1,
                ]);
            }
        }
    }
}

class NoticeSeeder extends Seeder
{
    public function run(): void
    {
        Notice::create([
            'title' => 'School Reopening',
            'content' => 'School will reopen on Monday. All students are requested to bring their books and uniforms.',
            'posted_by' => 1,
            'publish_to' => 'all',
            'publish_date' => Carbon::today(),
            'is_active' => true,
        ]);

        Notice::create([
            'title' => 'Exam Schedule',
            'content' => 'Mid term exams will start from next week. Prepare well.',
            'posted_by' => 1,
            'publish_to' => 'students',
            'publish_date' => Carbon::today(),
            'is_active' => true,
        ]);
    }
}

class FeeSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::where('is_active', true)->first();
        $classes = Clazz::all();

        FeeCategory::create(['name' => 'Tuition Fee', 'description' => 'Monthly tuition fee']);
        FeeCategory::create(['name' => 'Admission Fee', 'description' => 'One time admission fee']);
        FeeCategory::create(['name' => 'Exam Fee', 'description' => 'Exam fee per term']);

        foreach ($classes as $class) {
            FeeStructure::create([
                'fee_category_id' => 1,
                'class_id' => $class->id,
                'amount' => $class->numeric_name * 1000,
                'type' => 'monthly',
                'academic_year_id' => $year->id,
            ]);

            FeeStructure::create([
                'fee_category_id' => 2,
                'class_id' => $class->id,
                'amount' => 5000,
                'type' => 'one-time',
                'academic_year_id' => $year->id,
            ]);
        }

        $students = User::where('role', 'student')->limit(10)->get();
        $structures = FeeStructure::all();

        foreach ($students as $student) {
            $structure = $structures->random();
            FeeInvoice::create([
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'student_id' => $student->id,
                'fee_structure_id' => $structure->id,
                'amount' => $structure->amount,
                'paid_amount' => 0,
                'status' => 'pending',
                'due_date' => Carbon::today()->addDays(30),
                'academic_year_id' => $year->id,
            ]);
        }
    }
}