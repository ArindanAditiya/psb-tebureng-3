<?php

use App\Livewire\Public\DetailInformasiPendaftaran;
use App\Livewire\Public\HasilTesSeleksi;
use App\Livewire\Public\LandingPage;
use App\Livewire\Public\PendaftaranAwalSantri;
use App\Livewire\Public\PendaftaranUlangSantri;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public / Santri Routes (Livewire v4)
|--------------------------------------------------------------------------
*/
Route::livewire('/', LandingPage::class)->name('home');
Route::livewire('/informasi-pendaftaran', DetailInformasiPendaftaran::class)->name('informasi.detail');
Route::livewire('/pendaftaran-awal', PendaftaranAwalSantri::class)->name('pendaftaran-awal');
Route::livewire('/hasil-tes-seleksi', HasilTesSeleksi::class)->name('hasil-tes');
Route::livewire('/pendaftaran-ulang', PendaftaranUlangSantri::class)->name('pendaftaran-ulang');
