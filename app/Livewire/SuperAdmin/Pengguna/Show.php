<?php

namespace App\Livewire\SuperAdmin\Pengguna;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::super-admin')]
#[Title('Detail User — Super Admin')]
class Show extends Component
{
    #[Url]
    public ?int $id = null;

    public function render()
    {
        $user = $this->id ? User::find($this->id) : User::first();

        return view('livewire.super-admin.pengguna.show', [
            'user' => $user,
        ]);
    }
}
