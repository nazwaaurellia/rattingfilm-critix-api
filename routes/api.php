<?php

use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\ArticleManageController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\GenreManageController;
use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\MoviePosterController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\NotificationReadController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CRITIX API
|--------------------------------------------------------------------------
*/

// ---------- Publik (tanpa login) ----------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/forgot-password', [PasswordResetController::class, 'forgot'])->middleware('throttle:5,1');
Route::post('/reset-password', [PasswordResetController::class, 'reset']);

Route::get('/movies', [MovieController::class, 'index']);
Route::get('/movies/{movie}', [MovieController::class, 'show']);
Route::get('/movies/{movie}/reviews', [ReviewController::class, 'byMovie']);

Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/{genre}/movies', [GenreController::class, 'movies']);

Route::get('/reviews', [ReviewController::class, 'index']);

Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/{article}', [ArticleController::class, 'show']);

Route::get('/notifications', [NotificationController::class, 'index']);

// ---------- Wajib login (header: Authorization: Bearer <token>) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Profil & pengaturan
    Route::get('/user', [UserController::class, 'show']);
    Route::put('/user', [UserController::class, 'update']);
    Route::get('/user/privacy', [UserController::class, 'privacy']);
    Route::put('/user/privacy', [UserController::class, 'updatePrivacy']);
    Route::get('/user/reviews', [UserController::class, 'reviews']);
    Route::delete('/user/reviews', [UserController::class, 'destroyReviews']);
    Route::get('/user/export', [UserController::class, 'export']);

    // Akun: ganti password & hapus akun
    Route::put('/user/password', [AccountController::class, 'changePassword']);
    Route::delete('/user', [AccountController::class, 'destroy']);

    // Review
    Route::post('/movies/{movie}/reviews', [ReviewController::class, 'store']);
    Route::put('/reviews/{review}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

    // Kelola film
    Route::post('/movies', [MovieController::class, 'store']);
    Route::put('/movies/{movie}', [MovieController::class, 'update']);
    Route::delete('/movies/{movie}', [MovieController::class, 'destroy']);
    Route::post('/movies/{movie}/poster', [MoviePosterController::class, 'store']);

    // Kelola genre
    Route::post('/genres', [GenreManageController::class, 'store']);
    Route::put('/genres/{genre}', [GenreManageController::class, 'update']);
    Route::delete('/genres/{genre}', [GenreManageController::class, 'destroy']);

    // Kelola artikel
    Route::post('/articles', [ArticleManageController::class, 'store']);
    Route::put('/articles/{article}', [ArticleManageController::class, 'update']);
    Route::delete('/articles/{article}', [ArticleManageController::class, 'destroy']);

    // Notifikasi dibaca
    Route::put('/notifications/{id}/read', [NotificationReadController::class, 'update']);
});
