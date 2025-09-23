<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComidaController;

Route::get('/', [ComidaController::class, 'index']);



Route::resource('food', ComidaController::class);
