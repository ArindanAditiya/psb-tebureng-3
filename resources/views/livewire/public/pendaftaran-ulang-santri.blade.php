<div class="min-h-screen flex flex-col">

  <!-- Top Header -->
  <header class="bg-forest text-white h-16 px-4 sm:px-8 flex items-center justify-between">
    <a href="{{ route('hasil-tes', ['id' => $id]) }}" wire:navigate
       aria-label="Kembali"
       class="w-10 h-10 rounded-md border border-gold/60 flex items-center justify-center text-gold hover:bg-forest-dark transition">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6l-6 6 6 6" />
      </svg>
    </a>
    <h1 class="text-sm sm:text-base font-bold tracking-wide uppercase text-center">FORM PENDAFTARAN ULANG SANTRI</h1>
    <div class="w-10"></div>
  </header>

  <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <form wire:submit="submit" class="space-y-12">

      <!-- Wali Santri Section -->
      <section>
        <h2 class="text-2xl sm:text-3xl font-bold text-forest tracking-tight mb-5">Wali Santri</h2>
        <div class="max-w-lg space-y-4 mb-7">
          <div>
            <label for="nama_wali" class="block text-xs font-medium text-ink mb-1.5">Nama wali santri</label>
            <input id="nama_wali" wire:model="nama_wali" type="text"
                   placeholder="Nama lengkap wali"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink placeholder:text-ink/50 focus:outline-none focus:border-forest" />
            @error('nama_wali') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="no_wa" class="block text-xs font-medium text-ink mb-1.5">Nomor WhatsApp</label>
            <input id="no_wa" wire:model="no_whatsapp" type="tel"
                   placeholder="08xxxxxxxxxx"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink placeholder:text-ink/50 focus:outline-none focus:border-forest" />
            @error('no_whatsapp') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="flex flex-wrap gap-8 sm:gap-12">
          <div>
            <p class="text-xs font-medium text-ink mb-2.5">KTP</p>
            <div class="pond-circle-wrapper" x-data wire:ignore>
              <input type="file" name="ktp" accept="image/png,image/jpeg,image/webp" aria-label="Unggah foto KTP wali"
                     x-init="initTebuirengFilePond($el, 'Pilih berkas', {
                       upload: (file, load, error, progress) => $wire.upload('ktp', file, load, error, (e) => progress(true, e.detail.progress, 100)),
                       remove: () => $wire.set('ktp', null)
                     })" />
              <p class="mt-2.5 text-xs text-ink/80 text-center">Format gambar (JPG/PNG)</p>
            </div>
          </div>
          <div>
            <p class="text-xs font-medium text-ink mb-2.5">KK</p>
            <div class="pond-circle-wrapper" x-data wire:ignore>
              <input type="file" name="kk" accept="image/png,image/jpeg,image/webp" aria-label="Unggah foto Kartu Keluarga"
                     x-init="initTebuirengFilePond($el, 'Pilih berkas', {
                       upload: (file, load, error, progress) => $wire.upload('kk', file, load, error, (e) => progress(true, e.detail.progress, 100)),
                       remove: () => $wire.set('kk', null)
                     })" />
              <p class="mt-2.5 text-xs text-ink/80 text-center">Format gambar (JPG/PNG)</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Santri Section -->
      <section>
        <h2 class="text-2xl sm:text-3xl font-bold text-forest tracking-tight mb-5">Santri</h2>
        <div class="max-w-lg space-y-4 mb-7">
          <div>
            <label for="nama_santri" class="block text-xs font-medium text-ink mb-1.5">Nama lengkap santri</label>
            <input id="nama_santri" wire:model="nama_santri" type="text"
                   placeholder="Nama sesuai akta kelahiran"
                   class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink placeholder:text-ink/50 focus:outline-none focus:border-forest" />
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
                <option value="">Pilih unit pendidikan</option>
                <option value="SMP">SMP (Sekolah Menengah Pertama)</option>
                <option value="SMA">SMA (Sekolah Menengah Atas)</option>
                <option value="MA">MA (Madrasah Aliyah)</option>
              </select>
              <svg class="w-4 h-4 text-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </div>
            @error('unit_pendidikan') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="flex flex-wrap gap-8 sm:gap-12">
          <div>
            <p class="text-xs font-medium text-ink mb-2.5">Pas foto</p>
            <div class="pond-circle-wrapper" x-data wire:ignore>
              <input type="file" name="pas_foto" accept="image/png,image/jpeg,image/webp" aria-label="Unggah pas foto santri"
                     x-init="initTebuirengFilePond($el, 'Pilih berkas', {
                       upload: (file, load, error, progress) => $wire.upload('pasFoto', file, load, error, (e) => progress(true, e.detail.progress, 100)),
                       remove: () => $wire.set('pasFoto', null)
                     })" />
              <p class="mt-2.5 text-xs text-ink/80 text-center">Format gambar (JPG/PNG)</p>
            </div>
          </div>
          <div>
            <p class="text-xs font-medium text-ink mb-2.5">Akta kelahiran</p>
            <div class="pond-circle-wrapper" x-data wire:ignore>
              <input type="file" name="akta_kelahiran" accept="image/png,image/jpeg,image/webp" aria-label="Unggah foto akta kelahiran"
                     x-init="initTebuirengFilePond($el, 'Pilih berkas', {
                       upload: (file, load, error, progress) => $wire.upload('aktaKelahiran', file, load, error, (e) => progress(true, e.detail.progress, 100)),
                       remove: () => $wire.set('aktaKelahiran', null)
                     })" />
              <p class="mt-2.5 text-xs text-ink/80 text-center">Format gambar (JPG/PNG)</p>
            </div>
          </div>
          <div>
            <p class="text-xs font-medium text-ink mb-2.5">Ijazah pendidikan terakhir</p>
            <div class="pond-circle-wrapper" x-data wire:ignore>
              <input type="file" name="ijazah" accept="image/png,image/jpeg,image/webp" aria-label="Unggah foto ijazah pendidikan terakhir"
                     x-init="initTebuirengFilePond($el, 'Pilih berkas', {
                       upload: (file, load, error, progress) => $wire.upload('ijazah', file, load, error, (e) => progress(true, e.detail.progress, 100)),
                       remove: () => $wire.set('ijazah', null)
                     })" />
              <p class="mt-2.5 text-xs text-ink/80 text-center">Format gambar (JPG/PNG)</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Biaya & Bukti Pembayaran Section -->
      <section>
        <h2 class="text-2xl sm:text-3xl font-bold text-forest tracking-tight mb-4 max-w-md leading-snug">
          Total biaya administrasi pendaftaran ulang (reguler):
        </h2>

        <div class="grid md:grid-cols-12 gap-8 items-start">
          <div class="md:col-span-5">
            <a href="{{ route('informasi.detail') }}" wire:navigate
               class="inline-block px-4 py-2 rounded-md bg-gold text-forest-dark text-xs font-semibold hover:brightness-95 transition mb-3">
              Informasi lebih lanjut
            </a>
            <div class="rounded-md border border-gold-border bg-cream px-6 py-10 text-center">
              <span class="text-2xl sm:text-3xl font-bold text-forest tabular-nums">{{ \App\Models\BiayaPendaftaran::formatRupiah($nominalReguler) }}</span>
            </div>
          </div>

          <div class="md:col-span-5">
            <p class="text-xs font-medium text-ink mb-2.5">Bukti Pembayaran</p>
            <div class="pond-circle-wrapper" x-data wire:ignore>
              <input type="file" name="bukti_pembayaran" accept="image/png,image/jpeg,image/webp" aria-label="Unggah gambar bukti pembayaran"
                     x-init="initTebuirengFilePond($el, 'Pilih berkas', {
                       upload: (file, load, error, progress) => $wire.upload('buktiPembayaran', file, load, error, (e) => progress(true, e.detail.progress, 100)),
                       remove: () => $wire.set('buktiPembayaran', null)
                     })" />
              <p class="mt-2.5 text-xs text-ink/80 text-center">Format gambar (JPG/PNG)</p>
            </div>
          </div>
        </div>

        <div class="mt-8">
          <button type="submit"
                  wire:loading.attr="disabled"
                  class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:bg-forest-dark transition disabled:opacity-60">
            <span wire:loading.remove>Kirim</span>
            <span wire:loading>Mengirim...</span>
            <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
            </svg>
          </button>
        </div>
      </section>

    </form>
  </main>

  <!-- Footer -->
  <footer class="bg-forest text-white mt-12">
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
