<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('halo', function () {
	return "Hello World. Selamat datang halaman Tutorial Belajar Laravel Serie 1";
});

Route::get('kontak', function () {
	return view('kontak');
});

Route::get('/siswa', [SiswaController::class, 'index']);

// Route untuk menampilkan data blog
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/tentang', [BlogController::class, 'tentang']);
Route::get('/blog/kontak', [BlogController::class, 'kontak']);

// Route untuk menampilkan data pegawai
Route::get('/pegawai', [PegawaiController::class, 'index']);
Route::get('/pegawai/tambah', [PegawaiController::class, 'tambah']);
Route::post('/pegawai/store', [PegawaiController::class, 'store']);
Route::get('/pegawai/edit/{id}', [PegawaiController::class, 'edit']);
Route::post('/pegawai/update/{id}', [PegawaiController::class, 'update']);
Route::get('/pegawai/hapus/{id}', [PegawaiController::class, 'hapus']);

// membuat route menampilkan data berita
Route::get('/berita', [PostController::class, 'index'])
	->middleware('auth')
	->name('beritas.index');

// route untuk login 
Route::get('/', [LoginController::class, 'view']);
Route::post('login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// role views
Route::middleware(['auth', 'checkrole:superadmin'])->get('/superadmin', function () {
	return view('superadmin');
});
Route::middleware(['auth', 'checkrole:penulis'])->get('/penulis', function () {
	return view('penulis');
});

// menampilkan data menggunakan eloquent orm
Route::get('/karyawan', [KaryawanController::class, 'index']);
Route::get('/karyawan/tambah', [KaryawanController::class, 'tambah']);
Route::post('/karyawan/store', [KaryawanController::class, 'store']);
Route::get('/karyawan/edit/{id}', [KaryawanController::class, 'edit']);
Route::post('/karyawan/update/{id}', [KaryawanController::class, 'update']);
Route::get('/karyawan/hapus/{id}', [KaryawanController::class, 'hapus']);

// register metode eloquent
Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register', [RegisterController::class, 'register']);

// route login google
// Route::get('/', function () {
// 	return view('login');
// });
Route::get('/setelahlogin', function () {
	return view('setelahlogin');
});

Route::post('/login', [\App\Http\Controllers\LoginController::class, 'login'])->name('login');
Route::get('auth', [\App\Http\Controllers\LoginController::class, 'redirectToProvider'])->name('auth');
Route::get('auth/google', [\App\Http\Controllers\LoginController::class, 'handleproviderCallback'])->name('auth.google');