<?php
use Illuminate\Support\Facades\Route;

Route::middleware('auth:employer')->group(function () {

Route::get('/', 'EmployerController@dashboard')->name('index');
Route::get('/dashboard', 'EmployerController@dashboard')->name('dashboard');
Route::get('/home', 'EmployerController@dashboard');

Route::get('profile', 'UserController@profile')->name('profile');
Route::post('profile', 'UserController@profile_update')->name('profile.update');

Route::get('password', 'UserController@password')->name('password');
Route::post('password', 'UserController@password_update')->name('password.update');

// Employer Dashboard
Route::get('employer/dashboard', 'EmployerController@dashboard')->name('employer.dashboard');

// Manage Jobs
Route::get('job', 'EmployerController@job')->name('job');
Route::get('job/create', 'EmployerController@createJob')->name('job.create');
Route::post('job/store', 'EmployerController@storeJob')->name('job.store');
Route::get('job/{id}/view', 'EmployerController@showJob')->name('job.show');
Route::get('job/{id}/edit', 'EmployerController@editJob')->name('job.edit');
Route::put('job/{id}/update', 'EmployerController@updateJob')->name('job.update');
Route::post('job/{id}/delete', 'EmployerController@deleteJob')->name('job.delete');

// Employer Applications
//Route::get('applications', 'EmployerController@applications')->name('applications');

Route::get('application', 'EmployerController@applications')->name('application');
Route::get('application/{id}', 'EmployerController@applicationShow')->name('application.show');
Route::PATCH('application/{id}/status', 'EmployerController@applicationStatus')->name('application.status');
Route::get('application/{id}/resume', 'EmployerController@applicationResume')->name('application.resume');
});

