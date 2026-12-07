<div class="flex-1 flex flex-col min-w-0" x-data="{ readOnly: @js($mode === 'view') }">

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
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight">Kelola pendaftaran awal &ndash; CRUD pendaftaran</h1>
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

  <main class="flex-1 px-6 sm:px-10 lg:px-16 py-6">
    <form wire:submit="save" class="max-w-4xl space-y-10">

      <!-- Wali Santri -->
      <section class="max-w-lg">
        <div class="flex items-center gap-4 mb-4">
          <h2 class="text-2xl font-bold text-forest tracking-tight">Wali santri</h2>
          <div class="flex items-center gap-2.5 text-gold">
            <button type="button" @click="readOnly = true" aria-label="Mode lihat" class="hover:text-forest" :class="readOnly ? 'text-forest' : ''">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z" />
                <circle cx="12" cy="12" r="2.5" />
              </svg>
            </button>
            <button type="button" @click="readOnly = false" aria-label="Mode edit" class="hover:text-forest" :class="!readOnly ? 'text-forest' : ''">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z" />
              </svg>
            </button>
            @if ($id)
              <button type="button" wire:click="deleteRecord" aria-label="Hapus pendaftar" class="hover:text-red-700">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2m2 0v14a1 1 0 01-1 1H7a1 1 0 01-1-1V6h12z" />
                </svg>
              </button>
            @endif
          </div>
        </div>

        <div class="space-y-4">
          <div>
            <label for="nama_wali" class="block text-xs font-medium text-ink mb-1.5">Nama wali</label>
            <input id="nama_wali" wire:model="nama_wali" type="text" :disabled="readOnly"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest disabled:bg-sand/50" />
            @error('nama_wali') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="no_wa" class="block text-xs font-medium text-ink mb-1.5">Nomor WhatsApp</label>
            <input id="no_wa" wire:model="no_whatsapp" type="tel" :disabled="readOnly"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest disabled:bg-sand/50" />
            @error('no_whatsapp') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
        </div>
      </section>

      <!-- Santri -->
      <section>
        <h2 class="text-2xl font-bold text-forest tracking-tight mb-4">Santri</h2>
        <div class="grid md:grid-cols-12 gap-8 items-start">
          <div class="md:col-span-7 max-w-lg space-y-4">
            <div>
              <label for="nama_santri" class="block text-xs font-medium text-ink mb-1.5">Nama santri</label>
              <input id="nama_santri" wire:model="nama_santri" type="text" :disabled="readOnly"
                     class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest disabled:bg-sand/50" />
              @error('nama_santri') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
              <label for="tanggal_lahir" class="block text-xs font-medium text-ink mb-1.5">Tanggal lahir</label>
              <input id="tanggal_lahir" wire:model="tanggal_lahir" type="date" :disabled="readOnly"
                     class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest disabled:bg-sand/50" />
              @error('tanggal_lahir') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
              <label for="unit_pendidikan" class="block text-xs font-medium text-ink mb-1.5">Unit pendidikan yang dipilih</label>
              <div class="relative">
                <select id="unit_pendidikan" wire:model="unit_pendidikan" :disabled="readOnly"
                        class="w-full appearance-none px-4 py-3 pr-10 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest disabled:bg-sand/50">
                  <option value="SMP">SMP</option>
                  <option value="SMA">SMA</option>
                  <option value="MA">MA</option>
                </select>
                <svg class="w-4 h-4 text-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
              @error('unit_pendidikan') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-4">
              <button type="submit"
                      x-show="!readOnly"
                      wire:loading.attr="disabled"
                      class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:bg-forest-dark transition disabled:opacity-60">
                <svg class="w-4 h-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-8H7v8M7 3v5h8" />
                </svg>
                <span>Simpan informasi</span>
              </button>
              <a href="{{ route('admin-pendaftaran.pendaftaran-awal.index') }}" wire:navigate
                 class="px-5 py-2.5 rounded-md bg-gold text-forest-dark text-xs font-semibold hover:brightness-95 transition">
                Kembali
              </a>
            </div>
          </div>

          <!-- FilePond Pas Foto -->
          <div class="md:col-span-5 flex flex-col items-start md:items-center pt-4">
            <div class="pond-circle-wrapper" x-data wire:ignore>
              <input type="file" name="pas_foto" accept="image/png,image/jpeg,image/webp" aria-label="Unggah pas foto santri"
                     x-init="initTebuirengFilePond($el, 'Pilih pas foto', {
                       upload: (file, load, error, progress) => $wire.upload('pasFoto', file, load, error, (e) => progress(true, e.detail.progress, 100)),
                       remove: () => $wire.set('pasFoto', null)
                     })" />
              <p class="mt-2.5 text-xs text-ink/80 text-center">{{ $existingPasFotoName ?? 'Pilih pas foto' }}</p>
            </div>
          </div>
        </div>
      </section>
    </form>
  </main>
</div>
