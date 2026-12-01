
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Vegetable;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VegetableController;
use App\Http\Controllers\QuizController;
use App\Http\Middleware\AdminMiddleware;

/// Halaman Utama dan Pencarian Sayuran
Route::get('/', function (\Illuminate\Http\Request $request) {

    $search = $request->query('q');

    $vegetables = Vegetable::when($search, function ($query, $search) {
        $query->where('name', 'like', '%' . $search . '%');
    })->orderBy('name')->get();

    return view('home', compact('vegetables', 'search'));
});

// Detail Sayuran
Route::get('/sayuran/{id}', [VegetableController::class, 'show']);

// Login Admin
Route::get('/login', [AdminController::class, 'login']);
Route::post('/login', [AdminController::class, 'prosesLogin']);

// Halaman Kuis Anak
Route::get('/kuis', [QuizController::class, 'index']);
Route::post('/kuis', [QuizController::class, 'submit']);

// Halaman yang hanya bisa diakses Admin
Route::middleware([AdminMiddleware::class])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);

    // Logout
    Route::post('/admin/logout', [AdminController::class, 'logout']);

    // Tambah Sayuran
    Route::get('/admin/sayuran/tambah', [VegetableController::class, 'create']);
    Route::post('/admin/sayuran', [VegetableController::class, 'store']);

    // Edit Sayuran
    Route::get('/admin/sayuran/{id}/edit', [VegetableController::class, 'edit']);
    Route::put('/admin/sayuran/{id}', [VegetableController::class, 'update']);

    // Hapus Sayuran
    Route::delete('/admin/sayuran/{id}', [VegetableController::class, 'destroy']);

});
