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

// PART 5
Route::get('/student', [Student2Controller::class, 'index']);
Route::get('/student/{id}', [Student2Controller::class, 'edit']);
Route::post('/student', [Student2Controller::class, 'store']);
Route::delete('student/{id}', [Student2Controller::class, 'destroy']);
