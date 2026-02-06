<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClassController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\WebhookController;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/registration', [AuthController::class, 'registration']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group( function(){
    Route::get('/courses', [ClassController::class, 'courses']);
    Route::get('/courses/{course}', [ClassController::class, 'lessons']);
    Route::post('/courses/{course}/buy', [ClassController::class, 'payment']);
    Route::post('/payment-webhook', WebhookController::class);
    Route::post('/courses/{course}/buy', [ClassController::class, 'payment']);
    Route::get('/orders', [OrderController::class, 'list']);
    Route::get('/orders/{order}/cancel', [OrderController::class, 'cancel']);

});