<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return response()->json([
        'status' => true,
        'message' => 'Server sudah berjalan',
    ], 200);
});

// PART 4
Route::get('/api/student', [StudentController::class, 'index']);
Route::get('/api/student/{id}', [StudentController::class, 'show'])->name("show.student");
Route::put('/api/student/update/{id}', [StudentController::class, 'update'])->name("update.student");
Route::delete('/api/student/delete/{id}', [StudentController::class, 'destroy'])->name("destroy.student");
Route::post('/api/student/store', [StudentController::class, 'store'])->name("store.student");
