<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Middleware\EnsureTokenIsValid;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('register', [AuthController::class,'register']);
   
Route::post('login',[AuthController::class,'login'])->middleware(EnsureTokenIsValid::class);

Route::post('logout',[AuthController::class,'logout'])->middleware('auth:sanctum');

Route::get('posts',[PostController::class,'index']);
Route::post('posts',[PostController::class,'store']);
Route::put('/posts/{id}',[PostController::class,'update']);
Route::delete('/posts/{id}',[PostController::class,'destroy']);