<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\TransactionController;


// ==========================
//  AUTH ROUTES
// ==========================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ==========================
//  PUBLIC ROUTES (semua bisa diakses tanpa login)
// ==========================

// --------------------------
// Buku
// --------------------------
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::post('/books', [BookController::class, 'store']);
Route::put('/books/{id}', [BookController::class, 'update']);
Route::delete('/books/{id}', [BookController::class, 'destroy']);

// --------------------------
// Penulis (Authors)
// --------------------------
Route::get('/authors', [AuthorController::class, 'index']);
Route::get('/authors/{id}', [AuthorController::class, 'show']);
Route::post('/authors', [AuthorController::class, 'store']);
Route::put('/authors/{id}', [AuthorController::class, 'update']);
Route::delete('/authors/{id}', [AuthorController::class, 'destroy']);

// --------------------------
// Genre
// --------------------------
Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/{id}', [GenreController::class, 'show']);
Route::post('/genres', [GenreController::class, 'store']);
Route::put('/genres/{id}', [GenreController::class, 'update']);
Route::delete('/genres/{id}', [GenreController::class, 'destroy']);

// --------------------------
// Transaksi
// --------------------------
Route::get('/transactions', [TransactionController::class, 'index']);
Route::get('/transactions/{id}', [TransactionController::class, 'show']);
Route::post('/transactions', [TransactionController::class, 'store']);
Route::put('/transactions/{id}', [TransactionController::class, 'update']);
Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);

// ==========================
//  PROTECTED ROUTES (nanti diaktifkan setelah login JWT berfungsi)
// ==========================
// Route::middleware('jwt.auth')->group(function () {
//     Route::get('/me', [AuthController::class, 'me']);
//     Route::post('/logout', [AuthController::class, 'logout']);
// });

// Route::middleware(['jwt.auth', 'admin'])->group(function () {
//     // Authors
//     Route::post('/authors', [AuthorController::class, 'store']);
//     Route::put('/authors/{id}', [AuthorController::class, 'update']);
//     Route::delete('/authors/{id}', [AuthorController::class, 'destroy']);

//     // Genres
//     Route::post('/genres', [GenreController::class, 'store']);
//     Route::put('/genres/{id}', [GenreController::class, 'update']);
//     Route::delete('/genres/{id}', [GenreController::class, 'destroy']);

//     // Books
//     Route::post('/books', [BookController::class, 'store']);
//     Route::put('/books/{id}', [BookController::class, 'update']);
//     Route::delete('/books/{id}', [BookController::class, 'destroy']);

//     // Transactions
//     Route::post('/transactions', [TransactionController::class, 'store']);
//     Route::put('/transactions/{id}', [TransactionController::class, 'update']);
//     Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);
// });
