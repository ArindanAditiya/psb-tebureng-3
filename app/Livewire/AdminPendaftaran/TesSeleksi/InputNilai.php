<?php

namespace App\Livewire\AdminPendaftaran\TesSeleksi;

use App\Models\TesSeleksi;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts::admin-pendaftaran')]
#[Title('Input Nilai Tes Seleksi — Admin Pendaftaran')]
class InputNilai extends Component
{
    #[Url]
    public ?int $id = null;

    #[Validate('required|integer|min:0|max:100')]
    public int|string $membaca = '';

    #[Validate('required|integer|min:0|max:100')]
    public int|string $hafalan = '';

    #[Validate('required|integer|min:0|max:100')]
    public int|string $menulis = '';

    #[Validate('required|integer|min:0|max:100')]
    public int|string $pengetahuan = '';

    public ?TesSeleksi $tes = null;

    public function mount(): void
    {
        $this->tes = $this->id
            ? TesSeleksi::with('pendaftaranAwal')->find($this->id)
            : TesSeleksi::with('pendaftaranAwal')->first();

        if ($this->tes) {
            $this->id = $this->tes->id;
            $this->membaca = $this->tes->membaca ?? '';
            $this->hafalan = $this->tes->hafalan ?? '';
            $this->menulis = $this->tes->menulis ?? '';
            $this->pengetahuan = $this->tes->pengetahuan ?? '';
        }
    }

    public function getEvaluatedStatusProperty(): string
    {
        $m = is_numeric($this->membaca) ? (int) $this->membaca : null;
        $h = is_numeric($this->hafalan) ? (int) $this->hafalan : null;
        $n = is_numeric($this->menulis) ? (int) $this->menulis : null;
        $p = is_numeric($this->pengetahuan) ? (int) $this->pengetahuan : null;

        return TesSeleksi::evaluateStatus($m, $h, $n, $p);
    }

    public function save()
    {
        $this->validate();

        if (! $this->tes) {
            return $this->redirectRoute('admin-pendaftaran.tes-seleksi.index', navigate: true);
        }

        $m = (int) $this->membaca;
        $h = (int) $this->hafalan;
        $n = (int) $this->menulis;
        $p = (int) $this->pengetahuan;

        $this->tes->update([
            'membaca' => $m,
            'hafalan' => $h,
            'menulis' => $n,
            'pengetahuan' => $p,
            'status' => TesSeleksi::evaluateStatus($m, $h, $n, $p),
        ]);

        return $this->redirectRoute('admin-pendaftaran.tes-seleksi.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin-pendaftaran.tes-seleksi.input-nilai');
    }
}
