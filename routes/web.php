<?php

use App\Http\Controllers\QueryController;
use App\Http\Controllers\ExampleController;
use App\Http\Controllers\ExercisesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| 
| BÀI TẬP CHƯƠNG 4: QUẢN LÝ SINH VIÊN
| 
*/

// ========== TRANG CHỦ & LESSONS ==========
Route::get('/', [ExercisesController::class, 'home'])->name('home');
Route::get('/bai1', [ExercisesController::class, 'bai1'])->name('bai1');
Route::get('/bai2', [ExercisesController::class, 'bai2'])->name('bai2');
Route::get('/bai3', [ExercisesController::class, 'bai3'])->name('bai3');
Route::get('/bai4', [ExercisesController::class, 'bai4'])->name('bai4');
Route::get('/bai5', [ExercisesController::class, 'bai5'])->name('bai5');
Route::get('/bai6', [ExercisesController::class, 'bai6'])->name('bai6');
Route::get('/bai7', [ExercisesController::class, 'bai7'])->name('bai7');

// ========== BÀI 4: QUERY BUILDER & ELOQUENT ==========
Route::get('/test-queries', [QueryController::class, 'testAllQueries']);

// ========== TOÀN BỘ VÍ DỤ (Cũ - Giữ lại) ==========
Route::get('/examples/all', [ExampleController::class, 'showAll']);
Route::get('/examples/migrations', [ExampleController::class, 'showMigrations']);
Route::get('/examples/relationships', [ExampleController::class, 'showRelationships']);
Route::get('/examples/queries', [ExampleController::class, 'showQueries']);
Route::get('/examples/scopes', [ExampleController::class, 'showScopes']);
Route::get('/examples/repository', [ExampleController::class, 'showRepository']);
Route::get('/examples/api', [ExampleController::class, 'showApiDocumentation']);
