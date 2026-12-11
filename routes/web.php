<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
//Auth::routes();
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::get('/employer/{id}', 'HomeController@employer_details')->name('employer.show');
	
Route::get('/jobs', 'HomeController@jobs')->name('jobs');
Route::get('/jobs/{slug}', 'HomeController@job_details')->name('jobs.show');
Route::get('/', 'HomeController@home')->name('home');

Route::post('/contact', 'HomeController@contactStore')->name('contact');
Route::get('/contact', 'HomeController@contact')->name('contact');

Route::get('/about', 'HomeController@about')->name('about');
Route::get('/terms-conditions', 'HomeController@terms_conditions')->name('terms-conditions');
Route::get('/privacy-policy', 'HomeController@privacy_policy')->name('privacy-policy');

Route::group(['prefix' => 'user', 'as' => 'user.'], function () {
  Route::get('/', 'UserAuth\LoginController@showLoginForm')->name('login');
  Route::get('/login', 'UserAuth\LoginController@showLoginForm')->name('login');
  Route::post('/login', 'UserAuth\LoginController@login');
  Route::post('/logout', 'UserAuth\LoginController@logout')->name('logout');

  Route::get('/register', 'UserAuth\RegisterController@showRegistrationForm')->name('register');
  Route::post('/register', 'UserAuth\RegisterController@register');

  Route::post('/password/email', 'UserAuth\ForgotPasswordController@sendResetLinkEmail')->name('password.request');
  Route::post('/password/reset', 'UserAuth\ResetPasswordController@reset')->name('password.email');
  Route::get('/password/reset', 'UserAuth\ForgotPasswordController@showLinkRequestForm')->name('password.reset');
  Route::get('/password/reset/{token}', 'UserAuth\ResetPasswordController@showResetForm');
});


Route::group(['prefix' => 'admin'], function () {
  Route::get('/', 'AdminAuth\LoginController@showLoginForm')->name('login');
  Route::get('/login', 'AdminAuth\LoginController@showLoginForm')->name('login');
  Route::post('/login', 'AdminAuth\LoginController@login');
  Route::post('/logout', 'AdminAuth\LoginController@logout')->name('logout');

  Route::get('/register', 'AdminAuth\RegisterController@showRegistrationForm')->name('register');
  Route::post('/register', 'AdminAuth\RegisterController@register');

  Route::post('/password/email', 'AdminAuth\ForgotPasswordController@sendResetLinkEmail')->name('password.request');
  Route::post('/password/reset', 'AdminAuth\ResetPasswordController@reset')->name('password.email');
  Route::get('/password/reset', 'AdminAuth\ForgotPasswordController@showLinkRequestForm')->name('password.reset');
  Route::get('/password/reset/{token}', 'AdminAuth\ResetPasswordController@showResetForm');
});
