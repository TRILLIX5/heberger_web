<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BilletController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/billets', [BilletController::class, 'index']);

Route::post('/billets/generer', [BilletController::class, 'generer'])
    ->name('billets.generer');