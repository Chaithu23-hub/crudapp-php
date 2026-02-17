<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'index']);
Route::post('/add-student', [StudentController::class, 'store']);
Route::delete('/delete-student/{id}', [StudentController::class, 'delete']);
Route::get('/edit-student/{id}', [StudentController::class, 'edit']);
Route::post('/update-student/{id}', [StudentController::class, 'update']);