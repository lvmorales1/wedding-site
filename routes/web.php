<?php

use App\Http\Controllers\GiftController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/presentes/{goal}', [GiftController::class, 'show'])->name('gifts.show');
Route::post('/presentes/{goal}/pix', [GiftController::class, 'storePix'])->middleware('throttle:10,1')->name('gifts.pix');
Route::get('/contribuicoes/{donation}/pix', [GiftController::class, 'pix'])->middleware('signed')->name('donations.pix');
