<?php
use App\Http\Controllers\Admin\SubjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
// Halaman utama Laravel
Route::get('/', function () {
    return view('welcome');
});

// Halaman Login Admin
Route::get('/admin/login', [
    AdminAuthController::class, 'showLogin'
])->name('admin.login');

// Proses Login Admin
Route::post('/admin/login', [
    AdminAuthController::class, 'login'
])->middleware('throttle:5,1')->name('admin.login.submit');

// Halaman khusus Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth:web', 'admin'])
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [
            DashboardController::class, 'index'
        ])->name('dashboard');

        // Logout Admin
        Route::post('/logout', [
            AdminAuthController::class, 'logout'
        ])->name('logout');
        // Manajemen Kategori
        
        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        // Menampilkan formulir tambah kategori
        Route::get('/categories/create', [CategoryController::class, 'create'])
            ->name('categories.create');

        // Menyimpan kategori baru ke database
        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

    // Menampilkan formulir Edit Kategori
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])
        ->whereNumber('id')
        ->name('categories.edit');

    // Menyimpan perubahan Kategori
    Route::put('/categories/{id}', [CategoryController::class, 'update'])
        ->whereNumber('id')
        ->name('categories.update');
            // Menghapus kategori
            Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
                ->whereNumber('id')
                ->name('categories.destroy');
        // =====================================
// MANAJEMEN BIDANG
// =====================================

Route::get('/subjects', [SubjectController::class, 'index'])
    ->name('subjects.index');
    
Route::get('/subjects', [SubjectController::class, 'index'])
    ->name('subjects.index');

// Menampilkan formulir Tambah Bidang
Route::get('/subjects/create', [SubjectController::class, 'create'])
    ->name('subjects.create');

// Menyimpan Bidang baru
Route::post('/subjects', [SubjectController::class, 'store'])
    ->name('subjects.store');

    });
