
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::view('/frontend-test', 'frontend-test');

Route::view('/login', 'auth.login')->name('login');

Route::view('/register', 'auth.register')->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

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

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
});

Route::redirect('/login-preview', '/login');

Route::view('/dashboard-preview', 'dashboard.index')
    ->middleware('auth');

Route::view('/profile-preview', 'profile.index')
    ->name('profile.preview')
    ->middleware('auth');
