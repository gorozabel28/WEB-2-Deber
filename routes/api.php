<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

//Rutas API del proyecto
Route::apiResource('categories', CategoryController::class);
Route::apiResource('products', ProductController::class);

//Ruta de prueba
Route::get('/ping', function () {
    return response()->json(['message' => 'API funcionando correctamente']);
});
