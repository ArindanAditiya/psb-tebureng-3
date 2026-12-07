<?php

namespace App\Livewire\AdminPendaftaran\PendaftaranAwal;

use App\Models\PendaftaranAwal;
use App\Models\TesSeleksi;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts::admin-pendaftaran')]
#[Title('Kelola Pendaftaran Awal — Admin Pendaftaran')]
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
    public $pasFoto = null;

    public ?string $existingPasFotoName = null;

    public function mount(): void
    {
        if ($this->id) {
            $item = PendaftaranAwal::find($this->id);
            if ($item) {
                $this->nama_wali = $item->nama_wali;
                $this->no_whatsapp = $item->no_whatsapp;
                $this->nama_santri = $item->nama_santri;
                $this->tanggal_lahir = $item->tanggal_lahir ?? '';
                $this->unit_pendidikan = $item->unit_pendidikan ?? 'SMP';
                $this->existingPasFotoName = $item->pas_foto_name;
            }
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

        if ($this->pasFoto) {
            $stored = $this->pasFoto->store('berkas/pendaftaran-awal', 'public');
            $payload['pas_foto_path'] = '/storage/' . $stored;
            $payload['pas_foto_name'] = $this->pasFoto->getClientOriginalName();
        }

        if ($this->id) {
            PendaftaranAwal::whereKey($this->id)->update($payload);
        } else {
            $created = PendaftaranAwal::create($payload);
            TesSeleksi::create([
                'pendaftaran_awal_id' => $created->id,
                'status' => 'Belum dinilai',
            ]);
        }

        return $this->redirectRoute('admin-pendaftaran.pendaftaran-awal.index', navigate: true);
    }

    public function deleteRecord()
    {
        if ($this->id) {
            PendaftaranAwal::whereKey($this->id)->delete();
        }

        return $this->redirectRoute('admin-pendaftaran.pendaftaran-awal.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin-pendaftaran.pendaftaran-awal.form');
    }
}
