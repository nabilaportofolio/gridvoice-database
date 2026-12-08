
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::view('/frontend-test', 'frontend-test');

Route::view('/login', 'auth.login')->name('login');

Route::redirect('/login-preview', '/login');

Route::view('/dashboard-preview', 'dashboard.index');

Route::view('/profile-preview', 'profile.index')->name('profile.preview');
Route::view('/entry-preview', 'entry.index')->name('entry.preview');
