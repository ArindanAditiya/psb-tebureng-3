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
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight truncate">Selamat Datang Admin Pendaftaran</h1>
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
    <!-- 3 Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-xl mb-10">
      <div>
        <p class="text-sm font-medium text-ink mb-2.5">Pendaftaran awal</p>
        <div class="aspect-square rounded-md border border-gold-border bg-sand/70 flex items-center justify-center">
          <span class="text-4xl font-bold text-forest tabular-nums">{{ $awalCount }}</span>
        </div>
      </div>
      <div>
        <p class="text-sm font-medium text-ink mb-2.5">Pendaftaran ulang</p>
        <div class="aspect-square rounded-md border border-gold-border bg-sand/70 flex items-center justify-center">
          <span class="text-4xl font-bold text-forest tabular-nums">{{ $ulangCount }}</span>
        </div>
      </div>
      <div>
        <p class="text-sm font-medium text-ink mb-2.5">Pelaksanaan tes</p>
        <div class="aspect-square rounded-md border border-gold-border bg-sand/70 flex items-center justify-center">
          <span class="text-4xl font-bold text-forest tabular-nums">{{ $tesCount }}</span>
        </div>
      </div>
    </div>

    <!-- Aksi cepat -->
    <section class="max-w-xs">
      <h2 class="text-base font-bold text-forest mb-4">Aksi cepat</h2>
      <div class="space-y-2.5">
        <a href="{{ route('admin-pendaftaran.pendaftaran-awal.form') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-2.5 rounded-md bg-sand/80 border border-gold-border text-xs font-semibold text-ink hover:border-forest transition">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
          </svg>
          <span>Tambah pendaftaran awal</span>
        </a>
        <a href="{{ route('admin-pendaftaran.pendaftaran-awal.index') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-2.5 rounded-md bg-sand/80 border border-gold-border text-xs font-semibold text-ink hover:border-forest transition">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
          </svg>
          <span>Pendaftaran awal</span>
        </a>
        <a href="{{ route('admin-pendaftaran.pendaftaran-ulang.index') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-2.5 rounded-md bg-sand/80 border border-gold-border text-xs font-semibold text-ink hover:border-forest transition">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <span>Pendaftaran ulang</span>
        </a>
        <a href="{{ route('admin-pendaftaran.tes-seleksi.index') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-2.5 rounded-md bg-sand/80 border border-gold-border text-xs font-semibold text-ink hover:border-forest transition">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <span>Tes seleksi</span>
        </a>
      </div>
    </section>
  </main>
</div>
