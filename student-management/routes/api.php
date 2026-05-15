<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentApiController;
use App\Http\Controllers\Api\TeacherApiController;
use App\Http\Controllers\Api\AttendanceApiController;
use App\Http\Controllers\Api\ExamApiController;

Route::prefix('api')->group(function () {
    Route::apiResource('students', StudentApiController::class);
    Route::apiResource('teachers', TeacherApiController::class);
    Route::apiResource('attendance', AttendanceApiController::class);
    Route::apiResource('exams', ExamApiController::class);
    
    Route::post('/attendance/bulk', [AttendanceApiController::class, 'bulkStore'])->name('attendance.bulk');
    Route::get('/attendance/report', [AttendanceApiController::class, 'report'])->name('attendance.report');
    
    Route::get('/exams/{exam}/marks', [ExamApiController::class, 'marks'])->name('exams.marks');
    Route::post('/exams/marks', [ExamApiController::class, 'storeMark'])->name('exams.marks.store');
    Route::get('/students/{studentId}/marks', [ExamApiController::class, 'studentMarks'])->name('students.marks');
});