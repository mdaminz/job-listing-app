<?php

use Illuminate\Support\Facades\Route;
use App\Models\job;

use App\Http\Controllers\SessionController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\JobController;


// Route::get('/', function () {
//     return view('home');
// });

Route::view('/', 'home');
Route::view('contact', 'contact');

Route::controller(JobController::class)->group(function () {
    Route::get('/jobs', 'index');
    Route::get('jobs/create', 'create');
    Route::get('/job/{job}', 'show');
    Route::post('jobs', 'store');
    Route::get('/jobs/{job}/edit', 'edit');
    Route::patch('/jobs/{job}', 'update');
    Route::delete('/job/{job}', 'destroy');
});

Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::get('/login', [SessionController::class, 'create']);
Route::post('/login', [SessionController::class, 'store']);

Route::post('/logout', [SessionController::class, 'destroy']);

// Route::resource('job', JobController::class, [
//     'only' => 'index',
//     'except' => 'store'
// ]);
