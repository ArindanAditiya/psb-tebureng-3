<div class="flex-1 flex flex-col min-w-0">
  <header class="px-6 sm:px-10 lg:px-14 pt-6 pb-4 flex items-center justify-between gap-4">
    <div class="flex items-center gap-4 min-w-0">
      <button type="button" @click="mobileSidebarOpen = true" aria-label="Buka navigasi" class="md:hidden p-2 rounded-md border border-gold-border text-forest">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      <svg class="w-6 h-6 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
      </svg>
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight truncate">Selamat Datang Super Admin</h1>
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
    <!-- 4 Metric Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 max-w-2xl mb-12">
      <div class="flex flex-col justify-end">
        <p class="text-sm font-medium text-ink mb-2.5 leading-snug">Jumlah user</p>
        <div class="aspect-square rounded-md border border-gold-border bg-cream flex items-center justify-center">
          <span class="text-3xl sm:text-4xl font-bold text-forest tabular-nums">{{ $userCount }}</span>
        </div>
      </div>
      <div class="flex flex-col justify-end">
        <p class="text-sm font-medium text-ink mb-2.5 leading-snug">Jumlah pendaftar awal</p>
        <div class="aspect-square rounded-md border border-gold-border bg-cream flex items-center justify-center">
          <span class="text-3xl sm:text-4xl font-bold text-forest tabular-nums">{{ $pendaftarAwalCount }}</span>
        </div>
      </div>
      <div class="flex flex-col justify-end">
        <p class="text-sm font-medium text-ink mb-2.5 leading-snug">Jumlah pendaftaran ulang</p>
        <div class="aspect-square rounded-md border border-gold-border bg-cream flex items-center justify-center">
          <span class="text-3xl sm:text-4xl font-bold text-forest tabular-nums">{{ $pendaftaranUlangCount }}</span>
        </div>
      </div>
      <div class="flex flex-col justify-end">
        <p class="text-sm font-medium text-ink mb-2.5 leading-snug">Jumlah informasi pendaftaran</p>
        <div class="aspect-square rounded-md border border-gold-border bg-cream flex items-center justify-center">
          <span class="text-3xl sm:text-4xl font-bold text-forest tabular-nums">{{ $informasiCount }}</span>
        </div>
      </div>
    </div>

    <!-- Aksi cepat -->
    <section class="max-w-md">
      <h2 class="text-base font-bold text-forest mb-4 pl-2">Aksi cepat</h2>
      <div class="flex flex-col items-start gap-2.5">
        <a href="{{ route('super-admin.pengguna.index') }}" wire:navigate
           class="w-48 px-4 py-2.5 rounded-md bg-sand border border-gold-border text-xs font-semibold text-ink hover:border-forest transition">
          Kelola pengguna
        </a>
        <a href="{{ route('super-admin.informasi.index') }}" wire:navigate
           class="w-64 px-4 py-2.5 rounded-md bg-sand border border-gold-border text-xs font-semibold text-ink hover:border-forest transition">
          Kelola informasi pendaftaran
        </a>
        <a href="{{ route('super-admin.biaya.index') }}" wire:navigate
           class="w-56 px-4 py-2.5 rounded-md bg-sand border border-gold-border text-xs font-semibold text-ink hover:border-forest transition">
          Kelola biaya pendaftaran
        </a>
      </div>
    </section>
  </main>
</div>
