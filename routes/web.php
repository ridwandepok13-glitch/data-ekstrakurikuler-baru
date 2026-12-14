<?php

use Illuminate\Support\Facades\Route;
use App\Models\Kegiatan;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\AdminMiddleware;

// Halaman utama dan pencarian kegiatan
Route::get('/', function () {
    $query = Kegiatan::query();

    if (request()->filled('cari')) {
        $query->where('nama_kegiatan', 'like', '%' . request('cari') . '%');
    }

    $kegiatans = $query->latest()->get();

    return view('home', compact('kegiatans'));
})->name('home');

// Login dan logout admin
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.process');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout');

// Halaman khusus admin
Route::middleware([AdminMiddleware::class])->group(function () {

    Route::get('/admin/dashboard', function () {
        $totalKegiatan = Kegiatan::count();

        return view('admin.dashboard', compact('totalKegiatan'));
    })->name('admin.dashboard');

    Route::resource('admin/kegiatan', KegiatanController::class)
        ->names('admin.kegiatan')
        ->except(['show']);

    Route::get('/admin/laporan/kegiatan', [ReportController::class, 'kegiatan'])
        ->name('admin.laporan.kegiatan');
});