<?php
use Illuminate\Support\Facades\Route;
Route::middleware('auth:admin')->group(function () {
Route::get('/', 'AdminController@dashboard')->name('index');
//Route::get('/', 'AdminController@dashboard')->name('index');
Route::get('/home', 'AdminController@dashboard');
Route::get('/dashboard', 'AdminController@dashboard');

Route::get('profile', 'AdminController@profile')->name('profile');
Route::post('profile', 'AdminController@profile_update')->name('profile.update');

Route::get('password', 'AdminController@password')->name('password');
Route::post('password', 'AdminController@password_update')->name('password.update');



Route::get('job/application/{application}', 'Resource\JobResource@show_application')->name('application.show');
Route::get('job/application/{application}/resume', 'Resource\JobResource@download_resume')->name('application.resume');
Route::get('job/application', 'Resource\JobResource@job_application')->name('job.application');
Route::resource('job', 'Resource\JobResource');

Route::resource('category', 'Resource\CategoryResource');

Route::resource('user', 'Resource\UserResource');


Route::get('setting', 'Resource\SettingResource@index')->name('setting.index');

Route::post('setting', 'Resource\SettingResource@update')->name('setting.update');


Route::resource('inquiry', 'Resource\InquiryResource');
});
