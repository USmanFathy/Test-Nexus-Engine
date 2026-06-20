<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/posts', [PostController::class, 'store']);
Route::post('/tags', [\App\Http\Controllers\TagController::class, 'store']);
Route::get('/posts', [PostController::class, 'index']);
Route::post('/posts/{post}', [PostController::class, 'update']);
Route::delete('/posts/{post}', [PostController::class, 'destroy']);
