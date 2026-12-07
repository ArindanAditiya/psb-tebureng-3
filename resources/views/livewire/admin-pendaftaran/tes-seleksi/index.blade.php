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
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight">Kelola pelaksanaan tes</h1>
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

  <main class="flex-1 px-6 sm:px-10 lg:px-14 py-6">
    <div class="max-w-4xl">
      <!-- Toolbar -->
      <div class="flex flex-wrap items-center gap-4 mb-6">
        <div class="relative flex-1 max-w-xs min-w-[220px]">
          <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gold">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <circle cx="11" cy="11" r="7" />
              <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
            </svg>
          </span>
          <input type="search" wire:model.live.debounce.250ms="search" aria-label="Cari nama peserta tes"
                 placeholder="Cari nama peserta tes"
                 class="w-full pl-10 pr-4 py-2.5 rounded-md bg-cream border border-gold-border text-xs sm:text-sm focus:outline-none focus:border-forest" />
        </div>

        <div class="relative w-full sm:w-64">
          <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gold">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4z" />
            </svg>
          </span>
          <select wire:model.live="status" aria-label="Filter tes seleksi"
                  class="w-full appearance-none pl-10 pr-8 py-2.5 rounded-md bg-cream border border-gold-border text-xs sm:text-sm font-semibold text-forest focus:outline-none focus:border-forest">
            <option value="">Filter tes seleksi</option>
            <option value="Lulus dengan sempurna">Lulus dengan sempurna</option>
            <option value="Lulus tes">Lulus tes</option>
            <option value="Tidak lulus">Tidak lulus</option>
            <option value="Belum dinilai">Belum dinilai</option>
          </select>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <div class="min-w-[600px] space-y-3">
          <div class="grid grid-cols-12 items-center px-6 py-3.5 rounded-md border border-gold-border bg-sand/70 text-xs font-bold text-forest">
            <div class="col-span-1"></div>
            <div class="col-span-3">Peserta tes</div>
            <div class="col-span-2">Unit pendidikan</div>
            <div class="col-span-4">Status tes</div>
            <div class="col-span-2 text-right">Detail</div>
          </div>

          @forelse ($rows as $row)
            <a href="{{ route('admin-pendaftaran.tes-seleksi.nilai', ['id' => $row->id]) }}" wire:navigate
               wire:key="tes-{{ $row->id }}"
               class="grid grid-cols-12 items-center px-6 py-4 rounded-md border border-gold-border bg-cream text-xs text-ink hover:bg-sand/40 transition">
              <div class="col-span-1"></div>
              <div class="col-span-3">
                <p class="font-semibold text-ink">{{ $row->pendaftaranAwal?->nama_santri ?? '-' }}</p>
                <p class="text-[10px] text-ink/60">Wali: {{ $row->pendaftaranAwal?->nama_wali ?? '-' }}</p>
              </div>
              <div class="col-span-2 text-ink/85">{{ $row->pendaftaranAwal?->unit_pendidikan ?? '-' }}</div>
              <div class="col-span-4 text-ink/85">{{ $row->status }}</div>
              <div class="col-span-2 flex justify-end text-gold">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
              </div>
            </a>
          @empty
            <div class="px-6 py-6 rounded-md border border-gold-border bg-cream text-xs text-ink/70 text-center">
              Data peserta tes seleksi tidak ditemukan.
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </main>
</div>
