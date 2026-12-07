<?php

namespace App\Livewire\SuperAdmin\Biaya;

use App\Models\BiayaPendaftaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::super-admin')]
#[Title('Detail Biaya Pendaftaran — Super Admin')]
class Show extends Component
{
    #[Url]
    public ?int $id = null;

    public function render()
    {
        $biaya = $this->id ? BiayaPendaftaran::find($this->id) : BiayaPendaftaran::first();

        return view('livewire.super-admin.biaya.show', [
            'biaya' => $biaya,
        ]);
    }
}
