<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'home'])->name('home');
Route::middleware('auth')->controller(UserController::class)->group(function(){
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', 'logout')->name('logout');
});

Route::middleware(['guest'])->controller(UserController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'loginStore')->name('login.store');
    Route::get('/register','register')->name('register');
    Route::post('/register', 'registerStore')->name('register.store');
    Route::get('/forgot-password', 'forgotPass')->name('forgot.password');
    Route::post('/forgot-password', 'forgotPassStore')->name('forgot.password.store');
    Route::get('/verify-otp', 'verifyRegisterOtp')->name('verify.otp');
    Route::post('/verify-otp', 'verifyRegisterOtpStore')->name('verify.otp.store');
    Route::get('/forgot-otp', 'verifyForgotPassOtp')->name('forgot.otp');
    Route::post('/forgot-otp', 'verifyForgotPassOtpStore')->name('forgot.otp.store');
    Route::post('/resend-otp', 'resendOtp')->name('resend.otp');
    Route::get('/reset-pass', 'resetPass')->name('reset.password');
    Route::post('/reset-pass', 'resetPassStore')->name('reset.password.store');
});
