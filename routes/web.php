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

Route::get('/jobs', [JobController::class, 'index']);
Route::get('jobs/create', [JobController::class, 'create']);
Route::get('/job/{job}', [JobController::class, 'show']);

Route::post('jobs', [JobController::class, 'store'])
    ->middleware('auth');

Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])
    ->middleware('auth')
    ->can('edit-job', 'job');;

Route::patch('/jobs/{job}', [JobController::class, 'update'])
    ->middleware('auth')
    ->can('edit-job', 'job');

Route::delete('/job/{job}', [JobController::class, 'destroy'])
    ->middleware('auth')
    ->can('edit', 'job');


Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::get('/login', [SessionController::class, 'create']);
Route::post('/login', [SessionController::class, 'store']);

Route::post('/logout', [SessionController::class, 'destroy']);

// Route::resource('job', JobController::class, [
//     'only' => 'index',
//     'except' => 'store'
// ]);


// Route::controller(JobController::class)->group(function () {
//     Route::get('/jobs', [JobController::class, 'index']);
//     Route::get('jobs/create', [JobController::class, 'create']);
//     Route::get('/job/{job}', [JobController::class,'show']);
//     Route::post('jobs', [JobController::class,'store']);
//     Route::get('/jobs/{job}/edit', JobController::class,['edit']);
//     Route::patch('/jobs/{job}', [JobController::class,'update']);
//     Route::delete('/job/{job}', [JobController::class,'destroy']);
// });