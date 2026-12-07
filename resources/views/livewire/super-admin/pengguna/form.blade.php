<div class="flex-1 flex flex-col min-w-0" x-data="{ showPass: false, showConfirm: false }">
  <header class="px-6 sm:px-10 lg:px-14 pt-6 pb-4 flex items-center justify-between gap-4">
    <div class="flex items-center gap-4 min-w-0">
      <button type="button" @click="mobileSidebarOpen = true" aria-label="Buka navigasi" class="md:hidden p-2 rounded-md border border-gold-border text-forest">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      <a href="{{ route('super-admin.pengguna.index') }}" wire:navigate aria-label="Kembali ke kelola pengguna" class="text-gold hover:text-forest">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
          <circle cx="12" cy="8" r="3.5" />
          <path stroke-linecap="round" d="M5 20a7 7 0 0114 0" />
        </svg>
      </a>
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight">Kelola user - create/update</h1>
    </div>
    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
      @csrf
      <button type="submit" aria-label="Keluar" class="p-2 text-gold hover:text-forest transition">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
        </svg>
      </button>
    </form>
  </header>

  <main class="flex-1 px-6 sm:px-10 lg:px-14 py-8">
    <form wire:submit="save" class="max-w-lg mx-auto space-y-4">
      <div>
        <label for="nama" class="block text-xs font-medium text-ink mb-1.5">Nama</label>
        <input id="nama" wire:model="nama" type="text" placeholder="Masukkan nama lengkap"
               class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest" />
        @error('nama') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="username" class="block text-xs font-medium text-ink mb-1.5">Username</label>
        <input id="username" wire:model="username" type="text" placeholder="Masukkan username"
               class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest" />
        @error('username') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="whatsapp" class="block text-xs font-medium text-ink mb-1.5">Nomor WhatsApp</label>
        <input id="whatsapp" wire:model="whatsapp" type="tel" placeholder="08xxxxxxxxxx"
               class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest" />
        @error('whatsapp') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="role" class="block text-xs font-medium text-ink mb-1.5">Role</label>
        <div class="relative">
          <select id="role" wire:model="role"
                  class="w-full appearance-none px-4 py-3 pr-10 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest">
            <option value="Admin Pembayaran">Admin Pembayaran</option>
            <option value="Super Admin">Super Admin</option>
            <option value="Admin Pendaftaran">Admin Pendaftaran</option>
          </select>
          <svg class="w-4 h-4 text-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </div>
        @error('role') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="password" class="block text-xs font-medium text-ink mb-1.5">Password {{ $id ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <div class="relative">
          <input id="password" wire:model="password" :type="showPass ? 'text' : 'password'" placeholder="Minimal 6 karakter"
                 class="w-full pl-4 pr-10 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest" />
          <button type="button" @click="showPass = !showPass" aria-label="Tampilkan password"
                  class="absolute inset-y-0 right-3.5 flex items-center text-gold hover:text-forest">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z" />
              <circle cx="12" cy="12" r="2.5" />
            </svg>
          </button>
        </div>
        @error('password') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="password_confirm" class="block text-xs font-medium text-ink mb-1.5">Ulangi password</label>
        <div class="relative">
          <input id="password_confirm" wire:model="password_confirmation" :type="showConfirm ? 'text' : 'password'" placeholder="Ulangi password"
                 class="w-full pl-4 pr-10 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest" />
          <button type="button" @click="showConfirm = !showConfirm" aria-label="Tampilkan konfirmasi password"
                  class="absolute inset-y-0 right-3.5 flex items-center text-gold hover:text-forest">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z" />
              <circle cx="12" cy="12" r="2.5" />
            </svg>
          </button>
        </div>
      </div>

      <div class="pt-3">
        <button type="submit"
                wire:loading.attr="disabled"
                class="inline-flex items-center gap-4 px-5 py-3 rounded-md bg-forest text-white text-xs font-semibold hover:bg-forest-dark transition disabled:opacity-60">
          <span>Tambahkan / update</span>
          <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
          </svg>
        </button>
      </div>
    </form>
  </main>
</div>
