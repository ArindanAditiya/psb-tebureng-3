<div class="flex-1 flex flex-col min-w-0">
  <header class="px-6 sm:px-10 lg:px-14 pt-6 pb-4 flex items-center justify-between gap-4">
    <div class="flex items-center gap-4 min-w-0">
      <button type="button" @click="mobileSidebarOpen = true" aria-label="Buka navigasi" class="md:hidden p-2 rounded-md border border-gold-border text-forest">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      <span class="text-gold text-xl font-medium w-6 text-center shrink-0">i</span>
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight">Kelola informasi pendaftaran</h1>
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
          <input type="search" wire:model.live.debounce.250ms="search" aria-label="Cari informasi pendaftaran"
                 placeholder="Cari informasi pendaftaran"
                 class="w-full pl-10 pr-4 py-2.5 rounded-md bg-cream border border-gold-border text-xs sm:text-sm focus:outline-none focus:border-forest" />
        </div>

        <div class="relative w-full sm:w-64">
          <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gold">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4z" />
            </svg>
          </span>
          <select wire:model.live="jenis" aria-label="Filter informasi"
                  class="w-full appearance-none pl-10 pr-8 py-2.5 rounded-md bg-cream border border-gold-border text-xs sm:text-sm font-semibold text-forest focus:outline-none focus:border-forest">
            <option value="">Filter informasi</option>
            <option value="Panduan pendaftaran">Panduan pendaftaran</option>
            <option value="Persyaratan">Persyaratan</option>
            <option value="Pelaksanaan tes">Pelaksanaan tes</option>
            <option value="Rincian biaya">Rincian biaya</option>
            <option value="Daftar ulang">Daftar ulang</option>
          </select>
        </div>

        <a href="{{ route('super-admin.informasi.form') }}" wire:navigate
           aria-label="Tambah informasi"
           class="w-11 h-11 rounded-md bg-forest text-gold flex items-center justify-center hover:bg-forest-dark transition shrink-0">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
          </svg>
        </a>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <div class="min-w-[600px] space-y-3">
          <div class="grid grid-cols-12 items-center px-6 py-3.5 rounded-md border border-gold-border bg-cream text-xs font-bold text-forest">
            <div class="col-span-4">Judul informasi</div>
            <div class="col-span-2">Periode</div>
            <div class="col-span-4">Jenis informasi</div>
            <div class="col-span-2 text-right">Aksi</div>
          </div>

          @forelse ($items as $item)
            <div wire:key="info-row-{{ $item->id }}" class="grid grid-cols-12 items-center px-6 py-4 rounded-md border border-gold-border bg-cream text-xs text-ink hover:bg-sand/30 transition">
              <div class="col-span-4 font-medium">{{ $item->judul }}</div>
              <div class="col-span-2 tabular-nums text-ink/85">{{ $item->periode }}</div>
              <div class="col-span-4 text-ink/85">{{ $item->jenis }}</div>
              <div class="col-span-2 flex items-center justify-end gap-3 text-gold">
                <a href="{{ route('super-admin.informasi.show', ['id' => $item->id]) }}" wire:navigate aria-label="Lihat {{ $item->judul }}" class="hover:text-forest transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z" />
                    <circle cx="12" cy="12" r="2.5" />
                  </svg>
                </a>
                <a href="{{ route('super-admin.informasi.form', ['id' => $item->id]) }}" wire:navigate aria-label="Edit {{ $item->judul }}" class="hover:text-forest transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z" />
                  </svg>
                </a>
                <button type="button" wire:click="deleteInfo({{ $item->id }})" aria-label="Hapus {{ $item->judul }}" class="hover:text-red-700 transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2m2 0v14a1 1 0 01-1 1H7a1 1 0 01-1-1V6h12z" />
                  </svg>
                </button>
              </div>
            </div>
          @empty
            <div class="px-6 py-6 rounded-md border border-gold-border bg-cream text-xs text-ink/70 text-center">
              Data informasi tidak ditemukan.
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </main>
</div>
