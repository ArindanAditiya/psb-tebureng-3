<div class="flex-1 flex flex-col min-w-0">
  <header class="px-6 sm:px-10 lg:px-14 pt-6 pb-4 flex items-center justify-between gap-4">
    <div class="flex items-center gap-4 min-w-0">
      <button type="button" @click="mobileSidebarOpen = true" aria-label="Buka navigasi" class="md:hidden p-2 rounded-md border border-gold-border text-forest">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      <svg class="w-6 h-6 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
      </svg>
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight">Kelola pelaksanaan tes &ndash; CRUD</h1>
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

  <main class="flex-1 px-6 sm:px-10 lg:px-24 py-8">
    <form wire:submit="save" class="max-w-xl space-y-10">

      <!-- Participant Info -->
      <div class="space-y-5">
        <div>
          <p class="text-xs text-ink/75 mb-1">Nama santri</p>
          <p class="text-lg font-medium text-ink">{{ $tes?->pendaftaranAwal?->nama_santri ?? '-' }}</p>
        </div>
        <div>
          <p class="text-xs text-ink/75 mb-1">Periode pendaftaran</p>
          <p class="text-lg font-medium text-ink tabular-nums">2025/2026</p>
        </div>
        <div>
          <p class="text-xs text-ink/75 mb-1">Unit pendidikan</p>
          <p class="text-lg font-medium text-ink">{{ $tes?->pendaftaranAwal?->unit_pendidikan ?? '-' }}</p>
        </div>
      </div>

      <!-- Score Inputs -->
      <section>
        <h2 class="text-2xl font-bold text-forest tracking-tight mb-5">Input nilai tes seleksi</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
          <div>
            <label for="nilai_membaca" class="block text-xs font-medium text-ink mb-1.5">Membaca</label>
            <input id="nilai_membaca" wire:model.live="membaca" type="number" min="0" max="100"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink tabular-nums focus:outline-none focus:border-forest" />
            @error('membaca') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="nilai_hafalan" class="block text-xs font-medium text-ink mb-1.5">Hafalan</label>
            <input id="nilai_hafalan" wire:model.live="hafalan" type="number" min="0" max="100"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink tabular-nums focus:outline-none focus:border-forest" />
            @error('hafalan') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="nilai_menulis" class="block text-xs font-medium text-ink mb-1.5">Menulis</label>
            <input id="nilai_menulis" wire:model.live="menulis" type="number" min="0" max="100"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink tabular-nums focus:outline-none focus:border-forest" />
            @error('menulis') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="nilai_pengetahuan" class="block text-xs font-medium text-ink mb-1.5">Pengetahuan</label>
            <input id="nilai_pengetahuan" wire:model.live="pengetahuan" type="number" min="0" max="100"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink tabular-nums focus:outline-none focus:border-forest" />
            @error('pengetahuan') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
        </div>

        <p class="mt-8 text-lg text-ink">
          Status: <span class="font-bold text-forest ml-1">{{ $this->evaluatedStatus }}</span>
        </p>

        <div class="flex items-center gap-3 mt-8">
          <button type="submit"
                  wire:loading.attr="disabled"
                  class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:bg-forest-dark transition disabled:opacity-60">
            <svg class="w-4 h-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-8H7v8M7 3v5h8" />
            </svg>
            <span>Simpan nilai</span>
          </button>
          <a href="{{ route('admin-pendaftaran.tes-seleksi.index') }}" wire:navigate
             class="px-5 py-2.5 rounded-md bg-gold text-forest-dark text-xs font-semibold hover:brightness-95 transition">
            Kembali
          </a>
        </div>
      </section>
    </form>
  </main>
</div>
