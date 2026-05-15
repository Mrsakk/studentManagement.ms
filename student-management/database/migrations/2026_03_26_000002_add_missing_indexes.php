<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function addIndexIfNotExists(Blueprint $table, string $column, string $tableName): void
    {
        $indexName = $tableName.'_'.$column.'_index';

        $exists = DB::select("SHOW INDEX FROM {$tableName} WHERE Key_name = ?", [$indexName]);

        if (empty($exists)) {
            $table->index($column);
        }
    }

    public function up(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $this->addIndexIfNotExists($table, 'department_id', 'classes');
            $this->addIndexIfNotExists($table, 'major_id', 'classes');
            $this->addIndexIfNotExists($table, 'academic_year_id', 'classes');
        });

        Schema::table('subjects', function (Blueprint $table) {
            $this->addIndexIfNotExists($table, 'class_id', 'subjects');
            $this->addIndexIfNotExists($table, 'teacher_id', 'subjects');
        });

        Schema::table('sections', function (Blueprint $table) {
            $this->addIndexIfNotExists($table, 'class_id', 'sections');
            $this->addIndexIfNotExists($table, 'teacher_id', 'sections');
        });

        Schema::table('student_enrollments', function (Blueprint $table) {
            $this->addIndexIfNotExists($table, 'user_id', 'student_enrollments');
            $this->addIndexIfNotExists($table, 'section_id', 'student_enrollments');
            $this->addIndexIfNotExists($table, 'academic_year_id', 'student_enrollments');
            $this->addIndexIfNotExists($table, 'student_id', 'student_enrollments');
        });

        Schema::table('users', function (Blueprint $table) {
            $this->addIndexIfNotExists($table, 'department_id', 'users');
            $this->addIndexIfNotExists($table, 'major_id', 'users');
            $this->addIndexIfNotExists($table, 'role', 'users');
        });

        Schema::table('marks', function (Blueprint $table) {
            $this->addIndexIfNotExists($table, 'student_id', 'marks');
            $this->addIndexIfNotExists($table, 'subject_id', 'marks');
            $this->addIndexIfNotExists($table, 'exam_id', 'marks');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $this->addIndexIfNotExists($table, 'student_id', 'attendances');
            $this->addIndexIfNotExists($table, 'section_id', 'attendances');
            $this->addIndexIfNotExists($table, 'date', 'attendances');
        });

        Schema::table('fee_structures', function (Blueprint $table) {
            $this->addIndexIfNotExists($table, 'class_id', 'fee_structures');
            $this->addIndexIfNotExists($table, 'fee_category_id', 'fee_structures');
        });

        Schema::table('fee_invoices', function (Blueprint $table) {
            $this->addIndexIfNotExists($table, 'student_id', 'fee_invoices');
            $this->addIndexIfNotExists($table, 'academic_year_id', 'fee_invoices');
        });

        Schema::table('fee_payments', function (Blueprint $table) {
            $this->addIndexIfNotExists($table, 'fee_invoice_id', 'fee_payments');
        });
    }

    public function down(): void {}
};
