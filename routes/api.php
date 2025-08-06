<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrController;
use App\Http\Controllers\AllPostsController;
use App\Http\Controllers\AllMyPostsController;

Route::post('/auth/login', [AuthController::class, 'Login']);
Route::post('/auth/registr', [RegistrController::class, 'Registr']);
Route::get('/posts/showall', [AllPostsController::class, 'ShowAll']);
Route::get('/posts/showallmy', [AllMyPostsController::class, 'ShowAllMy']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/posts/create', [PostController::class, 'Store']);
});

