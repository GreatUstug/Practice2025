<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrController;
use App\Http\Controllers\AllPostsController;
use App\Http\Controllers\AllMyPostsController;

Route::post('/auth/login', [AuthController::class, 'Login']);
Route::post('/auth/reg', [AuthController::class, 'Reg']);
Route::get('/posts/showall', [PostController::class, 'ShowAll']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/posts/create', [PostController::class, 'Create']);
    Route::get('/posts/showallmy', [PostController::class, 'ShowAllMy']);
});

