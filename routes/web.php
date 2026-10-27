<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\RetentionSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/dokumen', [DocumentController::class, 'index'])->name('dokumen.index');
Route::post('/dokumen', [DocumentController::class, 'store'])->name('dokumen.store');
Route::put('/dokumen/{document}', [DocumentController::class, 'update'])->name('dokumen.update');
Route::delete('/dokumen/{document}', [DocumentController::class, 'destroy'])->name('dokumen.destroy');
Route::patch('/dokumen/{document}/retensi-inaktif', [DocumentController::class, 'updateRetensiInaktif'])->name('dokumen.update-retensi-inaktif');
Route::get('/dokumen-export', [DocumentController::class, 'export'])->name('dokumen.export');
Route::get('/dokumen-template', [DocumentController::class, 'template'])->name('dokumen.template');
Route::post('/dokumen-import', [DocumentController::class, 'import'])->name('dokumen.import');

Route::get('/distribusi', [DistributionController::class, 'index'])->name('distribusi.index');
Route::post('/distribusi', [DistributionController::class, 'store'])->name('distribusi.store');
Route::put('/distribusi/{distribution}', [DistributionController::class, 'update'])->name('distribusi.update');
Route::delete('/distribusi/{distribution}', [DistributionController::class, 'destroy'])->name('distribusi.destroy');
Route::get('/distribusi-export', [DistributionController::class, 'export'])->name('distribusi.export');
Route::get('/distribusi-template', [DistributionController::class, 'template'])->name('distribusi.template');
Route::post('/distribusi-import', [DistributionController::class, 'import'])->name('distribusi.import');

Route::get('/pengaturan', [RetentionSettingController::class, 'index'])->name('pengaturan.index');
Route::post('/pengaturan', [RetentionSettingController::class, 'store'])->name('pengaturan.store');
Route::put('/pengaturan/{setting}', [RetentionSettingController::class, 'update'])->name('pengaturan.update');
Route::delete('/pengaturan/{setting}', [RetentionSettingController::class, 'destroy'])->name('pengaturan.destroy');
Route::get('/pengaturan-template', [RetentionSettingController::class, 'template'])->name('pengaturan.template');
Route::post('/pengaturan-import', [RetentionSettingController::class, 'import'])->name('pengaturan.import');
