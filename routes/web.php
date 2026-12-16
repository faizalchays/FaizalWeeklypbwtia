<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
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
    return view('home', [
        'title' => 'Home',
    ]);
})->name('home');

Route::get('/home', function () {
    return view('home', [
        'title' => 'Home',
    ]);
})->name('home.index');

Route::get('/profile', function () {
    return view('profile', [
        'title' => 'Profile',
        'name' => 'Fania',
        'nim' => '13242520030',
        'prodi' => 'Teknologi Informasi',
        'gambar' => 'H2r.jpg',
    ]);
})->name('profile');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita/{berita:slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/contact', function () {
    return view('contact', [
        'title' => 'contact',
    ]);
})->name('contact');

Route::get('/datamahasiswa', [MahasiswaController::class, 'index'])->name('datamhs');
Route::get('/datamahasiswa/create', [MahasiswaController::class, 'create'])->name('datamhs.create');
Route::post('/datamahasiswa', [MahasiswaController::class, 'store'])->name('datamhs.store');
Route::get('/datamahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('datamhs.edit');
Route::put('/datamahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])->name('datamhs.update');
Route::delete('/deletedata/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('datamhs.destroy');
Route::get('/tampildata/{id}', [MahasiswaController::class, 'getMahasiswa'])->name('tampildata');
Route::get('/tambahmahasiswa', function () {
    return view('layouts.tambahmahasiswa');
});
Route::post('/tambahmahasiswa', [MahasiswaController::class, 'store'])->name('tambahmahasiswa.store');
