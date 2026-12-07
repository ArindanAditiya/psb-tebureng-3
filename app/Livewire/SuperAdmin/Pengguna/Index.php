<?php

namespace App\Livewire\SuperAdmin\Pengguna;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::super-admin')]
#[Title('Kelola User — Super Admin')]
class Index extends Component
{
    #[Url]
    public string $search = '';

    #[Url]
    public string $role = '';

    public function deleteUser(int $id): void
    {
        if (auth()->id() === $id) {
            return;
        }

        User::whereKey($id)->delete();
    }

    public function render()
    {
        $query = User::query()->orderBy('id');

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('nama', 'like', $term)
                    ->orWhere('username', 'like', $term)
                    ->orWhere('whatsapp', 'like', $term);
            });
        }

        if ($this->role !== '') {
            $query->where('role', User::normalizeRole($this->role));
        }

        return view('livewire.super-admin.pengguna.index', [
            'users' => $query->get(),
        ]);
    }
}
