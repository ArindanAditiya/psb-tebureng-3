<?php

namespace App\Livewire\AdminPendaftaran\PendaftaranUlang;

use App\Models\PendaftaranUlang;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin-pendaftaran')]
#[Title('Data Pendaftaran Ulang — Admin Pendaftaran')]
class Index extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    public function deleteRecord(int $id): void
    {
        PendaftaranUlang::whereKey($id)->delete();
    }

    public function render()
    {
        $query = PendaftaranUlang::query()->orderByDesc('id');

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('nama_santri', 'like', $term)
                    ->orWhere('nama_wali', 'like', $term);
            });
        }

        if ($this->status !== '') {
            $query->where('status_konfirmasi', $this->status);
        }

        return view('livewire.admin-pendaftaran.pendaftaran-ulang.index', [
            'records' => $query->get(),
        ]);
    }
}
