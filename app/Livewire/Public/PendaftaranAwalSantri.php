<?php

namespace App\Livewire\Public;

use App\Models\PendaftaranAwal;
use App\Models\TesSeleksi;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts::app')]
#[Title('Pendaftaran Awal Santri — Pesantren Tebuireng 3')]
class PendaftaranAwalSantri extends Component
{
    use WithFileUploads;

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
    public $pasFoto = null;

    public function submit()
    {
        $this->validate();

        $pasFotoPath = null;
        $pasFotoName = null;
        if ($this->pasFoto) {
            $stored = $this->pasFoto->store('berkas/pendaftaran-awal', 'public');
            $pasFotoPath = '/storage/' . $stored;
            $pasFotoName = $this->pasFoto->getClientOriginalName();
        }

        $pendaftaran = PendaftaranAwal::create([
            'nama_wali' => trim($this->nama_wali),
            'no_whatsapp' => trim($this->no_whatsapp),
            'nama_santri' => trim($this->nama_santri),
            'tanggal_lahir' => $this->tanggal_lahir,
            'unit_pendidikan' => $this->unit_pendidikan,
            'pas_foto_path' => $pasFotoPath,
            'pas_foto_name' => $pasFotoName,
        ]);

        TesSeleksi::create([
            'pendaftaran_awal_id' => $pendaftaran->id,
            'status' => 'Belum dinilai',
        ]);

        return $this->redirectRoute('hasil-tes', ['id' => $pendaftaran->id], navigate: true);
    }

    public function render()
    {
        return view('livewire.public.pendaftaran-awal-santri');
    }
}
