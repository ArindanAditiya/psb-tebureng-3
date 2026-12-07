<?php

namespace App\Livewire\Public;

use App\Models\BiayaPendaftaran;
use App\Models\PendaftaranAwal;
use App\Models\PendaftaranUlang;
use App\Models\RiwayatPembayaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts::app')]
#[Title('Pendaftaran Ulang Santri — Pesantren Tebuireng 3')]
class PendaftaranUlangSantri extends Component
{
    use WithFileUploads;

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
    public string $unit_pendidikan = '';

    #[Validate('nullable|image|max:4096')]
    public $ktp = null;

    #[Validate('nullable|image|max:4096')]
    public $kk = null;

    #[Validate('nullable|image|max:4096')]
    public $pasFoto = null;

    #[Validate('nullable|image|max:4096')]
    public $aktaKelahiran = null;

    #[Validate('nullable|image|max:4096')]
    public $ijazah = null;

    #[Validate('nullable|image|max:4096')]
    public $buktiPembayaran = null;

    public function mount(): void
    {
        if ($this->id) {
            $awal = PendaftaranAwal::find($this->id);
            if ($awal) {
                $this->nama_wali = $awal->nama_wali;
                $this->no_whatsapp = $awal->no_whatsapp;
                $this->nama_santri = $awal->nama_santri;
                $this->tanggal_lahir = $awal->tanggal_lahir ?? '';
                $this->unit_pendidikan = $awal->unit_pendidikan ?? '';
            }
        }
    }

    private function storeUploaded($file, string $subdir): array
    {
        if (! $file) {
            return [null, null];
        }

        $stored = $file->store('berkas/' . $subdir, 'public');

        return ['/storage/' . $stored, $file->getClientOriginalName()];
    }

    public function submit()
    {
        $this->validate();

        [$ktpPath, $ktpName] = $this->storeUploaded($this->ktp, 'pendaftaran-ulang');
        [$kkPath, $kkName] = $this->storeUploaded($this->kk, 'pendaftaran-ulang');
        [$pasPath, $pasName] = $this->storeUploaded($this->pasFoto, 'pendaftaran-ulang');
        [$aktaPath, $aktaName] = $this->storeUploaded($this->aktaKelahiran, 'pendaftaran-ulang');
        [$ijazahPath, $ijazahName] = $this->storeUploaded($this->ijazah, 'pendaftaran-ulang');
        [$buktiPath, $buktiName] = $this->storeUploaded($this->buktiPembayaran, 'pembayaran');

        $record = PendaftaranUlang::create([
            'pendaftaran_awal_id' => $this->id,
            'nama_wali' => trim($this->nama_wali),
            'no_whatsapp' => trim($this->no_whatsapp),
            'nama_santri' => trim($this->nama_santri),
            'tanggal_lahir' => $this->tanggal_lahir,
            'unit_pendidikan' => $this->unit_pendidikan,
            'ktp_path' => $ktpPath,
            'ktp_name' => $ktpName,
            'kk_path' => $kkPath,
            'kk_name' => $kkName,
            'pas_foto_path' => $pasPath,
            'pas_foto_name' => $pasName,
            'akta_path' => $aktaPath,
            'akta_name' => $aktaName,
            'ijazah_path' => $ijazahPath,
            'ijazah_name' => $ijazahName,
            'bukti_pembayaran_path' => $buktiPath,
            'bukti_pembayaran_name' => $buktiName,
            'status_konfirmasi' => 'Menunggu konfirmasi',
            'status_pembayaran' => 'Baru submit',
        ]);

        if ($buktiPath) {
            $nominalTotal = BiayaPendaftaran::currentRegulerNominal();
            RiwayatPembayaran::create([
                'pendaftaran_ulang_id' => $record->id,
                'nominal' => 0,
                'tunggakan' => $nominalTotal,
                'tanggal_pembayaran' => now()->translatedFormat('d F Y'),
                'status_konfirmasi' => 'Baru submit',
                'bukti_path' => $buktiPath,
                'bukti_name' => $buktiName ?? 'bukti_pembayaran.jpg',
            ]);
        }

        session()->flash('status_pendaftaran_ulang', 'Berkas pendaftaran ulang berhasil dikirim dan menunggu verifikasi.');

        return $this->redirectRoute('home', navigate: true);
    }

    public function render()
    {
        return view('livewire.public.pendaftaran-ulang-santri', [
            'nominalReguler' => BiayaPendaftaran::currentRegulerNominal(),
        ]);
    }
}
