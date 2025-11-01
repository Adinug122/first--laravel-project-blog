<?php

use App\Http\Controllers\PostController; // Controller untuk logika CRUD
use App\Models\Article; // Model untuk interaksi database (PENTING: Pastikan ini App\Models\Post)
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Rute Root (/) akan menampilkan daftar semua postingan.
//    Rute ini sekarang mengambil data dari Model Post dan mengirimkannya ke view 'index'.
Route::get('/', function () {
    $posts = Article::latest()->get();
    return view('index', compact('posts'));
})->name('posts.index'); // Memberikan nama posts.index agar link 'Tambah Postingan' berfungsi

// 2. Rute Resource untuk semua operasi CRUD lainnya (create, store, edit, update, destroy).
//    Kita mengecualikan 'index' karena kita sudah menanganinya di rute '/'.
Route::resource('posts', PostController::class)->except(['index']);

// Alternatif yang lebih disarankan: Gunakan PostController untuk rute '/'
// Hapus rute Closure di atas, lalu gunakan kode ini:
// Route::get('/', [PostController::class, 'index'])->name('posts.index');
// Route::resource('posts', PostController::class)->except(['index']);