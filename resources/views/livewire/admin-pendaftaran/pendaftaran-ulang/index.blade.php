<div class="flex-1 flex flex-col min-w-0">
  <header class="px-6 sm:px-10 lg:px-14 pt-6 pb-4 flex items-center justify-between gap-4">
    <div class="flex items-center gap-4 min-w-0">
      <button type="button" @click="mobileSidebarOpen = true" aria-label="Buka navigasi" class="md:hidden p-2 rounded-md border border-gold-border text-forest">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      <svg class="w-6 h-6 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
        <circle cx="9" cy="7" r="4" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
      </svg>
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight">Kelola Informasi Pendaftaran ulang</h1>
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
        <div class="relative flex-1 min-w-[220px]">
          <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gold">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <circle cx="11" cy="11" r="7" />
              <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
            </svg>
          </span>
          <input type="search" wire:model.live.debounce.250ms="search" aria-label="Cari nama pendaftar"
                 placeholder="Cari nama pendaftar"
                 class="w-full pl-10 pr-4 py-2.5 rounded-md bg-cream border border-gold-border text-xs sm:text-sm focus:outline-none focus:border-forest" />
        </div>

        <div class="relative w-full sm:w-64">
          <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gold">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4z" />
            </svg>
          </span>
          <select wire:model.live="status" aria-label="Filter pendaftaran ulang"
                  class="w-full appearance-none pl-10 pr-8 py-2.5 rounded-md bg-cream border border-gold-border text-xs sm:text-sm font-semibold text-forest focus:outline-none focus:border-forest">
            <option value="">Filter pendaftaran ulang</option>
            <option value="Menunggu konfirmasi">Menunggu konfirmasi</option>
            <option value="Dikonfirmasi">Dikonfirmasi</option>
          </select>
        </div>

        <a href="{{ route('admin-pendaftaran.pendaftaran-ulang.form') }}" wire:navigate
           aria-label="Tambah pendaftaran ulang"
           class="w-11 h-11 rounded-md bg-forest text-gold flex items-center justify-center hover:bg-forest-dark transition shrink-0">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
          </svg>
        </a>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <div class="min-w-[600px] space-y-3">
          <div class="grid grid-cols-12 items-center px-6 py-3.5 rounded-md border border-gold-border bg-sand/70 text-xs font-bold text-forest">
            <div class="col-span-1"></div>
            <div class="col-span-3">Nama santri</div>
            <div class="col-span-2">Unit pendidikan</div>
            <div class="col-span-4">Status konfirmasi</div>
            <div class="col-span-2 text-right">Aksi</div>
          </div>

          @forelse ($records as $item)
            <div wire:key="ulang-{{ $item->id }}" class="grid grid-cols-12 items-center px-6 py-4 rounded-md border border-gold-border bg-cream text-xs text-ink hover:bg-sand/30 transition">
              <div class="col-span-1"></div>
              <div class="col-span-3 font-medium">{{ $item->nama_santri }}</div>
              <div class="col-span-2 text-ink/85">{{ $item->unit_pendidikan }}</div>
              <div class="col-span-4 text-ink/85">{{ $item->status_konfirmasi }}</div>
              <div class="col-span-2 flex items-center justify-end gap-3 text-gold">
                <a href="{{ route('admin-pendaftaran.pendaftaran-ulang.form', ['id' => $item->id, 'mode' => 'view']) }}" wire:navigate aria-label="Lihat {{ $item->nama_santri }}" class="hover:text-forest transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z" />
                    <circle cx="12" cy="12" r="2.5" />
                  </svg>
                </a>
                <a href="{{ route('admin-pendaftaran.pendaftaran-ulang.form', ['id' => $item->id, 'mode' => 'edit']) }}" wire:navigate aria-label="Edit {{ $item->nama_santri }}" class="hover:text-forest transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z" />
                  </svg>
                </a>
                <button type="button" wire:click="deleteRecord({{ $item->id }})" aria-label="Hapus {{ $item->nama_santri }}" class="hover:text-red-700 transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2m2 0v14a1 1 0 01-1 1H7a1 1 0 01-1-1V6h12z" />
                  </svg>
                </button>
              </div>
            </div>
          @empty
            <div class="px-6 py-6 rounded-md border border-gold-border bg-cream text-xs text-ink/70 text-center">
              Data pendaftaran ulang tidak ditemukan.
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </main>
</div>
