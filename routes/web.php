<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengajuanSuratController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\PengajuanBantuanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('/pengajuan-surat', PengajuanSuratController::class);
    Route::resource('/penduduk', PendudukController::class);
    Route::get('/penduduk/export/pdf', [PendudukController::class, 'exportPDF'])->name('penduduk.export.pdf');
    Route::get('/penduduk/export/excel', [PendudukController::class, 'exportExcel'])->name('penduduk.export.excel');
    Route::resource('/pengajuan-bantuans', PengajuanBantuanController::class);
});

require __DIR__ . '/auth.php';
