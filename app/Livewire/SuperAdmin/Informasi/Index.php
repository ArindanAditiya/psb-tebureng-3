<?php

namespace App\Livewire\SuperAdmin\Informasi;

use App\Models\InformasiPendaftaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::super-admin')]
#[Title('Kelola Informasi Pendaftaran — Super Admin')]
class Index extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $jenis = '';

    public function deleteInfo(int $id): void
    {
        InformasiPendaftaran::whereKey($id)->delete();
    }

    public function render()
    {
        $query = InformasiPendaftaran::query()->orderBy('id');

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('judul', 'like', $term)
                    ->orWhere('jenis', 'like', $term)
                    ->orWhere('periode', 'like', $term);
            });
        }

        if ($this->jenis !== '') {
            $query->where('jenis', $this->jenis);
        }

        return view('livewire.super-admin.informasi.index', [
            'items' => $query->get(),
        ]);
    }
}
