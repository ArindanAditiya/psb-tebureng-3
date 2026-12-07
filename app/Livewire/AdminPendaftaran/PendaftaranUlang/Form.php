<?php

namespace App\Livewire\AdminPendaftaran\PendaftaranUlang;

use App\Models\PendaftaranUlang;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts::admin-pendaftaran')]
#[Title('Kelola Pendaftaran Ulang — Admin Pendaftaran')]
class Form extends Component
{
    use WithFileUploads;

    #[Url]
    public ?int $id = null;

    #[Url]
    public string $mode = 'edit';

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

    public ?PendaftaranUlang $record = null;

    public function mount(): void
    {
        if ($this->id) {
            $this->record = PendaftaranUlang::find($this->id);
            if ($this->record) {
                $this->nama_wali = $this->record->nama_wali;
                $this->no_whatsapp = $this->record->no_whatsapp;
                $this->nama_santri = $this->record->nama_santri;
                $this->tanggal_lahir = $this->record->tanggal_lahir ?? '';
                $this->unit_pendidikan = $this->record->unit_pendidikan ?? 'SMP';
            }
        }
    }

    private function applyUpload(array &$payload, $file, string $pathKey, string $nameKey): void
    {
        if ($file) {
            $stored = $file->store('berkas/pendaftaran-ulang', 'public');
            $payload[$pathKey] = '/storage/' . $stored;
            $payload[$nameKey] = $file->getClientOriginalName();
        }
    }

    public function save()
    {
        $this->validate();

        $payload = [
            'nama_wali' => trim($this->nama_wali),
            'no_whatsapp' => trim($this->no_whatsapp),
            'nama_santri' => trim($this->nama_santri),
            'tanggal_lahir' => $this->tanggal_lahir,
            'unit_pendidikan' => $this->unit_pendidikan,
        ];

        $this->applyUpload($payload, $this->ktp, 'ktp_path', 'ktp_name');
        $this->applyUpload($payload, $this->kk, 'kk_path', 'kk_name');
        $this->applyUpload($payload, $this->pasFoto, 'pas_foto_path', 'pas_foto_name');
        $this->applyUpload($payload, $this->aktaKelahiran, 'akta_path', 'akta_name');
        $this->applyUpload($payload, $this->ijazah, 'ijazah_path', 'ijazah_name');

        if ($this->record) {
            $this->record->update($payload);
        } else {
            $payload['status_konfirmasi'] = 'Menunggu konfirmasi';
            $payload['status_pembayaran'] = 'Baru submit';
            PendaftaranUlang::create($payload);
        }

        return $this->redirectRoute('admin-pendaftaran.pendaftaran-ulang.index', navigate: true);
    }

    public function deleteRecord()
    {
        if ($this->record) {
            $this->record->delete();
        }

        return $this->redirectRoute('admin-pendaftaran.pendaftaran-ulang.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin-pendaftaran.pendaftaran-ulang.form');
    }
}
