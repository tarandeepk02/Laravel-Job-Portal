<?php
use Illuminate\Support\Facades\Route;
Route::middleware('auth:web')->group(function () {
Route::get('/', 'UserController@dashboard')->name('index');
Route::get('/dashboard', 'UserController@dashboard');

Route::get('profile', 'UserController@profile')->name('profile');
Route::post('profile', 'UserController@profile_update')->name('profile.update');

Route::get('password', 'UserController@password')->name('password');
Route::post('password', 'UserController@password_update')->name('password.update');

Route::post('jobs/{id}/save', 'UserController@saveJob')->name('job.save');
Route::post('/jobs/{job}/apply', 'UserController@job_apply')->name('job.apply');

Route::get('application/{id}/resume', 'UserController@applicationResume')->name('application.resume');
Route::get('application/{id}', 'UserController@applicationShow')->name('application.show');
Route::get('application', 'UserController@applications')->name('application');


Route::get('saved-jobs', 'UserController@savedJobs')->name('saved.jobs');

Route::delete('saved-jobs/{id}', 'UserController@removeSavedJob')->name('saved.jobs.remove');
});