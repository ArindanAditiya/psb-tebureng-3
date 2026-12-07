<?php

namespace App\Livewire\SuperAdmin\Informasi;

use App\Models\InformasiPendaftaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::super-admin')]
#[Title('Detail Informasi Pendaftaran — Super Admin')]
class Show extends Component
{
    #[Url]
    public ?int $id = null;

    public function render()
    {
        $info = $this->id ? InformasiPendaftaran::find($this->id) : InformasiPendaftaran::first();

        return view('livewire.super-admin.informasi.show', [
            'info' => $info,
        ]);
    }
}
