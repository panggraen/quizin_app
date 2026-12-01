
<?php

use App\Http\Controllers\Api\DailyStreakController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\MaterialProgressController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\QuizController;

// Autentikasi pengguna
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Endpoint yang membutuhkan token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [ProfileController::class, 'profile']);
    Route::get('/progress', [ProfileController::class, 'progress']);
    Route::get('/daily-streak', [DailyStreakController::class, 'show']);

    // Progres membaca materi
    Route::get(
        '/materials/{material}/progress',
        [MaterialProgressController::class, 'show']
    )->whereNumber('material');

    Route::post(
        '/materials/{material}/complete',
        [MaterialProgressController::class, 'complete']
    )->whereNumber('material');
        // Quiz
    Route::get('/subjects/{subject}/modules', [QuizController::class, 'modules'])
        ->whereNumber('subject');

    Route::post('/modules/{module}/attempts', [QuizController::class, 'startAttempt'])
        ->whereNumber('module');

    Route::post('/attempts/{attempt}/answers', [QuizController::class, 'submitAnswer'])
        ->whereNumber('attempt');

    Route::post('/attempts/{attempt}/finish', [QuizController::class, 'finish'])
        ->whereNumber('attempt');

    Route::get('/attempts/{attempt}/review', [QuizController::class, 'review'])
        ->whereNumber('attempt');
});

// Konten pembelajaran publik
// Konten pembelajaran publik
Route::get('/categories', [CategoryController::class, 'index']);

Route::get(
    '/categories/{category}/subjects',
    [SubjectController::class, 'index']
)->whereNumber('category');

// Konten materi membutuhkan login agar status progres pengguna terbaca
// Konten pembelajaran publik
Route::get('/categories', [CategoryController::class, 'index']);

Route::get(
    '/categories/{category}/subjects',
    [SubjectController::class, 'index']
)->whereNumber('category');

Route::get(
    '/subjects/{subject}/materials',
    [MaterialController::class, 'bySubject']
)->whereNumber('subject');

Route::get('/materials', [MaterialController::class, 'index']);

Route::get(
    '/materials/{material}',
    [MaterialController::class, 'show']
)->whereNumber('material');