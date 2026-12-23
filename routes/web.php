<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\UserManagementController;

// Home
Route::get('/', function () {
    return redirect()->route('login');
});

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

// Register ditutup: akun hanya dibuat admin lewat manajemen user.
// Route bernama 'register' dipertahankan sebagai redirect agar tautan
// di view login yang memakai route('register') tidak error 500.
// (/frontend-test juga dihapus dari file ini.)
Route::redirect('/register', '/login')->name('register');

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

    // Dashboard (Overview, data asli sejak fase 1)
    Route::get('/dashboard-preview', [DashboardController::class, 'index'])
        ->name('dashboard.preview');

    // Entry Data (fase 2: asli)
    Route::get('/entry-preview', [EntryController::class, 'index'])
        ->name('entry.preview');
    Route::post('/entry', [EntryController::class, 'store'])
        ->name('entry.store');
    Route::put('/entry/{id}', [EntryController::class, 'update'])
        ->whereNumber('id')->name('entry.update');
    Route::post('/entry/{id}/toggle-active', [EntryController::class, 'toggleActive'])
        ->whereNumber('id')->name('entry.toggle-active');
    Route::post('/entry/{id}/platform', [EntryController::class, 'savePlatform'])
        ->whereNumber('id')->name('entry.platform');
    Route::get('/entry/regions/{parentId}', [EntryController::class, 'regionChildren'])
        ->whereNumber('parentId')->name('entry.regions');

    // Database
    Route::get('/database', [DatabaseController::class, 'index'])
        ->name('database.index');

    // Profile (fase 3: asli)
    Route::get('/profile-preview', [ProfileController::class, 'index'])
        ->name('profile.preview');
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])
        ->name('profile.password');

    // Foto profil: disimpan privat di storage, hanya pemiliknya yang
    // bisa melihat (show selalu foto user login). Tanpa kolom DB,
    // migrasi, atau symlink storage.
    Route::get('/profile/photo', [ProfilePhotoController::class, 'show'])
        ->name('profile.photo');
    Route::post('/profile/photo', [ProfilePhotoController::class, 'update'])
        ->name('profile.photo.update');

    // User Management (fase 3: asli, tanpa bungkus environment local)
    Route::get('/users-preview', [UserManagementController::class, 'index'])
        ->name('users.preview');
    Route::get('/users/{user}/photo', [ProfilePhotoController::class, 'showUser'])
        ->whereNumber('user')->name('users.photo');
    Route::post('/users', [UserManagementController::class, 'store'])
        ->name('users.store');
    Route::put('/users/{user}', [UserManagementController::class, 'update'])
        ->name('users.update');
    Route::post('/users/{user}/toggle-active', [UserManagementController::class, 'toggleActive'])
        ->name('users.toggle-active');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
        ->name('users.destroy');

});
