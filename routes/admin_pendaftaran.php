<?php

use App\Livewire\AdminPendaftaran\Dashboard as AdminPendaftaranDashboard;
use App\Livewire\AdminPendaftaran\PendaftaranAwal\Form as PendaftaranAwalForm;
use App\Livewire\AdminPendaftaran\PendaftaranAwal\Index as PendaftaranAwalIndex;
use App\Livewire\AdminPendaftaran\PendaftaranUlang\Form as PendaftaranUlangForm;
use App\Livewire\AdminPendaftaran\PendaftaranUlang\Index as PendaftaranUlangIndex;
use App\Livewire\AdminPendaftaran\TesSeleksi\Index as TesSeleksiIndex;
use App\Livewire\AdminPendaftaran\TesSeleksi\InputNilai;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Pendaftaran Routes (Livewire v4)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin_pendaftaran'])
    ->prefix('admin-pendaftaran')
    ->name('admin-pendaftaran.')
    ->group(function () {
        Route::livewire('/dashboard', AdminPendaftaranDashboard::class)->name('dashboard');

        // Pendaftaran Awal
        Route::livewire('/pendaftaran-awal', PendaftaranAwalIndex::class)->name('pendaftaran-awal.index');
        Route::livewire('/pendaftaran-awal/kelola', PendaftaranAwalForm::class)->name('pendaftaran-awal.form');

        // Pelaksanaan Tes Seleksi
        Route::livewire('/tes-seleksi', TesSeleksiIndex::class)->name('tes-seleksi.index');
        Route::livewire('/tes-seleksi/nilai', InputNilai::class)->name('tes-seleksi.nilai');

        // Pendaftaran Ulang
        Route::livewire('/pendaftaran-ulang', PendaftaranUlangIndex::class)->name('pendaftaran-ulang.index');
        Route::livewire('/pendaftaran-ulang/kelola', PendaftaranUlangForm::class)->name('pendaftaran-ulang.form');
    });
