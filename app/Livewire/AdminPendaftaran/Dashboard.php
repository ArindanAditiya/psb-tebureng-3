<?php

namespace App\Livewire\AdminPendaftaran;

use App\Models\PendaftaranAwal;
use App\Models\PendaftaranUlang;
use App\Models\TesSeleksi;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::admin-pendaftaran')]
#[Title('Dashboard Admin Pendaftaran — Pesantren Tebuireng 3')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin-pendaftaran.dashboard', [
            'awalCount' => PendaftaranAwal::count(),
            'ulangCount' => PendaftaranUlang::count(),
            'tesCount' => TesSeleksi::count(),
        ]);
    }
}
