<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\VendorBookingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('contact',[ContactController::class,'contact'])->name('contact');

Route::post('vendor-booking',[VendorBookingController::class,'index'])->name('vendor-booking');