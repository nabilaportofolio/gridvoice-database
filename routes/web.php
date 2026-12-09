
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DatabaseController;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::view('/frontend-test', 'frontend-test');


Route::view('/login', 'auth.login')->name('login');

Route::post('/login', function (Request $request) {

    $credentials = $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect('/dashboard-preview');
    }

    return back()->with('error', 'Username atau password salah.');
});


Route::view('/register', 'auth.register')->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');


Route::view('/forgot-password', 'auth.forgot-password')
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');


Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', [
        'token' => $token,
        'email' => request()->query('email'),
    ]);
})->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->name('password.update');


Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
});


Route::redirect('/login-preview', '/login');

Route::view('/dashboard-preview', 'dashboard.index')
    ->middleware('auth');


Route::get('/database', [DatabaseController::class, 'index'])
    ->name('database.index')
    ->middleware('auth');


Route::view('/profile-preview', 'profile.index')
    ->name('profile.preview')
    ->middleware('auth');
