<?php

namespace App\Livewire\SuperAdmin\Biaya;

use App\Models\BiayaPendaftaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::super-admin')]
#[Title('Kelola Biaya Pendaftaran — Super Admin')]
class Index extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $periode = '';

    public function deleteBiaya(int $id): void
    {
        BiayaPendaftaran::whereKey($id)->delete();
    }

    public function render()
    {
        $query = BiayaPendaftaran::query()->orderBy('id');

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('untuk', 'like', $term)
                    ->orWhere('periode', 'like', $term);
            });
        }

        if ($this->periode !== '') {
            $query->where('periode', $this->periode);
        }

        return view('livewire.super-admin.biaya.index', [
            'items' => $query->get(),
        ]);
    }
}
