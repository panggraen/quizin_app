<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BadgeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CharacterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LeaderboardController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\QuizModuleController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Halaman utama Laravel
Route::get('/', function () {
    return view('welcome');
});

// Halaman Login Admin
Route::get('/admin/login', [
    AdminAuthController::class, 'showLogin',
])->name('admin.login');

// Proses Login Admin
Route::post('/admin/login', [
    AdminAuthController::class, 'login',
])->middleware('throttle:5,1')->name('admin.login.submit');

// Halaman khusus Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth:web', 'admin'])
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [
            DashboardController::class, 'index',
        ])->name('dashboard');

        Route::get('/leaderboard', [
            LeaderboardController::class, 'index',
        ])->name('leaderboard.index');

        Route::get('/leaderboard/{user}', [
            LeaderboardController::class, 'show',
        ])->whereNumber('user')->name('leaderboard.show');

        Route::patch('/leaderboard/{user}/visibility', [
            LeaderboardController::class, 'toggleVisibility',
        ])->whereNumber('user')->name('leaderboard.visibility');

        // Logout Admin
        Route::post('/logout', [
            AdminAuthController::class, 'logout',
        ])->name('logout');

        // Manajemen Kategori
        Route::get('/categories', [
            CategoryController::class, 'index',
        ])->name('categories.index');

        Route::get('/categories/create', [
            CategoryController::class, 'create',
        ])->name('categories.create');

        Route::post('/categories', [
            CategoryController::class, 'store',
        ])->name('categories.store');

        Route::get('/categories/{category}/edit', [
            CategoryController::class, 'edit',
        ])->name('categories.edit');

        Route::put('/categories/{category}', [
            CategoryController::class, 'update',
        ])->name('categories.update');

        Route::delete('/categories/{category}', [
            CategoryController::class, 'destroy',
        ])->name('categories.destroy');

        // Manajemen Bidang
        Route::get('/subjects', [
            SubjectController::class, 'index',
        ])->name('subjects.index');

        Route::get('/subjects/create', [
            SubjectController::class, 'create',
        ])->name('subjects.create');

        Route::post('/subjects', [
            SubjectController::class, 'store',
        ])->name('subjects.store');

        Route::get('/subjects/{subject}/edit', [
            SubjectController::class, 'edit',
        ])->whereNumber('subject')->name('subjects.edit');

        Route::put('/subjects/{subject}', [
            SubjectController::class, 'update',
        ])->whereNumber('subject')->name('subjects.update');

        Route::delete('/subjects/{subject}', [
            SubjectController::class, 'destroy',
        ])->whereNumber('subject')->name('subjects.destroy');

        // Manajemen Materi
        Route::get('/materials', [
            MaterialController::class, 'index',
        ])->name('materials.index');

        Route::get('/materials/create', [
            MaterialController::class, 'create',
        ])->name('materials.create');

        Route::post('/materials', [
            MaterialController::class, 'store',
        ])->name('materials.store');

        Route::get('/materials/{material}/edit', [
            MaterialController::class, 'edit',
        ])->whereNumber('material')->name('materials.edit');

        Route::put('/materials/{material}', [
            MaterialController::class, 'update',
        ])->whereNumber('material')->name('materials.update');

        Route::delete('/materials/{material}', [
            MaterialController::class, 'destroy',
        ])->whereNumber('material')->name('materials.destroy');

        // Manajemen Modul Kuis
        Route::get('/quiz-modules', [
            QuizModuleController::class, 'index',
        ])->name('quiz-modules.index');

        Route::get('/quiz-modules/create', [
            QuizModuleController::class, 'create',
        ])->name('quiz-modules.create');

        Route::post('/quiz-modules', [
            QuizModuleController::class, 'store',
        ])->name('quiz-modules.store');

        Route::get('/quiz-modules/{quizModule}/edit', [
            QuizModuleController::class, 'edit',
        ])->whereNumber('quizModule')->name('quiz-modules.edit');

        Route::put('/quiz-modules/{quizModule}', [
            QuizModuleController::class, 'update',
        ])->whereNumber('quizModule')->name('quiz-modules.update');

        Route::delete('/quiz-modules/{quizModule}', [
            QuizModuleController::class, 'destroy',
        ])->whereNumber('quizModule')->name('quiz-modules.destroy');

        // Manajemen Soal
        Route::get('/questions', [
            QuestionController::class, 'index',
        ])->name('questions.index');

        Route::get('/questions/create', [
            QuestionController::class, 'create',
        ])->name('questions.create');

        Route::post('/questions', [
            QuestionController::class, 'store',
        ])->name('questions.store');

        Route::get('/questions/{question}/edit', [
            QuestionController::class, 'edit',
        ])->whereNumber('question')->name('questions.edit');

        Route::put('/questions/{question}', [
            QuestionController::class, 'update',
        ])->whereNumber('question')->name('questions.update');

        Route::delete('/questions/{question}', [
            QuestionController::class, 'destroy',
        ])->whereNumber('question')->name('questions.destroy');

        // Manajemen Badge
        Route::get('/badges', [
            BadgeController::class, 'index',
        ])->name('badges.index');

        Route::get('/badges/create', [
            BadgeController::class, 'create',
        ])->name('badges.create');

        Route::post('/badges', [
            BadgeController::class, 'store',
        ])->name('badges.store');

        Route::get('/badges/{badge}/edit', [
            BadgeController::class, 'edit',
        ])->whereNumber('badge')->name('badges.edit');

        Route::put('/badges/{badge}', [
            BadgeController::class, 'update',
        ])->whereNumber('badge')->name('badges.update');

        Route::delete('/badges/{badge}', [
            BadgeController::class, 'destroy',
        ])->whereNumber('badge')->name('badges.destroy');

        // Manajemen Karakter
        Route::get('/characters', [
            CharacterController::class, 'index',
        ])->name('characters.index');

        Route::get('/characters/create', [
            CharacterController::class, 'create',
        ])->name('characters.create');

        Route::post('/characters', [
            CharacterController::class, 'store',
        ])->name('characters.store');

        Route::get('/characters/{character}/edit', [
            CharacterController::class, 'edit',
        ])->whereNumber('character')->name('characters.edit');

        Route::put('/characters/{character}', [
            CharacterController::class, 'update',
        ])->whereNumber('character')->name('characters.update');

        Route::delete('/characters/{character}', [
            CharacterController::class, 'destroy',
        ])->whereNumber('character')->name('characters.destroy');

        // Manajemen Pengguna
        Route::get('/users', [
            UserController::class, 'index',
        ])->name('users.index');

        Route::get('/users/create', [
            UserController::class, 'create',
        ])->name('users.create');

        Route::post('/users', [
            UserController::class, 'store',
        ])->name('users.store');

        Route::get('/users/{user}/edit', [
            UserController::class, 'edit',
        ])->whereNumber('user')->name('users.edit');

        Route::put('/users/{user}', [
            UserController::class, 'update',
        ])->whereNumber('user')->name('users.update');

        Route::delete('/users/{user}', [
            UserController::class, 'destroy',
        ])->whereNumber('user')->name('users.destroy');
    });
