<?php

use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('kunjungan.index');
});

Route::get('kunjungan/export/pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.export.pdf');
Route::get('kunjungan/export/excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.export.excel');

Route::resource('kunjungan', KunjunganController::class);
Route::resource('siswa', SiswaController::class);
Route::resource('obat', ObatController::class);
