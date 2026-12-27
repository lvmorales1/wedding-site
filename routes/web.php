<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GiftController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MercadoPagoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'wedding'])->name('home');
Route::get('/casamento.ics', [HomeController::class, 'calendar'])->name('calendar');
Route::get('/presentes', [HomeController::class, 'gifts'])->name('gifts');
Route::get('/dress-code', [HomeController::class, 'dressCode'])->name('dress-code');
Route::get('/presentes/{goal}', [GiftController::class, 'show'])->name('gifts.show');
Route::post('/presentes/{goal}/pix', [GiftController::class, 'storePix'])->middleware('throttle:10,1')->name('gifts.pix');
Route::get('/contribuicoes/{donation}/pix', [GiftController::class, 'pix'])->middleware('signed')->name('donations.pix');
Route::post('/presentes/{goal}/cartao', [MercadoPagoController::class, 'checkout'])->middleware('throttle:10,1')->name('mercadopago.checkout');
Route::get('/presentes/cartao/retorno', [MercadoPagoController::class, 'return'])->name('mercadopago.return');
Route::post('/webhooks/mercado-pago', [MercadoPagoController::class, 'webhook'])->name('mercadopago.webhook');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/entrar', [AdminController::class, 'login'])->name('login');
    Route::post('/entrar', [AdminController::class, 'authenticate'])->middleware('throttle:5,1');
    Route::post('/sair', [AdminController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/contribuicoes/{donation}/confirmar', [AdminController::class, 'confirm'])->name('donations.confirm');
        Route::post('/contribuicoes/{donation}/mural', [AdminController::class, 'toggleWall'])->name('donations.wall');
        Route::delete('/contribuicoes/{donation}', [AdminController::class, 'destroyDonation'])->name('donations.destroy');
        Route::get('/presentes', [AdminController::class, 'goals'])->name('goals.index');
        Route::post('/presentes', [AdminController::class, 'storeGoal'])->name('goals.store');
        Route::put('/presentes/{goal}', [AdminController::class, 'updateGoal'])->name('goals.update');
        Route::delete('/presentes/{goal}', [AdminController::class, 'destroyGoal'])->name('goals.destroy');
    });
});
