<?php

use Illuminate\Support\Facades\Route;
use App\Models\job;


Route::get('/', function () {
    return view('home');
});

//index
Route::get('/jobs', function () {
    $jobs = Job::with('employer')->latest()->simplePaginate(3);

    return view('jobs.index', [
        'jobs' => $jobs,
    ]);
});

//create
Route::get('jobs/create', function () {
    return view('jobs.create');
});

//show
Route::get('/job/{id}', function ($id) {

    $job = job::find($id);


    return view('jobs.show', [
        'job' => $job,
    ]);
});

//add
Route::post('jobs', function () {
    request()->validate([
        'title' => ['required', 'min:3'],
        'salary' => ['required']
    ]);

    Job::create([
        'title' => request('title'),
        'salary' => request('salary'),
        'employer_id' => 1,
    ]);

    return redirect('/jobs');
});

//edit
Route::get('/job/{id}/edit', function ($id) {

    $job = job::find($id);


    return view('jobs.edit', [
        'job' => $job,
    ]);
});

//update
Route::patch('/jobs/{id}', function ($id) {
    //validate
    request()->validate([
        'title' => ['required', 'min:3'],
        'salary' => ['required']
    ]);

    //authorize

    //and presist
    $job = Job::findOrFail($id);

    // $job->title = request('title');
    // $job->salary = request('salary');
    // $job->save();

    $job->update([
        'title' => request('title'),
        'salary' => request('salary'),
    ]);

    //redirect
    return redirect('job/' . $job->id);
});

//destroy
Route::delete('/job/{id}', function ($id) {
    $job = Job::findOrFail($id);

    $job->delete();

    return redirect('/jobs');
});

Route::get('/contact', function () {
    return view('contact');
});
