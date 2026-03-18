<?php

use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;

Route::get('/', [RoomController::class, 'index'])->name('welcome');
Route::get('/booking/{room}', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/success/{id}', [BookingController::class, 'success'])->name('booking.success');