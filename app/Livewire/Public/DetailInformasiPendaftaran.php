<?php

namespace App\Livewire\Public;

use App\Models\InformasiPendaftaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Detail Informasi Pendaftaran — Pesantren Tebuireng 3')]
class DetailInformasiPendaftaran extends Component
{
    #[Url]
    public ?int $id = null;

    public function selectTab(int $tabId): void
    {
        $this->id = $tabId;
    }

    public function render()
    {
        $items = InformasiPendaftaran::query()->orderBy('id')->get();
        $active = $this->id ? $items->firstWhere('id', $this->id) : null;
        if (! $active) {
            $active = $items->first();
            $this->id = $active?->id;
        }

        return view('livewire.public.detail-informasi-pendaftaran', [
            'items' => $items,
            'activeItem' => $active,
        ]);
    }
}
