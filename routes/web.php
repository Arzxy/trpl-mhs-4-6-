<?php

use Illuminate\Support\Facades\Route;

//API
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\StudentController as Student2Controller;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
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

// PART 5
Route::get('/student', [Student2Controller::class, 'index']);
Route::get('/student/{id}', [Student2Controller::class, 'edit']);
Route::post('/student', [Student2Controller::class, 'store']);
Route::delete('student/{id}', [Student2Controller::class, 'destroy']);