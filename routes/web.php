<?php

use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RestaurantController::class,'index']);
Route::get('/menu/{id}', [RestaurantController::class,'menu'])->name('menu');

