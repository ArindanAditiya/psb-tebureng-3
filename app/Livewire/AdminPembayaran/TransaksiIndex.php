<?php

namespace App\Livewire\AdminPembayaran;

use App\Models\PendaftaranUlang;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin-pembayaran')]
#[Title('Transaksi Pembayaran Pendaftaran — Admin Pembayaran')]
class TransaksiIndex extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    public function render()
    {
        $query = PendaftaranUlang::query()->orderByDesc('id');

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('nama_santri', 'like', $term)
                    ->orWhere('nama_wali', 'like', $term)
                    ->orWhere('no_whatsapp', 'like', $term);
            });
        }

        if ($this->status !== '') {
            $query->where('status_pembayaran', $this->status);
        }

        return view('livewire.admin-pembayaran.transaksi-index', [
            'transactions' => $query->get(),
        ]);
    }
}
