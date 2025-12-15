<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProyectoController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/check-email-verified', function (Request $request) {
    return response()->json([
        'user' => $request->attributes->get('jwt')->email ?? null,
        'verified' => $request->attributes->get('jwt') ? User::find($request->attributes->get('jwt')->sub)->hasVerifiedEmail() : false
    ]);
})->middleware('jwt')->name('check-email-verified');

// Rutas protegidas con JWT
Route::middleware('jwt')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::apiResource('proyectos', ProyectoController::class)->except([
        'create','edit',
    ]);
});