<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrController;

Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/auth/registr', [RegistrController::class, 'registr']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/posts/create', [PostController::class, 'store']);
});

