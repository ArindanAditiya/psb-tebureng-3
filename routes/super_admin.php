<?php

use App\Livewire\SuperAdmin\Biaya\Edit as BiayaEdit;
use App\Livewire\SuperAdmin\Biaya\Index as BiayaIndex;
use App\Livewire\SuperAdmin\Biaya\Show as BiayaShow;
use App\Livewire\SuperAdmin\Dashboard as SuperAdminDashboard;
use App\Livewire\SuperAdmin\Informasi\Form as InformasiForm;
use App\Livewire\SuperAdmin\Informasi\Index as InformasiIndex;
use App\Livewire\SuperAdmin\Informasi\Show as InformasiShow;
use App\Livewire\SuperAdmin\Pengguna\Form as PenggunaForm;
use App\Livewire\SuperAdmin\Pengguna\Index as PenggunaIndex;
use App\Livewire\SuperAdmin\Pengguna\Show as PenggunaShow;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Super Admin Routes (Livewire v4)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {
        Route::livewire('/dashboard', SuperAdminDashboard::class)->name('dashboard');

        // Kelola Pengguna
        Route::livewire('/pengguna', PenggunaIndex::class)->name('pengguna.index');
        Route::livewire('/pengguna/kelola', PenggunaForm::class)->name('pengguna.form');
        Route::livewire('/pengguna/detail', PenggunaShow::class)->name('pengguna.show');

        // Kelola Informasi Pendaftaran
        Route::livewire('/informasi', InformasiIndex::class)->name('informasi.index');
        Route::livewire('/informasi/kelola', InformasiForm::class)->name('informasi.form');
        Route::livewire('/informasi/detail', InformasiShow::class)->name('informasi.show');

        // Kelola Biaya Pendaftaran
        Route::livewire('/biaya', BiayaIndex::class)->name('biaya.index');
        Route::livewire('/biaya/edit', BiayaEdit::class)->name('biaya.edit');
        Route::livewire('/biaya/detail', BiayaShow::class)->name('biaya.show');
    });
