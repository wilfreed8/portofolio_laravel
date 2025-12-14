<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\MyEmailController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::apiResource("posts",PostController::class);
Route::apiResource("todos",TodoController::class);
Route::apiResource("chats",ChatController::class)->middleware('auth:sanctum');
Route::apiResource("my_emails",MyEmailController::class);
Route::post("/register",[AuthController::class,"register"]);
Route::post("/login",[AuthController::class,"login"]);
Route::post("/logout",[AuthController::class,"logout"])->middleware('auth:sanctum');
Route::get("/myposts",[UserController::class,"getPosts"])->middleware('auth:sanctum');
Route::get("/mytodos",[UserController::class,"getTodos"])->middleware('auth:sanctum');



