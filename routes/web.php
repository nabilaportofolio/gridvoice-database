<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\DashboardController;

// Home
Route::get('/', function () {
    return redirect()->route('login');
});

Route::view('/frontend-test', 'frontend-test');

// Login
Route::view('/login', 'auth.login')
    ->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::attempt($credentials + ['is_active' => true])) {
        $request->session()->regenerate();

        return redirect('/dashboard-preview');
    }

    return back()->with(
        'error',
        'Username atau password salah.'
    );
});

// Register
Route::view('/register', 'auth.register')
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

// Forgot Password
Route::view('/forgot-password', 'auth.forgot-password')
    ->name('password.request');

Route::post(
    '/forgot-password',
    [ForgotPasswordController::class, 'sendResetLinkEmail']
)->name('password.email');

// Reset Password
Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', [
        'token' => $token,
        'email' => request()->query('email'),
    ]);
})->name('password.reset');

Route::post(
    '/reset-password',
    [ResetPasswordController::class, 'reset']
)->name('password.update');

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
});

// Login Preview
Route::redirect('/login-preview', '/login');

// Authenticated Pages
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard-preview', [DashboardController::class, 'index'])
        ->name('dashboard.preview');

    // Entry Data
    Route::view('/entry-preview', 'entry.index')
        ->name('entry.preview');

    // Database
    Route::get('/database', [DatabaseController::class, 'index'])
        ->name('database.index');

    // Profile
    Route::view('/profile-preview', 'profile.index')
        ->name('profile.preview');

    // User Management
    if (app()->environment('local')) {
        Route::view('/users-preview', 'users.index')
            ->name('users.preview');
    }

});
