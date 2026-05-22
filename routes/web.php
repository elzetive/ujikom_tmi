<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SuratController;

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/admin/index', [SuratController::class, 'index'])->name('admin.index');

Route::get('/admin/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::post('/admin/kategori', [KategoriController::class, 'store'])->name('kategori.store');
Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

Route::get('/admin/surat', [SuratController::class, 'index'])->name('surat.index');
Route::post('/admin/surat', [SuratController::class, 'store'])->name('surat.store');
Route::put('/admin/surat/{id}', [SuratController::class, 'update'])->name('surat.update');
Route::delete('/admin/surat/{id}', [SuratController::class, 'destroy'])->name('surat.destroy');

Route::get('/admin/excel', [SuratController::class, 'excelView'])->name('excel.view');
Route::get('/admin/excel/export', [SuratController::class, 'exportExcel'])->name('surat.export');
Route::post('/admin/excel/import', [SuratController::class, 'importExcel'])->name('surat.import');
Route::get('/admin/excel/export-pdf', [SuratController::class, 'exportPdf'])->name('surat.pdf');
Route::get('/admin/surat/cetak-laporan', [SuratController::class, 'exportPdf'])->name('surat.pdf');

