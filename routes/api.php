<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;


Route::apiResource('productos', ProductoController::class); 
Route::apiResource('categorias', CategoriaController::class);