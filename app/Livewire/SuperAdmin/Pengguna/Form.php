<?php

namespace App\Livewire\SuperAdmin\Pengguna;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::super-admin')]
#[Title('Kelola User (Create/Update) — Super Admin')]
class Form extends Component
{
    #[Url]
    public ?int $id = null;

    public string $nama = '';
    public string $username = '';
    public string $whatsapp = '';
    public string $role = 'Admin Pembayaran';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(): void
    {
        if ($this->id) {
            $user = User::find($this->id);
            if ($user) {
                $this->nama = $user->nama;
                $this->username = $user->username;
                $this->whatsapp = $user->whatsapp;
                $this->role = $user->roleLabel();
            }
        }
    }

    public function save()
    {
        $validated = $this->validate([
            'nama' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($this->id)],
            'whatsapp' => ['required', 'string', 'min:8', 'max:30'],
            'role' => ['required', 'string'],
            'password' => $this->id
                ? ['nullable', 'string', 'min:6', 'confirmed']
                : ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $payload = [
            'nama' => trim($validated['nama']),
            'username' => trim($validated['username']),
            'whatsapp' => trim($validated['whatsapp']),
            'role' => User::normalizeRole($validated['role']),
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        if ($this->id) {
            User::whereKey($this->id)->update($payload);
        } else {
            $payload['email'] = strtolower($payload['username']).'@tebuireng3.sch.id';
            $payload['email_verified_at'] = now();
            User::create($payload);
        }

        return $this->redirectRoute('super-admin.pengguna.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.super-admin.pengguna.form');
    }
}
