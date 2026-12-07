<?php

namespace App\Livewire\SuperAdmin;

use App\Models\InformasiPendaftaran;
use App\Models\PendaftaranAwal;
use App\Models\PendaftaranUlang;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::super-admin')]
#[Title('Dashboard Super Admin — Pesantren Tebuireng 3')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.super-admin.dashboard', [
            'userCount' => User::count(),
            'pendaftarAwalCount' => PendaftaranAwal::count(),
            'pendaftaranUlangCount' => PendaftaranUlang::count(),
            'informasiCount' => InformasiPendaftaran::count(),
        ]);
    }
}
