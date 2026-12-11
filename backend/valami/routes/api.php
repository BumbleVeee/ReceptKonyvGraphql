<?php

use App\Http\Controllers\KategoriaController;
use App\Http\Controllers\ReceptController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/kategoria', [KategoriaController::class, 'index']);
Route::get('/recept', [ReceptController::class, 'index']);

Route::get('/recept/kategoria/{kat_id}', [ReceptController::class, 'szures'])->whereNumber('kat_id');
Route::post('/recept', [ReceptController::class, 'store']);
Route::delete('/recept/{id}', [ReceptController::class, 'dextroy']);