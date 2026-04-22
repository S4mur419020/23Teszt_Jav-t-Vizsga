<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TesztController;
use App\Http\Controllers\KategoriaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/teszt', [TesztController::class,'index']);
Route::get('/kategoria', [KategoriaController::class,'index']);
