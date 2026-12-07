<?php

namespace App\Livewire\AdminPembayaran;

use App\Models\BiayaPendaftaran;
use App\Models\PendaftaranUlang;
use App\Models\RiwayatPembayaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts::admin-pembayaran')]
#[Title('Kelola Transaksi Pembayaran — Admin Pembayaran')]
class TransaksiForm extends Component
{
    #[Url]
    public ?int $id = null;

    #[Validate('required|string|max:150')]
    public string $nama_wali = '';

    #[Validate('required|string|min:8|max:30')]
    public string $no_whatsapp = '';

    #[Validate('required|string|max:150')]
    public string $nama_santri = '';

    #[Validate('required|date')]
    public string $tanggal_lahir = '';

    #[Validate('required|in:SMP,SMA,MA')]
    public string $unit_pendidikan = 'SMP';

    #[Validate('required|in:Baru submit,Menunggak,Terkonfirmasi')]
    public string $status_pembayaran = 'Baru submit';

    public string $nominal_pembayaran = '';

    public ?PendaftaranUlang $record = null;

    public function mount(): void
    {
        $this->record = $this->id
            ? PendaftaranUlang::with('riwayatPembayaran')->find($this->id)
            : PendaftaranUlang::with('riwayatPembayaran')->first();

        if ($this->record) {
            $this->id = $this->record->id;
            $this->nama_wali = $this->record->nama_wali;
            $this->no_whatsapp = $this->record->no_whatsapp;
            $this->nama_santri = $this->record->nama_santri;
            $this->tanggal_lahir = $this->record->tanggal_lahir ?? '';
            $this->unit_pendidikan = $this->record->unit_pendidikan ?? 'SMP';
            $this->status_pembayaran = $this->record->status_pembayaran ?? 'Baru submit';
        }
    }

    public function save()
    {
        $this->validate();

        $totalFee = BiayaPendaftaran::currentRegulerNominal();
        $paidAmount = BiayaPendaftaran::parseRupiah($this->nominal_pembayaran);

        $statusKonfirmasi = $this->status_pembayaran === 'Terkonfirmasi'
            ? 'Dikonfirmasi'
            : 'Menunggu konfirmasi';

        $payload = [
            'nama_wali' => trim($this->nama_wali),
            'no_whatsapp' => trim($this->no_whatsapp),
            'nama_santri' => trim($this->nama_santri),
            'tanggal_lahir' => $this->tanggal_lahir,
            'unit_pendidikan' => $this->unit_pendidikan,
            'status_pembayaran' => $this->status_pembayaran,
            'status_konfirmasi' => $statusKonfirmasi,
        ];

        if ($this->record) {
            $this->record->update($payload);
            $target = $this->record;
        } else {
            $target = PendaftaranUlang::create($payload);
            $this->id = $target->id;
        }

        if ($paidAmount > 0) {
            $previousPaid = (int) $target->riwayatPembayaran()->sum('nominal');
            $remaining = max(0, $totalFee - ($previousPaid + $paidAmount));

            if ($remaining === 0 && $this->status_pembayaran === 'Baru submit') {
                $target->update([
                    'status_pembayaran' => 'Terkonfirmasi',
                    'status_konfirmasi' => 'Dikonfirmasi',
                ]);
                $this->status_pembayaran = 'Terkonfirmasi';
            }

            RiwayatPembayaran::create([
                'pendaftaran_ulang_id' => $target->id,
                'nominal' => $paidAmount,
                'tunggakan' => $remaining,
                'tanggal_pembayaran' => now()->translatedFormat('d F Y'),
                'status_konfirmasi' => $target->status_pembayaran,
                'bukti_path' => $target->bukti_pembayaran_path ?? '/assets/images/santri-hall.jpg',
                'bukti_name' => $target->bukti_pembayaran_name ?? 'bukti_pembayaran.jpg',
            ]);
        }

        return $this->redirectRoute('admin-pembayaran.transaksi.index', navigate: true);
    }

    public function deleteTransaction()
    {
        if ($this->record) {
            $this->record->delete();
        }

        return $this->redirectRoute('admin-pembayaran.transaksi.index', navigate: true);
    }

    public function render()
    {
        $totalFee = BiayaPendaftaran::currentRegulerNominal();
        $totalPaid = $this->record ? (int) $this->record->riwayatPembayaran()->sum('nominal') : 0;
        $remaining = max(0, $totalFee - $totalPaid);

        return view('livewire.admin-pembayaran.transaksi-form', [
            'totalFee' => $totalFee,
            'totalPaid' => $totalPaid,
            'remaining' => $remaining,
        ]);
    }
}
