<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API;
use Tymon\JWTAuth\Http\Middleware\Authenticate;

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
Route::post('register',[API\AuthController::class,'register']);
Route::post('login',[API\AuthController::class,'login'])->name('login');


Route::middleware([Authenticate::class])->group(function(){
    Route::post('addProduct',[API\ProductController::class,'addProduct']);
    Route::post('addTocart',[API\CartController::class,'addToCart']);
});