<?php

use App\Http\Controllers\api\EnquiryController;
use App\Http\Controllers\api\OrderController;
use App\Http\Controllers\api\RazorpayController;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\api\AddressController;
use App\Http\Controllers\api\CartController;
use App\Http\Controllers\api\CategoryController;
use App\Http\Controllers\api\EmailVerificationController;
use App\Http\Controllers\api\ProductController;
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

    Route::post('/auth/login', [AuthController::class, 'login']);
    //Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::post('/register', [AuthController::class, 'register']);


    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
    });
    // routes/web.php


    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect(config('app.frontend_url', 'http://localhost:5173').'/email-verified?success=1');
    })->middleware(['signed'])->name('verification.verify');


    // Verify from email link
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed'])
        ->name('verification.verify');

// Resend (must be authenticated)
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware(['auth:sanctum','throttle:6,1'])
        ->name('verification.send');
    //Route::apiResource('categories', CategoryController::class);
    //Route::apiResource('products', ProductController::class);

    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('products', [ProductController::class, 'index']);

    Route::get('categories/{slug}', [CategoryController::class, 'showBySlug']);
    Route::get('categories/{slug}/products', [ProductController::class, 'getByCategory']);

    Route::get('products/best-seller', [ProductController::class, 'getBestSellingProducts']);
    Route::get('products/{slug}', [ProductController::class, 'showBySlug']);



    Route::middleware('auth:sanctum')->group(function () {
        Route::get   ('/cart',                [CartController::class, 'show']);
        Route::post  ('/cart/items',          [CartController::class, 'addItem']);
        Route::patch ('/cart/items/{product}',[CartController::class, 'updateItem']); // product id
        Route::delete('/cart/items/{product}',[CartController::class, 'removeItem']);
        Route::delete('/cart',                [CartController::class, 'clear']);
        Route::post  ('/cart/merge',          [CartController::class, 'merge']);      // guest->user merge
    });


    Route::middleware('auth:sanctum')->group(function () {
        Route::get('addresses',        [AddressController::class, 'index']);
        Route::post('addresses',       [AddressController::class, 'store']);
        Route::put('addresses/{addr}', [AddressController::class, 'update']);
        Route::delete('addresses/{addr}', [AddressController::class, 'destroy']);
        Route::post('addresses/{addr}/default', [AddressController::class, 'setDefault']);
    });

    // Orders
    Route::post('/orders', [OrderController::class, 'store']);

    Route::post('/enquiries', [EnquiryController::class, 'store'])->middleware('throttle:20,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/payments/razorpay/order',  [RazorpayController::class, 'createOrder']);
        Route::post('/payments/razorpay/verify', [RazorpayController::class, 'verify']);
    });
    Route::post('/webhooks/razorpay', [RazorpayController::class, 'webhook']); // optional
});
