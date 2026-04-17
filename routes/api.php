<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\ClassroomController;
use App\Http\Controllers\Api\SubjectController;

/*
|--------------------------------------------------------------------------
| API Routes - Bài 7: Full REST API
|--------------------------------------------------------------------------
|
| API Quản lý Sinh viên - CRUDL + Advanced queries
| Sử dụng Repository Pattern
|
*/

// ========== BÀI 7: API Routes ==========
Route::prefix('api')->group(function () {
    
    // ========== CLASSROOM API ==========
    Route::apiResource('classrooms', ClassroomController::class);
    Route::get('classrooms/{id}/students', [ClassroomController::class, 'getStudents']);

    // ========== SUBJECT API ==========
    Route::apiResource('subjects', SubjectController::class);
    Route::get('subjects/{id}/students', [SubjectController::class, 'getStudents']);

    // ========== STUDENT API ==========
    Route::apiResource('students', StudentController::class);
    
    // Advanced Queries - Bài 4
    Route::get('students/class/{classId}', [StudentController::class, 'getByClass']);
    Route::get('students/{id}/subjects', [StudentController::class, 'getRegisteredSubjects']);
    Route::get('students/statistics/by-class', [StudentController::class, 'countByClass']);
    Route::get('students-with-subject-count', [StudentController::class, 'getStudentsWithSubjectCount']);

    // Subject Registration
    Route::post('students/{id}/register-subject/{subjectId}', [StudentController::class, 'registerSubject']);
    Route::delete('students/{id}/subjects/{subjectId}', [StudentController::class, 'unregisterSubject']);
    Route::put('students/{id}/subjects/{subjectId}/score', [StudentController::class, 'updateSubjectScore']);

    // Scope - Bài 5
    Route::get('students/scope/active', [StudentController::class, 'getActiveStudents']);
});

// ========== Auth API (nếu cần) ==========
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
