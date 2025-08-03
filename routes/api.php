<?php

use App\Http\Controllers\api\CategoryController;
use App\Http\Controllers\api\ProductController;
use App\Http\Controllers\auth\AuthController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {

    Route::middleware(['auth:sanctum', 'verified'])->group(function () {
        Route::get('/user/profile', function () {
            return auth()->user();
        });
    });


    /*
    // Send verification email manually (optional)
    Route::post('/email/verify-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return response()->json(['message' => 'Verification email sent.']);
    })->middleware(['auth:sanctum']);

    // Verify email from the link
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return response()->json(['message' => 'Email verified successfully.']);
    })->middleware(['auth:sanctum', 'signed'])->name('verification.verify');

    */


    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);



    //Route::apiResource('categories', CategoryController::class);
    //Route::apiResource('products', ProductController::class);

    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('products', [ProductController::class, 'index']);

    Route::get('categories/{slug}', [CategoryController::class, 'showBySlug']);
    Route::get('categories/{slug}/products', [ProductController::class, 'getByCategory']);

    Route::get('products/best-seller', [ProductController::class, 'getBestSellingProducts']);
    Route::get('products/{slug}', [ProductController::class, 'showBySlug']);
});
