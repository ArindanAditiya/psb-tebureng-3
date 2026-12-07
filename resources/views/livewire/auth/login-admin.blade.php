<div class="min-h-screen grid lg:grid-cols-12">

  <!-- Left Visual Panel -->
  <aside class="lg:col-span-5 relative min-h-[280px] lg:min-h-screen flex flex-col justify-between p-8 sm:p-10 bg-forest-dark text-white overflow-hidden">
    <img src="/assets/images/santri-hall.jpg"
         alt="Santri Pesantren Tebuireng 3"
         class="absolute inset-0 w-full h-full object-cover" />
    <div class="absolute inset-0 bg-forest/75"></div>

    <div class="relative z-10 flex items-center gap-3">
      <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3">
        <img src="/assets/images/logo-tebuireng-3.svg" alt="Logo Pesantren Tebuireng 3" class="w-11 h-11 object-contain" />
        <div class="leading-tight">
          <span class="block text-[11px] tracking-[0.14em] uppercase text-white/85 font-medium">PESANTREN</span>
          <span class="block text-sm font-bold tracking-wide uppercase">TEBUIRENG 3</span>
        </div>
      </a>
    </div>

    <div class="relative z-10 max-w-sm mt-12 lg:mt-0">
      <h2 class="text-3xl sm:text-4xl font-bold leading-tight tracking-tight mb-3">
        Khidmah dalam setiap langkah.
      </h2>
      <p class="text-sm text-white/85 leading-relaxed">
        Kelola pendaftaran santri dengan tertib, amanah, dan profesional.
      </p>
    </div>
  </aside>

  <!-- Right Login Form Panel -->
  <main class="lg:col-span-7 flex items-center justify-center px-6 sm:px-12 py-12 bg-cream">
    <div class="w-full max-w-md">
      <p class="text-[11px] font-bold tracking-[0.08em] uppercase text-forest mb-1.5">AKSES INTERNAL PESANTREN</p>
      <h1 class="text-3xl font-bold text-forest tracking-tight mb-2">Selamat datang kembali</h1>
      <p class="text-sm text-ink/75 mb-6">Masuk untuk mengelola pendaftaran santri.</p>

      <form wire:submit="login"
            class="rounded-xl border border-gold-border bg-cream p-6 space-y-4">

        @if ($authError)
          <div class="rounded-md bg-red-50 border border-red-200 px-3.5 py-2.5 text-xs text-red-700 font-medium">
            {{ $authError }}
          </div>
        @endif

        <div>
          <label for="admin_name" class="block text-xs font-medium text-ink mb-1.5">Nama</label>
          <div class="relative">
            <input id="admin_name" wire:model="nama" type="text"
                   placeholder="Masukkan nama admin"
                   class="w-full pl-4 pr-10 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink placeholder:text-ink/50 focus:outline-none focus:border-forest" />
            <span class="absolute inset-y-0 right-3.5 flex items-center pointer-events-none text-gold">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                <circle cx="12" cy="8" r="3.5" />
                <path stroke-linecap="round" d="M5 20a7 7 0 0114 0" />
              </svg>
            </span>
          </div>
          @error('nama') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="admin_wa" class="block text-xs font-medium text-ink mb-1.5">Nomor WhatsApp</label>
          <input id="admin_wa" wire:model="whatsapp" type="tel"
                 placeholder="Masukkan nomor WhatsApp"
                 class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink placeholder:text-ink/50 focus:outline-none focus:border-forest" />
          @error('whatsapp') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
        </div>

        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none pt-0.5">
          <input type="checkbox" wire:model="remember"
                 class="w-4 h-4 rounded border-gold-border text-forest focus:ring-forest" />
          <span class="text-xs text-ink/85">Ingat saya</span>
        </label>

        <button type="submit"
                wire:loading.attr="disabled"
                class="w-full inline-flex items-center justify-center gap-2.5 px-5 py-3 rounded-md bg-forest text-white text-xs font-semibold hover:bg-forest-dark transition disabled:opacity-60">
          <span wire:loading.remove>Login</span>
          <span wire:loading>Memproses...</span>
          <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
          </svg>
        </button>
      </form>

      <div class="mt-6 space-y-3 text-xs text-ink/75">
        <p>
          Khusus
          <button type="button" wire:click="fillDemo('Ahmad Fauzi', '081111111111')" class="font-semibold text-forest hover:underline">Super Admin</button>,
          <button type="button" wire:click="fillDemo('Muhammad Yusuf', '082222222222')" class="font-semibold text-forest hover:underline">Admin Pembayaran</button>,
          dan
          <button type="button" wire:click="fillDemo('Siti Aminah', '083333333333')" class="font-semibold text-forest hover:underline">Admin Pendaftaran</button>.
        </p>
        <p class="text-ink/60">&copy; Pesantren Tebuireng 3</p>
      </div>
    </div>
  </main>

</div>
