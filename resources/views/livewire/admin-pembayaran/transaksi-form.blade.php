<div class="flex-1 flex flex-col min-w-0" x-data="{ previewOpen: false, previewTitle: '', previewFile: '', previewSrc: '/assets/images/santri-hall.jpg' }">
  <header class="px-6 sm:px-10 lg:px-14 pt-6 pb-4 flex items-center justify-between gap-4">
    <button type="button" @click="mobileSidebarOpen = true" aria-label="Buka navigasi" class="md:hidden p-2 rounded-md border border-gold-border text-forest">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>
    <div class="w-6 hidden md:block"></div>
    <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight text-center flex-1">
      Kelola transaksi pembayaran - create/update
    </h1>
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
    <form wire:submit="save" class="max-w-4xl mx-auto space-y-10">

      <!-- Wali Santri -->
      <section>
        <h2 class="text-2xl font-bold text-forest tracking-tight mb-4">Wali Santri</h2>
        <div class="max-w-lg space-y-4 mb-6">
          <div>
            <label for="nama_wali" class="block text-xs font-medium text-ink mb-1.5">Nama wali</label>
            <input id="nama_wali" wire:model="nama_wali" type="text"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest" />
            @error('nama_wali') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="no_wa" class="block text-xs font-medium text-ink mb-1.5">Nomor WhatsApp</label>
            <input id="no_wa" wire:model="no_whatsapp" type="tel"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest" />
            @error('no_whatsapp') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="flex flex-wrap gap-8">
          <div class="flex flex-col items-center">
            <p class="text-xs font-medium text-ink mb-2 self-start">KTP</p>
            <button type="button" @click="previewTitle = 'KTP Wali'; previewFile = @js($record?->ktp_name ?? 'ktp_wali.jpg'); previewSrc = @js($record?->ktp_path ?? '/assets/images/santri-hall.jpg'); previewOpen = true"
                    class="w-40 h-40 rounded-full bg-sand hover:bg-[#E7E0C9] transition flex flex-col items-center justify-center gap-2 border border-transparent hover:border-gold">
              <svg class="w-8 h-8 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="4" width="18" height="16" rx="2.5" />
                <circle cx="8.5" cy="9.5" r="1.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5.2-5.2a1.2 1.2 0 00-1.7 0L8 17l-2.2-2.2a1.2 1.2 0 00-1.7 0L3 16" />
              </svg>
              <span class="text-[11px] font-medium text-ink">Lihat berkas</span>
            </button>
            <span class="mt-2 text-xs text-ink/80">{{ $record?->ktp_name ?? 'ktp_wali.jpg' }}</span>
          </div>

          <div class="flex flex-col items-center">
            <p class="text-xs font-medium text-ink mb-2 self-start">KK</p>
            <button type="button" @click="previewTitle = 'Kartu Keluarga (KK)'; previewFile = @js($record?->kk_name ?? 'kk_wali.jpg'); previewSrc = @js($record?->kk_path ?? '/assets/images/santri-hall.jpg'); previewOpen = true"
                    class="w-40 h-40 rounded-full bg-sand hover:bg-[#E7E0C9] transition flex flex-col items-center justify-center gap-2 border border-transparent hover:border-gold">
              <svg class="w-8 h-8 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="4" width="18" height="16" rx="2.5" />
                <circle cx="8.5" cy="9.5" r="1.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5.2-5.2a1.2 1.2 0 00-1.7 0L8 17l-2.2-2.2a1.2 1.2 0 00-1.7 0L3 16" />
              </svg>
              <span class="text-[11px] font-medium text-ink">Lihat berkas</span>
            </button>
            <span class="mt-2 text-xs text-ink/80">{{ $record?->kk_name ?? 'kk_wali.jpg' }}</span>
          </div>
        </div>
      </section>

      <!-- Santri -->
      <section>
        <h2 class="text-2xl font-bold text-forest tracking-tight mb-4">Santri</h2>
        <div class="max-w-lg space-y-4 mb-6">
          <div>
            <label for="nama_santri" class="block text-xs font-medium text-ink mb-1.5">Nama santri</label>
            <input id="nama_santri" wire:model="nama_santri" type="text"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest" />
            @error('nama_santri') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="tanggal_lahir" class="block text-xs font-medium text-ink mb-1.5">Tanggal lahir</label>
            <input id="tanggal_lahir" wire:model="tanggal_lahir" type="date"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest" />
            @error('tanggal_lahir') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="unit_pendidikan" class="block text-xs font-medium text-ink mb-1.5">Unit pendidikan yang dipilih</label>
            <div class="relative">
              <select id="unit_pendidikan" wire:model="unit_pendidikan"
                      class="w-full appearance-none px-4 py-3 pr-10 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest">
                <option value="SMP">SMP</option>
                <option value="SMA">SMA</option>
                <option value="MA">MA</option>
              </select>
              <svg class="w-4 h-4 text-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </div>
          </div>
        </div>

        <div class="flex flex-wrap gap-8">
          <div class="flex flex-col items-center">
            <p class="text-xs font-medium text-ink mb-2 self-start">Pas foto</p>
            <button type="button" @click="previewTitle = 'Pas foto'; previewFile = @js($record?->pas_foto_name ?? 'pas_foto.jpg'); previewSrc = @js($record?->pas_foto_path ?? '/assets/images/santri-hall.jpg'); previewOpen = true"
                    class="w-40 h-40 rounded-full bg-sand hover:bg-[#E7E0C9] transition flex flex-col items-center justify-center gap-2 border border-transparent hover:border-gold">
              <svg class="w-8 h-8 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="4" width="18" height="16" rx="2.5" />
                <circle cx="8.5" cy="9.5" r="1.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5.2-5.2a1.2 1.2 0 00-1.7 0L8 17l-2.2-2.2a1.2 1.2 0 00-1.7 0L3 16" />
              </svg>
              <span class="text-[11px] font-medium text-ink">Lihat berkas</span>
            </button>
            <span class="mt-2 text-xs text-ink/80">{{ $record?->pas_foto_name ?? 'pas_foto.jpg' }}</span>
          </div>

          <div class="flex flex-col items-center">
            <p class="text-xs font-medium text-ink mb-2 self-start">Akta kelahiran</p>
            <button type="button" @click="previewTitle = 'Akta kelahiran'; previewFile = @js($record?->akta_name ?? 'akta_kelahiran.jpg'); previewSrc = @js($record?->akta_path ?? '/assets/images/santri-hall.jpg'); previewOpen = true"
                    class="w-40 h-40 rounded-full bg-sand hover:bg-[#E7E0C9] transition flex flex-col items-center justify-center gap-2 border border-transparent hover:border-gold">
              <svg class="w-8 h-8 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="4" width="18" height="16" rx="2.5" />
                <circle cx="8.5" cy="9.5" r="1.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5.2-5.2a1.2 1.2 0 00-1.7 0L8 17l-2.2-2.2a1.2 1.2 0 00-1.7 0L3 16" />
              </svg>
              <span class="text-[11px] font-medium text-ink">Lihat berkas</span>
            </button>
            <span class="mt-2 text-xs text-ink/80">{{ $record?->akta_name ?? 'akta_kelahiran.jpg' }}</span>
          </div>

          <div class="flex flex-col items-center">
            <p class="text-xs font-medium text-ink mb-2 self-start">Ijazah pendidikan terakhir</p>
            <button type="button" @click="previewTitle = 'Ijazah pendidikan terakhir'; previewFile = @js($record?->ijazah_name ?? 'ijazah_terakhir.jpg'); previewSrc = @js($record?->ijazah_path ?? '/assets/images/santri-hall.jpg'); previewOpen = true"
                    class="w-40 h-40 rounded-full bg-sand hover:bg-[#E7E0C9] transition flex flex-col items-center justify-center gap-2 border border-transparent hover:border-gold">
              <svg class="w-8 h-8 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="4" width="18" height="16" rx="2.5" />
                <circle cx="8.5" cy="9.5" r="1.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5.2-5.2a1.2 1.2 0 00-1.7 0L8 17l-2.2-2.2a1.2 1.2 0 00-1.7 0L3 16" />
              </svg>
              <span class="text-[11px] font-medium text-ink">Lihat berkas</span>
            </button>
            <span class="mt-2 text-xs text-ink/80">{{ $record?->ijazah_name ?? 'ijazah_terakhir.jpg' }}</span>
          </div>
        </div>
      </section>

      <hr class="border-gold-border" />

      <!-- Pembayaran -->
      <section>
        <h2 class="text-2xl font-bold text-forest tracking-tight mb-4 max-w-md leading-snug">
          Total biaya administrasi pendaftaran ulang (reguler):
        </h2>

        <div class="grid md:grid-cols-12 gap-8 items-start">
          <div class="md:col-span-6 space-y-4">
            <a href="{{ route('informasi.detail') }}" wire:navigate
               class="block w-full sm:w-72 text-center px-4 py-2.5 rounded-md bg-gold text-forest-dark text-xs font-semibold hover:brightness-95 transition">
              Informasi lebih lanjut
            </a>

            <div class="rounded-md border border-gold-border bg-cream px-6 py-8 text-center">
              <span class="block text-2xl sm:text-3xl font-bold text-forest tabular-nums">{{ \App\Models\BiayaPendaftaran::formatRupiah($totalFee) }}</span>
              <span class="block mt-2 text-xs text-ink/75 tabular-nums">
                Terbayar: {{ \App\Models\BiayaPendaftaran::formatRupiah($totalPaid) }} &bull; Sisa tunggakan: {{ \App\Models\BiayaPendaftaran::formatRupiah($remaining) }}
              </span>
            </div>

            @if ($record)
              <a href="{{ route('admin-pembayaran.riwayat', ['id' => $record->id]) }}" wire:navigate
                 class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-md bg-sand border border-gold-border text-[11px] font-semibold text-forest hover:border-forest transition">
                <span>Lihat riwayat pembayaran {{ $record->nama_santri }}</span>
                <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
                </svg>
              </a>
            @endif

            <div class="max-w-xs space-y-3 pt-1">
              <div>
                <label for="status_konfirmasi" class="block text-xs font-medium text-ink mb-1.5">Ganti status konfirmasi</label>
                <div class="relative">
                  <select id="status_konfirmasi" wire:model="status_pembayaran"
                          class="w-full appearance-none px-4 py-2.5 pr-10 rounded-md bg-white/80 border border-gold-border text-xs sm:text-sm text-ink focus:outline-none focus:border-forest">
                    <option value="Baru submit">Baru submit</option>
                    <option value="Menunggak">Menunggak</option>
                    <option value="Terkonfirmasi">Terkonfirmasi</option>
                  </select>
                  <svg class="w-4 h-4 text-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                  </svg>
                </div>
              </div>

              <div>
                <label for="nominal_bayar" class="block text-xs font-medium text-ink mb-1.5">Nominal pembayaran baru (opsional)</label>
                <input id="nominal_bayar" wire:model="nominal_pembayaran" type="text"
                       placeholder="Contoh: Rp 1.000.000"
                       class="w-full px-4 py-2.5 rounded-md bg-white/80 border border-gold-border text-xs sm:text-sm text-ink placeholder:text-ink/50 focus:outline-none focus:border-forest" />
              </div>

              <div class="flex items-center gap-4 pt-2">
                @if ($record)
                  <button type="button" wire:click="deleteTransaction" aria-label="Hapus transaksi"
                          class="p-2 text-gold hover:text-red-700 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2m2 0v14a1 1 0 01-1 1H7a1 1 0 01-1-1V6h12z" />
                    </svg>
                  </button>
                @endif
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="flex-1 inline-flex items-center justify-center gap-3 px-5 py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:bg-forest-dark transition disabled:opacity-60">
                  <span>Simpan informasi</span>
                  <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <div class="md:col-span-5 flex flex-col items-start">
            <p class="text-xs font-medium text-ink mb-2">Bukti Pembayaran</p>
            <button type="button" @click="previewTitle = 'Bukti Pembayaran'; previewFile = @js($record?->bukti_pembayaran_name ?? 'bukti_pembayaran.jpg'); previewSrc = @js($record?->bukti_pembayaran_path ?? '/assets/images/santri-hall.jpg'); previewOpen = true"
                    class="w-40 h-40 rounded-full bg-sand hover:bg-[#E7E0C9] transition flex flex-col items-center justify-center gap-2 border border-transparent hover:border-gold">
              <svg class="w-8 h-8 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="4" width="18" height="16" rx="2.5" />
                <circle cx="8.5" cy="9.5" r="1.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5.2-5.2a1.2 1.2 0 00-1.7 0L8 17l-2.2-2.2a1.2 1.2 0 00-1.7 0L3 16" />
              </svg>
              <span class="text-[11px] font-medium text-ink">Lihat berkas</span>
            </button>
            <span class="mt-2 text-xs text-ink/80 pl-8">{{ $record?->bukti_pembayaran_name ?? 'bukti_pembayaran.jpg' }}</span>
          </div>
        </div>
      </section>

    </form>
  </main>

  <!-- Image Preview Lightbox Modal -->
  <div x-show="previewOpen" x-cloak
       @keydown.escape.window="previewOpen = false"
       class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55">
    <div @click.outside="previewOpen = false"
         class="bg-cream border border-gold-border rounded-xl max-w-md w-full p-6 shadow-xl">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="text-base font-bold text-forest" x-text="previewTitle"></h3>
          <p class="text-xs text-ink/70" x-text="previewFile"></p>
        </div>
        <button type="button" @click="previewOpen = false" aria-label="Tutup pratinjau" class="p-1.5 text-ink/70 hover:bg-sand rounded-md">&times;</button>
      </div>
      <div class="rounded-lg border border-gold-border bg-sand/50 overflow-hidden mb-4">
        <img :src="previewSrc" alt="Pratinjau dokumen gambar" class="w-full h-56 object-cover" />
      </div>
      <div class="flex justify-end">
        <button type="button" @click="previewOpen = false" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold">
          Tutup
        </button>
      </div>
    </div>
  </div>
</div>
