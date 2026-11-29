<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AcademyController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get(
    '/academy/{academy}/courses',
    [CourseController::class, 'academyCourses']
);

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function () {

    // Autenticación
    Route::post('/logout', [AuthController::class, 'logout']);

    // Gestión de academias
    Route::apiResource('academies', AcademyController::class);

    // Gestión de cursos
    Route::apiResource('courses', CourseController::class);

    // Gestión de estudiantes
    Route::apiResource('students', StudentController::class);

    // Consultar estudiantes de un curso
    Route::get(
        '/course/{course}/students',
        [CourseController::class, 'students']
    );

    //Gestión de las matrículas de los estudiantes
    Route::post('/course/{course}/students', [CourseController::class, 'enrollStudent']);
    Route::delete('/course/{course}/students/{student}', [CourseController::class, 'unenrollStudent']);
});
