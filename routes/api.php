<?php

use App\Http\Controllers\Api\OfferController as ApiOfferController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function () {
    return request()->user();
})->middleware('auth:sanctum');

Route::get('/offers', [ApiOfferController::class, 'index']);
