<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

/*
Route::get('/', function () {
    return view('welcome');
});
*/

Route::get('/courses', [CourseController::class, 'index']);

Route::get('/course/{id}', [CourseController::class, 'show']);

Route::post('/courses', [CourseController::class, 'store']);

Route::delete('/courses/{id}', [CourseController::class, 'destroy']);

Route::get('/students', [StudentController::class, 'index']);
Route::post('/students', [StudentController::class, 'store']);
Route::get('/students/{id}/edit', [StudentController::class, 'edit']);
Route::put('/students/{id}', [StudentController::class, 'update']);
Route::delete('/students/{id}', [StudentController::class, 'destroy']);



