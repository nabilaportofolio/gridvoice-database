
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('auth.login');
});

Route::view('/frontend-test', 'frontend-test');

Route::view('/login', 'auth.login')->name('login');

Route::post('/login', function (Request $request) {
    if (
        $request->username === 'novita' &&
        $request->password === '123456'
    ) {
        return redirect('/dashboard-preview');
    }

    return back()->with('error', 'Username atau password salah.');
});

Route::redirect('/login-preview', '/login');

Route::view('/dashboard-preview', 'dashboard.index');

Route::view('/profile-preview', 'profile.index')->name('profile.preview');