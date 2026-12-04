<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\LoanController;

// Register dan Login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Buku tanpa login
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show']);
Route::get('/books/{book}/cover', [BookController::class, 'cover'])
    ->name('books.cover');

// Route wajib login
Route::middleware('auth:sanctum')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Tambah buku
    Route::post('/books', [BookController::class, 'store']);

    // Ubah buku
    Route::put('/books/{book}', [BookController::class, 'update']);
    Route::patch('/books/{book}', [BookController::class, 'update']);

    // Hapus buku
    Route::delete('/books/{book}', [BookController::class, 'destroy']);

    // CRUD peminjaman
    Route::apiResource('loans', LoanController::class);
});