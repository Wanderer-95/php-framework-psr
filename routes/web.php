<?php

use App\Controllers\HomeController;
use App\Controllers\LoginController;
use App\Controllers\PostController;
use App\Controllers\RegisterController;
use Wander\Framework\Http\Middleware\AuthenticateMiddleware;
use Wander\Framework\Http\Middleware\GuestMiddleware;
use Wander\Framework\Routing\Route;

return [
    Route::get('/', [HomeController::class, 'index'], [AuthenticateMiddleware::class]),
    Route::get('/posts/{id:\d+}', [PostController::class, 'show']),
    Route::get('/posts/create', [PostController::class, 'create']),
    Route::post('/posts', [PostController::class, 'store']),
    Route::get('/register', [RegisterController::class, 'form'], [GuestMiddleware::class]),
    Route::post('/register', [RegisterController::class, 'register']),
    Route::get('/login', [LoginController::class, 'form'], [GuestMiddleware::class]),
    Route::post('/login', [LoginController::class, 'login']),
    Route::post('/logout', [LoginController::class, 'logout'], [AuthenticateMiddleware::class]),
];
