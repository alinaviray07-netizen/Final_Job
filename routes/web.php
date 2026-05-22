<?php

use App\Models\Job;
use App\Models\ListJobs;
use Illuminate\Support\Facades\Route;

$links = [
    ['url'=>'/','label'=>'Home'],
    ['url'=>'/about','label'=>'About'],
    ['url'=>'/contact','label'=>'Contact'],
    ['url'=>'/services','label'=>'Services'],
    ['url'=>'/jobs','label'=>'Jobs'],
];

Route::get('/', function () use ($links) {
    return view('home', ['links' => $links]);
});

Route::get('/about', function () use ($links) {
    return view('about', ['links' => $links]);
});

Route::get('/contact', function () use ($links) {
    return view('contact', ['links' => $links]);
});

Route::get('/services', function () use ($links) {
    return view('services', ['links' => $links]);
});

Route::get('/jobs', function () use ($links) {
    return view('jobs', [
        'links' => $links,
        'jobs' => ListJobs::all()
    ]);
});

Route::get('/jobs/{id}', function ($id) use ($links) {

    $job = ListJobs::find($id);

    if (!$job) {
        abort(404);
    }

    return view('jobs', [ 
        'links' => $links,
        'job' => $job
    ]);
});