<?php

namespace App\Livewire\Public;

use App\Models\PendaftaranAwal;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Hasil Ujian Tes Seleksi — Pesantren Tebuireng 3')]
class HasilTesSeleksi extends Component
{
    #[Url]
    public ?int $id = null;

    #[Url]
    public string $q = '';

    public function selectParticipant(int $participantId): void
    {
        $this->id = $participantId;
    }

    public function render()
    {
        $query = PendaftaranAwal::query()->with('tesSeleksi')->orderByDesc('id');

        if (trim($this->q) !== '') {
            $term = '%' . trim($this->q) . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('nama_santri', 'like', $term)
                    ->orWhere('nama_wali', 'like', $term)
                    ->orWhere('no_whatsapp', 'like', $term);
            });
        }

        $candidates = $query->get();
        $selected = $this->id
            ? ($candidates->firstWhere('id', $this->id) ?? PendaftaranAwal::with('tesSeleksi')->find($this->id))
            : $candidates->first();

        $status = $selected?->tesSeleksi?->status ?? 'Belum dinilai';
        $canReregister = str_starts_with(strtolower($status), 'lulus');

        return view('livewire.public.hasil-tes-seleksi', [
            'candidates' => $candidates,
            'selected' => $selected,
            'status' => $status,
            'canReregister' => $canReregister,
        ]);
    }
}
