<?php

namespace App\Livewire\AdminPembayaran;

use App\Models\BiayaPendaftaran;
use App\Models\PendaftaranUlang;
use App\Models\RiwayatPembayaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin-pembayaran')]
#[Title('Riwayat Pembayaran — Admin Pembayaran')]
class RiwayatPembayaran extends Component
{
    #[Url]
    public ?int $id = null;

    public function deleteEntry(int $entryId): void
    {
        $entry = RiwayatPembayaran::find($entryId);
        if (! $entry) {
            return;
        }

        $parentId = $entry->pendaftaran_ulang_id;
        $entry->delete();

        $parent = PendaftaranUlang::with('riwayatPembayaran')->find($parentId);
        if ($parent) {
            $totalFee = BiayaPendaftaran::currentRegulerNominal();
            $totalPaid = (int) $parent->riwayatPembayaran->sum('nominal');

            if ($totalPaid >= $totalFee && $totalFee > 0) {
                $parent->update([
                    'status_pembayaran' => 'Terkonfirmasi',
                    'status_konfirmasi' => 'Dikonfirmasi',
                ]);
            } elseif ($totalPaid > 0) {
                $parent->update([
                    'status_pembayaran' => 'Menunggak',
                    'status_konfirmasi' => 'Menunggu konfirmasi',
                ]);
            } else {
                $parent->update([
                    'status_pembayaran' => 'Baru submit',
                    'status_konfirmasi' => 'Menunggu konfirmasi',
                ]);
            }
        }
    }

    public function render()
    {
        $pendaftaran = $this->id
            ? PendaftaranUlang::with(['riwayatPembayaran' => fn ($q) => $q->orderBy('id')])->find($this->id)
            : PendaftaranUlang::with(['riwayatPembayaran' => fn ($q) => $q->orderBy('id')])->first();

        return view('livewire.admin-pembayaran.riwayat-pembayaran', [
            'pendaftaran' => $pendaftaran,
            'entries' => $pendaftaran?->riwayatPembayaran ?? collect(),
        ]);
    }
}
