<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;



Route::get('/', [BookingController::class, 'form']);
Route::get('/booking/form', [BookingController::class, 'form']);
Route::post('/bookings', [BookingController::class, 'store']);
Route::get('/bookings/{booking}', [BookingController::class, 'show']);
Route::put('/bookings/{booking}', [BookingController::class, 'update']);
Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);