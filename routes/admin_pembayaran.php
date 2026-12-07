<?php

use App\Livewire\AdminPembayaran\RiwayatPembayaran;
use App\Livewire\AdminPembayaran\TransaksiForm;
use App\Livewire\AdminPembayaran\TransaksiIndex;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Pembayaran Routes (Livewire v4)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin_pembayaran'])
    ->prefix('admin-pembayaran')
    ->name('admin-pembayaran.')
    ->group(function () {
        Route::livewire('/transaksi', TransaksiIndex::class)->name('transaksi.index');
        Route::livewire('/transaksi/kelola', TransaksiForm::class)->name('transaksi.form');
        Route::livewire('/riwayat', RiwayatPembayaran::class)->name('riwayat');
    });
