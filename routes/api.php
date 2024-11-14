<?php

use App\Models\EsAmigoDe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\EsAmigoDeController;

Route::post('/user',[UserController::class,"Register"]);
Route::get('/validate',[UserController::class,"ValidateToken"])->middleware('auth:api');
Route::get('/logout',[UserController::class,"Logout"])->middleware('auth:api');

Route::get('/user-id', function () {
    return response()->json(['user_id' => auth()->id()]);
});

Route::prefix('personas')->group(function () {
    Route::get('/', [PersonaController::class, 'listar']);
    Route::get('/{id}', [PersonaController::class, 'buscar']);

    Route::post('/', [PersonaController::class, 'alta']);

    Route::put('/{id}', [PersonaController::class, 'modificar']);
    Route::patch('/{id}', [PersonaController::class, 'semiModificar']);

    Route::delete('/{id}', [PersonaController::class, 'baja']);
});

Route::prefix('amistades')->group(function () {
    Route::get('/', [EsAmigoDeController::class, 'listar']);
    Route::get('/{persona_id}', [EsAmigoDeController::class, 'buscar']);

    Route::post('/', [EsAmigoDeController::class, 'alta']);

    Route::delete('/{id}', [EsAmigoDeController::class, 'baja']);
});