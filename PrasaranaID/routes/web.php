<?php

use App\Models\Barang;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', function () {
    return view('dashboard_folder.register');
});

Route::get('/login', [LoginController::class, 'viewLogin'])->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);

Route::post('/register', [RegisterController::class, 'authenticate']);

Route::get('/home', function () {
    return view('home');
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/sidebar', function () {
    return view('layout.sidebar');
});

Route::get('/table_category', function () {
    return view('dashboard_folder.table_category');
});

Route::get('/table_user', function () {
    return view('dashboard_folder.table_user');
});

Route::get('/pengembalian', function () {
    return view('dashboard_folder.pengembalian');
});

Route::get('/table_pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');



Route::get('/table_category', [CategoryController::class, 'index']); //menampilkan kategori fk di tabel barang
Route::get('/barang', [BarangController::class, 'index']);
Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
Route::post('/barang/add', [BarangController::class, 'store'])->name('barang.add');
Route::get('/barang/{id}', [BarangController::class, 'edit'])->name('barang.edit');//
Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');//
Route::delete('/barang/delete/{id}', [BarangController::class, 'delete'])->name('barang.delete');
Route::post('/barang/tambah-stok/{id}', [BarangController::class, 'tambahStok'])->name('barang.tambahstok');//route tambah stock otomatis

Route::get('/category', [CategoryController::class, 'create']); //mengarahkan ke file  create/form
Route::post('/category', [CategoryController::class, 'store']); //menambahkan data ke database
Route::get('/categories/{id}', [CategoryController::class, 'edit'])->name('category.edit');
Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('category.update');
Route::delete('/categories/delete/{id}', [CategoryController::class, 'delete'])->name('category.delete');

Route::get('/home', [PageController::class, 'home'])->name('home');//routing tombol logicnya di PageController
Route::get('/barang', [PageController::class, 'barang'])->name('barang');
Route::get('/', [HomeController::class, 'index']);
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::get('/barang', [PageController::class, 'barang'])->name('barang');
Route::get('/table_category', [PageController::class, 'table_category'])->name('table_category');//[PageController::class, 'category'] 'category' adalah method
Route::get('/category', [PageController::class, 'category'])->name('category');

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::get('/table_user', [PageController::class, 'user'])->name('table_user');
Route::get('/user/{id}', [RegisterController::class, 'edit'])->name('user.edit');
Route::put('/user/{id}', [RegisterController::class, 'update'])->name('user.update');
Route::delete('/user/delete/{id}', [RegisterController::class, 'delete'])->name('user.delete');

Route::get('/peminjaman', [PageController::class, 'peminjaman'])->name('peminjaman');
Route::get('/peminjaman/export', [PeminjamanController::class, 'export'])->name('peminjaman.export');//export peminjaman
Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::get('/table_peminjaman', [PeminjamanController::class, 'tablePeminjaman'])->name('peminjaman.table_peminjaman');
Route::get('/table_peminjaman', [PageController::class, 'tablePeminjaman'])->name('peminjaman.table_peminjaman');
// Route::get('/peminjaman/{id}', [PeminjamanController::class, 'edit'])->name('peminjaman.edit');//edit
// Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update');//u[date]
Route::post('/peminjaman/{id}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve'); //status 
Route::post('/peminjaman/{id}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject'); 

Route::post('/pengembalian/{id}/approve', [PengembalianController::class, 'approve'])->name('pengembalian.approve'); //status 
Route::post('/pengembalian/{id}/reject', [PengembalianController::class, 'reject'])->name('pengembalian.reject');
Route::get('/pengembalian/create', [PengembalianController::class, 'create'])->name('pengembalian.create');
Route::post('/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
Route::get('/pengembalian/export', [PengembalianController::class, 'export'])->name('pengembalian.export');//export pengembalian

Route::delete('/logout', [LoginController::class, 'logout'])->name('logout');

