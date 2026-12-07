<div class="min-h-screen flex flex-col">

  <!-- Top Header -->
  <header class="bg-forest text-white h-16 px-4 sm:px-8 flex items-center justify-between">
    <a href="{{ route('home') }}" wire:navigate
       aria-label="Kembali ke beranda"
       class="w-10 h-10 rounded-md border border-gold/60 flex items-center justify-center text-gold hover:bg-forest-dark transition">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6l-6 6 6 6" />
      </svg>
    </a>
    <h1 class="text-sm sm:text-base font-bold tracking-wide uppercase">HASIL UJIAN TES</h1>
    <div class="w-10"></div>
  </header>

  <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <!-- Participant Search / Selector -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
      <div>
        @if ($selected)
          <p class="text-xs text-ink/70">Peserta seleksi</p>
          <p class="text-lg font-bold text-forest">{{ $selected->nama_santri }} &bull; {{ $selected->unit_pendidikan }}</p>
        @else
          <p class="text-sm text-ink/70">Belum ada data peserta tes.</p>
        @endif
      </div>
      <div class="relative w-full sm:w-72">
        <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gold">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <circle cx="11" cy="11" r="7" />
            <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
          </svg>
        </span>
        <input type="search"
               wire:model.live.debounce.250ms="q"
               aria-label="Cari nama santri atau nomor WhatsApp"
               placeholder="Cari nama santri / WhatsApp"
               class="w-full pl-10 pr-4 py-2.5 rounded-md bg-white/80 border border-gold-border text-xs sm:text-sm focus:outline-none focus:border-forest" />
      </div>
    </div>

    <!-- 4 Score Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5 sm:gap-6 mb-10">
      <div class="flex flex-col items-center">
        <p class="text-base sm:text-lg font-bold text-forest mb-3">Membaca</p>
        <div class="w-full aspect-square max-w-[200px] rounded-md border border-gold-border bg-cream flex items-center justify-center">
          <span class="text-4xl sm:text-5xl font-bold text-forest tabular-nums">{{ $selected?->tesSeleksi?->membaca ?? '-' }}</span>
        </div>
      </div>

      <div class="flex flex-col items-center">
        <p class="text-base sm:text-lg font-bold text-forest mb-3">Menulis</p>
        <div class="w-full aspect-square max-w-[200px] rounded-md border border-gold-border bg-cream flex items-center justify-center">
          <span class="text-4xl sm:text-5xl font-bold text-forest tabular-nums">{{ $selected?->tesSeleksi?->menulis ?? '-' }}</span>
        </div>
      </div>

      <div class="flex flex-col items-center">
        <p class="text-base sm:text-lg font-bold text-forest mb-3">Hafalan</p>
        <div class="w-full aspect-square max-w-[200px] rounded-md border border-gold-border bg-cream flex items-center justify-center">
          <span class="text-4xl sm:text-5xl font-bold text-forest tabular-nums">{{ $selected?->tesSeleksi?->hafalan ?? '-' }}</span>
        </div>
      </div>

      <div class="flex flex-col items-center">
        <p class="text-base sm:text-lg font-bold text-forest mb-3">Pengetahuan</p>
        <div class="w-full aspect-square max-w-[200px] rounded-md border border-gold-border bg-cream flex items-center justify-center">
          <span class="text-4xl sm:text-5xl font-bold text-forest tabular-nums">{{ $selected?->tesSeleksi?->pengetahuan ?? '-' }}</span>
        </div>
      </div>
    </div>

    <!-- Result Status & CTA -->
    <div class="max-w-lg space-y-4">
      <p class="text-base sm:text-lg text-ink">
        Status tes: <span class="font-bold text-forest">{{ strtolower($status) }}</span>
      </p>
      <p class="text-base sm:text-lg text-ink leading-relaxed">
        @if ($canReregister)
          Selanjutnya pendaftaran ulang dapat segera dilengkapi melalui formulir pendaftaran ulang.
        @else
          Nilai seleksi masih menunggu penilaian atau konfirmasi dari panitia PSB Pesantren Tebuireng 3.
        @endif
      </p>
      @if ($selected && $canReregister)
        <div class="pt-2">
          <a href="{{ route('pendaftaran-ulang', ['id' => $selected->id]) }}" wire:navigate
             class="inline-flex items-center gap-3 px-5 py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:bg-forest-dark transition">
            <span>Daftar ulang</span>
            <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
            </svg>
          </a>
        </div>
      @endif
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-forest text-white mt-auto">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid sm:grid-cols-3 gap-8">
      <div>
        <p class="text-sm font-semibold mb-4">&copy; Pesantren Tebuireng 3</p>
        <img src="/assets/images/logo-tebuireng-3.svg" alt="Emblem Pesantren Tebuireng 3" class="w-14 h-14 object-contain" />
      </div>
      <div class="space-y-2.5 text-xs text-white/90">
        <a href="{{ route('informasi.detail') }}" wire:navigate class="block hover:text-gold transition">Informasi pendaftaran</a>
        <a href="{{ route('pendaftaran-awal') }}" wire:navigate class="block hover:text-gold transition">Daftar sekarang</a>
      </div>
      <div class="space-y-2.5 text-xs text-white/90">
        <a href="{{ route('home') }}" wire:navigate class="block hover:text-gold transition">Instagram</a>
        <a href="{{ route('home') }}" wire:navigate class="block hover:text-gold transition">YouTube</a>
        <a href="{{ route('home') }}" wire:navigate class="block hover:text-gold transition">Facebook</a>
        <p>WhatsApp (085920226291)</p>
      </div>
    </div>
  </footer>

</div>
