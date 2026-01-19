<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/events',        [\App\Http\Controllers\Api\EventController::class, 'index']);
Route::get('/events/{id}',   [\App\Http\Controllers\Api\EventController::class, 'show']);

/*
|--------------------------------------------------------------------------
| API Versioning
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Authentication Routes
    |--------------------------------------------------------------------------
    | Public routes (NO auth required)
    */
    Route::prefix('auth')->group(function () {
        Route::post('/register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
        Route::post('/login',    [\App\Http\Controllers\Api\AuthController::class, 'login']);
        Route::post('/forgot-password', [\App\Http\Controllers\Api\AuthController::class, 'forgotPassword']);
        Route::post('/reset-password',  [\App\Http\Controllers\Api\AuthController::class, 'resetPassword']);
        Route::post('/refresh-token', [\App\Http\Controllers\Api\AuthController::class, 'refreshToken']);
        Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
    });


    /*
    |--------------------------------------------------------------------------
    | Protected Routes (Sanctum)
    |--------------------------------------------------------------------------


    */
    Route::middleware('auth:sanctum')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Auth Protected
        |--------------------------------------------------------------------------
        */
        Route::post('/auth/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
        Route::post('/auth/refresh-token', [\App\Http\Controllers\Api\AuthController::class, 'refreshToken']);
        Route::get('/me', fn (Request $request) => $request->user());


        Route::middleware('role:organizer')->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Event Management
            |--------------------------------------------------------------------------

            */
            Route::get('/events',        [\App\Http\Controllers\Api\EventController::class, 'index']);
            Route::get('/events/{id}',   [\App\Http\Controllers\Api\EventController::class, 'show']);
            Route::post('/events',       [\App\Http\Controllers\Api\EventController::class, 'store']);   // organizer
            Route::post('/events/{id}',   [\App\Http\Controllers\Api\EventController::class, 'update']);  // organizer
            Route::delete('/events/{id}',[\App\Http\Controllers\Api\EventController::class, 'destroy']); // organizer

            /*
            |--------------------------------------------------------------------------
            | Ticket Management
            |--------------------------------------------------------------------------
            */
            Route::post('/events/{event}/tickets', [\App\Http\Controllers\Api\TicketController::class, 'store']);
            Route::post('/tickets/{ticket}',        [\App\Http\Controllers\Api\TicketController::class, 'update']);
            Route::delete('/tickets/{ticket}',     [\App\Http\Controllers\Api\TicketController::class, 'destroy']);
        });


        Route::middleware('role:customer')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Booking Management
        |--------------------------------------------------------------------------
        */
        Route::post('/tickets/{ticket}/bookings', [\App\Http\Controllers\Api\BookingController::class, 'store'])->middleware('prevent.double.booking');;
        Route::get('/bookings',                   [\App\Http\Controllers\Api\BookingController::class, 'index']);
        Route::put('/bookings/{booking}/cancel',  [\App\Http\Controllers\Api\BookingController::class, 'cancel']);

        });


        /*
        |--------------------------------------------------------------------------
        | Payment Management (Mock)
        |--------------------------------------------------------------------------
        */
        Route::post('/bookings/{booking}/payment', [\App\Http\Controllers\Api\PaymentController::class, 'store']);
        Route::get('/payments/{payment}',          [\App\Http\Controllers\Api\PaymentController::class, 'show']);

        /*
        |--------------------------------------------------------------------------
        | Document Management System (DMS)
        |--------------------------------------------------------------------------
        */
        Route::apiResource('branch',        \App\Http\Controllers\Api\BranchController::class);
        Route::apiResource('department',    \App\Http\Controllers\Api\DepartmentController::class);
        Route::apiResource('folder',        \App\Http\Controllers\Api\FolderController::class);
        Route::apiResource('shelf',         \App\Http\Controllers\Api\ShelfController::class);
        Route::apiResource('document-type', \App\Http\Controllers\Api\DocumentTypeController::class);

        // Document Upload
        Route::post('/document', [\App\Http\Controllers\Api\DocumentController::class, 'store']);
    });

    /*
    |--------------------------------------------------------------------------
    | Cloudinary Webhook (NO Auth)
    |--------------------------------------------------------------------------
    */
    Route::post(
        '/document/upload/webhook',
        [\App\Http\Controllers\Api\DocumentController::class, 'uploadWebhook']
    );
});
