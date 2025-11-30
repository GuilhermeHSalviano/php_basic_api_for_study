<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentsController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get( '/students', [StudentsController::class, 'getAllStudents']);
Route::post('/student', [StudentsController::class, 'createStudent']);