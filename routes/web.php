<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProyectoController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('jwt')->name('logout');

// Route::get('/email/verify', function () {
Route::get('/email/verify', function () {
    $user = Auth::user();

    return view('auth.verify-email', [
        'email' => $user->email
    ]);
// })->middleware(['auth'])->name('verification.notice');
})->middleware(['auth', 'jwt'])->name('verification.notice');
// })->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
 
    return redirect('/proyectos');
})->middleware(['auth', 'signed', 'jwt'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {

    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1', 'jwt'])->name('verification.send');

Route::resource('proyectos', ProyectoController::class)->middleware(['auth', 'verified', 'jwt']);

// Route::middleware(['auth', 'auth.session'])->group(function () {
    // Route::resource('proyectos', ProyectoController::class);
// });

// // routes/web.php
// Route::get('/debug-token', function (Request $request) {
//     dd($request->attributes->get('jwt'));
// })
// ->middleware(['jwt']);

// Testing email preview route
// Route::get('/preview-email', function () {
//     $user = \App\Models\User::first();
    
//     // La notificación que Laravel usa para verificación de email
//     $notification = new \Illuminate\Auth\Notifications\VerifyEmail();
    
//     // Renderiza el email
//     return $notification->toMail($user)->render();
// });

// Password Implementation (TODO)
// Route::get('/forgot-password', function () {
//     return view('auth.forgot-password');
// })->middleware('guest')->name('password.request');

// Route::post('/forgot-password', function (Request $request) {
//     $request->validate(['email' => 'required|email']);
 
//     $status = Password::sendResetLink(
//         $request->only('email')
//     );
 
//     return $status === Password::RESET_LINK_SENT
//                 ? back()->with(['status' => __($status)])
//                 : back()->withErrors(['email' => __($status)]);
// })->middleware('guest')->name('password.email');

// Route::get('/reset-password/{token}', function (string $token) {
//     return view('auth.reset-password', ['token' => $token]);
// })->middleware('guest')->name('password.reset');
