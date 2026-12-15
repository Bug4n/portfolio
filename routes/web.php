<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', PortfolioController::class);
Route::post('/contact', ContactMessageController::class)
    ->middleware('throttle:5,1')
    ->name('contact.store');
