<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts::guest')]
#[Title('Login Admin — Pesantren Tebuireng 3')]
class LoginAdmin extends Component
{
    #[Validate('required|string')]
    public string $nama = '';

    #[Validate('required|string')]
    public string $whatsapp = '';

    public bool $remember = false;

    public string $authError = '';

    public function fillDemo(string $nama, string $whatsapp): void
    {
        $this->nama = $nama;
        $this->whatsapp = $whatsapp;
        $this->authError = '';
        $this->resetValidation();
    }

    public function login(): void
    {
        $this->authError = '';
        $this->validate();
        $this->ensureIsNotRateLimited();

        $identifier = strtolower(trim($this->nama));
        $normalizedWa = preg_replace('/[^0-9]/', '', $this->whatsapp);

        $user = User::query()
            ->whereRaw('LOWER(nama) = ? OR LOWER(username) = ? OR LOWER(email) = ?', [$identifier, $identifier, $identifier])
            ->get()
            ->first(function (User $candidate) use ($normalizedWa) {
                return $normalizedWa !== '' && preg_replace('/[^0-9]/', '', (string) $candidate->whatsapp) === $normalizedWa;
            });

        if (! $user) {
            RateLimiter::hit($this->throttleKey());
            $this->authError = 'Nama/username atau nomor WhatsApp admin tidak ditemukan.';

            return;
        }

        RateLimiter::clear($this->throttleKey());

        Auth::guard('web')->login($user, $this->remember);
        Session::regenerate();

        $this->redirectIntended(
            default: route($user->dashboardRouteName(), absolute: false),
            navigate: true
        );
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());
        $message = __('auth.throttle', [
            'seconds' => $seconds,
            'minutes' => ceil($seconds / 60),
        ]);

        $this->authError = $message;

        throw ValidationException::withMessages([
            'nama' => $message,
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->nama).'|'.request()->ip());
    }

    public function render()
    {
        return view('livewire.auth.login-admin');
    }
}
