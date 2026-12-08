<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::view('/frontend-test', 'frontend-test');

Route::view('/login', 'auth.login')->name('login');

Route::redirect('/login-preview', '/login');

Route::view('/dashboard-preview', 'dashboard.index');

Route::view('/profile-preview', 'profile.index')
    ->name('profile.preview');

if (app()->environment('local')) {
    Route::view('/users-preview', 'users.index')
        ->name('users.preview');
}