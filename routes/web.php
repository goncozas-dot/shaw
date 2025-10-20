<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProveedorController;

Route::get('/', fn() => redirect()->route('productos.index'));

Route::resources([
    'productos' => ProductoController::class,
    'categorias' => CategoriaController::class,
    'proveedores' => ProveedorController::class,
]);
