<?php

use Illuminate\Support\Facades\Route;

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

Auth::routes(['register' => false]);

Route::get('/profil-prodi', [App\Http\Controllers\LandingPageController::class, 'profil'])->name('profil.index');
Route::get('/visi-misi', [App\Http\Controllers\LandingPageController::class, 'visimisi'])->name('visi-misi.index');
Route::get('/tracer-studi', [App\Http\Controllers\LandingPageController::class, 'tracerstudi'])->name('tracer-studi.index');
Route::get('/dosen', [App\Http\Controllers\LandingPageController::class, 'dosen'])->name('dosen.index');
Route::get('/admin-dan-plp', [App\Http\Controllers\LandingPageController::class, 'admindanplp'])->name('admin-dan-plp.index');
Route::get('/struktur-organisasi', [App\Http\Controllers\LandingPageController::class, 'struktur'])->name('struktur-organisasi.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/profil', [App\Http\Controllers\ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [App\Http\Controllers\ProfilController::class, 'update'])->name('profil.update');
    
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', App\Http\Controllers\UserController::class);
        Route::resource('jabatan', App\Http\Controllers\JabatanController::class);
        Route::resource('pegawai', App\Http\Controllers\PegawaiController::class);
    });
});
