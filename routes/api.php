<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

// The 'api' name prefix prevents these route names from clashing with the
// web route names (students.index, courses.store, ...) used by the website.
Route::apiResource('students', StudentController::class)->names('api.students');

Route::apiResource('courses', CourseController::class)->names('api.courses');
