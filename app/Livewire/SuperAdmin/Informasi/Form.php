<?php

namespace App\Livewire\SuperAdmin\Informasi;

use App\Models\InformasiPendaftaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts::super-admin')]
#[Title('Kelola Informasi Pendaftaran (Create/Update) — Super Admin')]
class Form extends Component
{
    #[Url]
    public ?int $id = null;

    #[Validate('required|string|max:200')]
    public string $judul = '';

    #[Validate('required|string|max:30')]
    public string $periode = '2025/2026';

    #[Validate('required|string|max:100')]
    public string $jenis = 'Panduan pendaftaran';

    #[Validate('required|string')]
    public string $isi_html = '<p class="font-bold text-forest mb-2">Alur pendaftaran santri baru</p><p class="mb-3">Lengkapi data wali dan calon santri melalui formulir pendaftaran awal.</p>';

    public function mount(): void
    {
        if ($this->id) {
            $info = InformasiPendaftaran::find($this->id);
            if ($info) {
                $this->judul = $info->judul;
                $this->periode = $info->periode;
                $this->jenis = $info->jenis;
                $this->isi_html = $info->isi_html;
            }
        }
    }

    public function save()
    {
        $this->validate();

        $payload = [
            'judul' => trim($this->judul),
            'periode' => $this->periode,
            'jenis' => $this->jenis,
            'isi_html' => $this->isi_html,
        ];

        if ($this->id) {
            InformasiPendaftaran::whereKey($this->id)->update($payload);
        } else {
            InformasiPendaftaran::create($payload);
        }

        return $this->redirectRoute('super-admin.informasi.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.super-admin.informasi.form');
    }
}
