<?php

namespace App\Livewire\AdminPendaftaran\TesSeleksi;

use App\Models\TesSeleksi;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin-pendaftaran')]
#[Title('Pelaksanaan Tes Seleksi — Admin Pendaftaran')]
class Index extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    public function render()
    {
        $query = TesSeleksi::query()
            ->with('pendaftaranAwal')
            ->orderByDesc('id');

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->whereHas('pendaftaranAwal', function ($sub) use ($term) {
                $sub->where('nama_santri', 'like', $term)
                    ->orWhere('nama_wali', 'like', $term);
            });
        }

        if ($this->status !== '') {
            $query->where('status', $this->status);
        }

        return view('livewire.admin-pendaftaran.tes-seleksi.index', [
            'rows' => $query->get(),
        ]);
    }
}
