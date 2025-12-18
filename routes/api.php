<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use  App\Http\Controllers\AuthController;
use  App\Http\Controllers\VerificationController;
use  App\Http\Controllers\PasswordResetController;
use App\Http\Resources\UserResource;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
// Verify Email Route (Signed URL will point here)
Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
    ->name('verification.verify'); // Name is required for Laravel to generate the link

// 1. Request the link
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);

// 2. Reset the password
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.reset');

// (Optional) A fake route just so the email link we made in Step 2 doesn't 404
Route::get('/reset-password-test', function () {
    return response()->json(['message' => 'This is where the frontend form would be. Copy the token from the URL!']);
});


// Resend Email Route
Route::post('/email/resend', [VerificationController::class, 'resend']);


// 1. The Refresh Route (Protected by Sanctum, but needs specific ability)
Route::middleware(['auth:sanctum', 'ability:issue-access-token'])->post('/refresh-token', [AuthController::class, 'refreshToken']);


// PROTECTED ROUTE
Route::middleware(['auth:sanctum','ability:access-api'])->group(function () {

    Route::get('/user', function (Request $request) {
        return new UserResource($request->user());
    });

    // Add Logout here
    Route::post('/logout', [AuthController::class, 'logout']);
});
