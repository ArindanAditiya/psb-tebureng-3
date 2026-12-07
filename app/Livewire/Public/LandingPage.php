<?php

namespace App\Livewire\Public;

use App\Models\InformasiPendaftaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Pendaftaran Santri Baru — Pesantren Tebuireng 3')]
class LandingPage extends Component
{
    #[Url(as: 'q')]
    public string $search = '';

    public function render()
    {
        $query = InformasiPendaftaran::query()->orderBy('id');

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('judul', 'like', $term)
                    ->orWhere('jenis', 'like', $term)
                    ->orWhere('periode', 'like', $term);
            });
        }

        return view('livewire.public.landing-page', [
            'informasiList' => $query->get(),
        ]);
    }
}
