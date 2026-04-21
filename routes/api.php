<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

// Rute untuk SIMPAN data (sudah ada)
Route::post('/products', [ProductController::class, 'store']);

// Rute untuk AMBIL semua data (TAMBAHKAN INI)
Route::get('/products', [ProductController::class, 'showAll']);
Route::get('/products/{id}', [ProductController::class, 'showById']);
Route::get('/products/search/{product_name}', [ProductController::class, 'showByName']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'delete']);
Route::post('/login', [UserController::class, 'login']);
Route::middleware('jwt-auth')->group(function() {
});