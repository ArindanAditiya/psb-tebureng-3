<?php

namespace App\Livewire\SuperAdmin\Biaya;

use App\Models\BiayaPendaftaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts::super-admin')]
#[Title('Edit Biaya Pendaftaran — Super Admin')]
class Edit extends Component
{
    #[Url]
    public ?int $id = null;

    #[Validate('required|string|max:30')]
    public string $periode = '2025/2026';

    #[Validate('required|string|max:150')]
    public string $untuk = 'Pesantren';

    #[Validate('required|string|max:50')]
    public string $nominal = 'Rp 1.000.000';

    public function mount(): void
    {
        if ($this->id) {
            $biaya = BiayaPendaftaran::find($this->id);
            if ($biaya) {
                $this->periode = $biaya->periode;
                $this->untuk = $biaya->untuk;
                $this->nominal = BiayaPendaftaran::formatRupiah($biaya->nominal);
            }
        }
    }

    public function save()
    {
        $this->validate();

        $parsed = BiayaPendaftaran::parseRupiah($this->nominal);
        if ($parsed <= 0) {
            $this->addError('nominal', 'Nominal pembayaran harus lebih dari Rp 0.');

            return null;
        }

        $payload = [
            'periode' => $this->periode,
            'untuk' => $this->untuk,
            'nominal' => $parsed,
        ];

        if ($this->id) {
            BiayaPendaftaran::whereKey($this->id)->update($payload);
        } else {
            BiayaPendaftaran::create($payload);
        }

        return $this->redirectRoute('super-admin.biaya.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.super-admin.biaya.edit');
    }
}
