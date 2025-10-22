<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EtapaController;
use App\Http\Controllers\FreteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/ola', function(){
    return "Olá, MUndo";
});

Route::post('/clientes', [ClienteController::class, 'store']);

Route::post('/fretes', [FreteController::class, 'store']);

Route::post('/etapas', [EtapaController::class, 'store']);
