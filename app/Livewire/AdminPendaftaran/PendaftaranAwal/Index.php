<?php

namespace App\Livewire\AdminPendaftaran\PendaftaranAwal;

use App\Models\PendaftaranAwal;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin-pendaftaran')]
#[Title('Data Pendaftaran Awal — Admin Pendaftaran')]
class Index extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $unit = '';

    public function deleteRecord(int $id): void
    {
        PendaftaranAwal::whereKey($id)->delete();
    }

    public function render()
    {
        $query = PendaftaranAwal::query()->orderByDesc('id');

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('nama_santri', 'like', $term)
                    ->orWhere('nama_wali', 'like', $term)
                    ->orWhere('no_whatsapp', 'like', $term);
            });
        }

        if ($this->unit !== '') {
            $query->where('unit_pendidikan', $this->unit);
        }

        return view('livewire.admin-pendaftaran.pendaftaran-awal.index', [
            'records' => $query->get(),
        ]);
    }
}
