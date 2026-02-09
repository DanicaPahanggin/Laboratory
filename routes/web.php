<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/test-dashboard', function () {
    return view('dashboard');
})->name('test.dashboard');

Route::get('/test-login/{email?}', function ($email = 'thompson.oleta@example.org') {
    $credentials = [
        'email' => $email,
        'password' => 'password'
    ];
    
    // Debug information
    $user = \App\Models\User::where('email', $email)->first();
    
    if (!$user) {
        return "User with email {$email} not found in database. Available emails: " . implode(', ', \App\Models\User::pluck('email')->toArray());
    }
    
    if (!$user->is_active) {
        return 'User is not active';
    }
    
    $passwordCheck = \Illuminate\Support\Facades\Hash::check('password', $user->password);
    
    if (!$passwordCheck) {
        return 'Password does not match.';
    }
    
    if (Auth::attempt($credentials)) {
        return 'Login successful!';
    } else {
        return 'Login failed despite all checks passing!';
    }
})->name('test.login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Layout Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/layouts/static', function () {
        return view('layouts.static');
    })->name('layouts.static');
    
    Route::get('/layouts/light', function () {
        return view('layouts.light');
    })->name('layouts.light');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
