<div class="min-h-screen flex flex-col" x-data="{ slide: 0, mapModalOpen: false, ...countdownTimer() }">

  <!-- Top Navigation Bar -->
  <header class="bg-forest text-white sticky top-0 z-40 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-4 sm:gap-6 min-w-0">
        <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3 shrink-0">
          <img src="/assets/images/logo-tebuireng-3.svg" alt="Logo Pesantren Tebuireng 3" class="w-9 h-9 object-contain" />
          <div class="leading-tight">
            <span class="block text-[9px] tracking-[0.14em] uppercase text-white/80 font-medium">PESANTREN</span>
            <span class="block text-sm sm:text-base font-bold tracking-tight whitespace-nowrap">Tebuireng 3</span>
          </div>
        </a>

        <nav class="hidden md:flex items-center gap-2.5 shrink-0">
          <a href="#informasi-pendaftaran"
             class="px-4 py-2 rounded-md bg-gold text-forest-dark text-xs font-semibold hover:brightness-95 transition whitespace-nowrap shrink-0">
            Informasi pendaftaran
          </a>
          <a href="{{ route('pendaftaran-awal') }}" wire:navigate
             class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-forest-dark/90 border border-white/15 text-white text-xs font-semibold hover:bg-forest-dark transition whitespace-nowrap shrink-0">
            <span>Daftar sekarang</span>
            <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
            </svg>
          </a>
        </nav>
      </div>

      <div class="flex items-center gap-3">
        <form action="#informasi-pendaftaran" @submit.prevent="document.getElementById('informasi-pendaftaran')?.scrollIntoView({ behavior: 'smooth' })" class="relative w-44 sm:w-72">
          <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gold">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <circle cx="11" cy="11" r="7" />
              <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
            </svg>
          </span>
          <input type="search"
                 wire:model.live.debounce.250ms="search"
                 aria-label="Telusuri informasi pendaftaran"
                 placeholder="Telusuri informasi pendaftaran"
                 class="w-full pl-9 pr-3 py-2 rounded-md bg-cream text-ink text-xs placeholder:text-ink/60 focus:outline-none focus:ring-2 focus:ring-gold" />
        </form>
      </div>
    </div>
    <!-- Mobile quick actions bar -->
    <div class="md:hidden px-4 pb-3 flex items-center gap-2">
      <a href="#informasi-pendaftaran"
         class="flex-1 text-center px-3 py-2 rounded-md bg-gold text-forest-dark text-xs font-semibold whitespace-nowrap">
        Informasi pendaftaran
      </a>
      <a href="{{ route('pendaftaran-awal') }}" wire:navigate
         class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-md bg-forest-dark border border-white/15 text-white text-xs font-semibold whitespace-nowrap">
        <span>Daftar sekarang</span>
        <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
        </svg>
      </a>
    </div>
  </header>

  @if (session('status_pendaftaran_ulang'))
    <div class="max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6">
      <div class="rounded-lg border border-forest/30 bg-sand px-4 py-3 text-xs sm:text-sm font-medium text-forest">
        {{ session('status_pendaftaran_ulang') }}
      </div>
    </div>
  @endif

  <main class="flex-1">
    <!-- Hero Section -->
    <section class="relative min-h-[470px] sm:min-h-[530px] flex items-center justify-center overflow-hidden bg-forest-dark">
      <img x-show="slide === 0"
           src="/assets/images/hero-masjid.jpg"
           alt="Masjid Utama Pesantren Tebuireng 3"
           class="absolute inset-0 w-full h-full object-cover" />
      <img x-show="slide === 1" x-cloak
           src="/assets/images/santri-hall.jpg"
           alt="Kegiatan Santri Pesantren Tebuireng 3"
           class="absolute inset-0 w-full h-full object-cover" />
      <div class="absolute inset-0 bg-forest/70"></div>

      <!-- Prev/Next Slide Controls -->
      <button type="button"
              @click="slide = slide === 0 ? 1 : 0"
              aria-label="Slide sebelumnya"
              class="hidden sm:flex absolute left-6 lg:left-16 z-20 w-10 h-10 rounded-md bg-forest/80 border border-gold/40 text-gold items-center justify-center hover:bg-forest transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
      </button>
      <button type="button"
              @click="slide = slide === 0 ? 1 : 0"
              aria-label="Slide berikutnya"
              class="hidden sm:flex absolute right-6 lg:right-16 z-20 w-10 h-10 rounded-md bg-forest/80 border border-gold/40 text-gold items-center justify-center hover:bg-forest transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
      </button>

      <!-- Center Hero Card + Countdown -->
      <div class="relative z-10 max-w-xl w-full mx-4 my-12 flex flex-col items-center">
        <div class="w-full bg-cream rounded-xl px-6 sm:px-10 py-8 text-center shadow-lg border border-gold-border/50">
          <p class="text-sm font-medium text-ink/80 mb-2">Pendaftaran Santri Baru</p>
          <h1 class="text-3xl sm:text-4xl font-bold text-forest tracking-tight mb-3" style="text-wrap: balance;">
            Pesantren Tebuireng 3
          </h1>
          <p class="text-sm text-ink/75 mb-6">Mencetak generasi yang agamis, terampil, dan mandiri.</p>
          <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('informasi.detail') }}" wire:navigate
               class="px-5 py-2.5 rounded-md bg-gold text-forest-dark text-xs font-semibold hover:brightness-95 transition whitespace-nowrap">
              Informasi pendaftaran
            </a>
            <a href="{{ route('pendaftaran-awal') }}" wire:navigate
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:bg-forest-dark transition whitespace-nowrap">
              <span>Daftar sekarang</span>
              <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
              </svg>
            </a>
          </div>
        </div>

        <!-- Countdown Strip -->
        <div class="w-[90%] bg-forest/95 border border-white/10 rounded-b-xl px-6 py-4 text-center text-white shadow-md">
          <p class="text-xs text-white/80 mb-1.5">Pendaftaran ditutup pada</p>
          <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 text-lg sm:text-2xl font-bold text-gold-border tabular-nums">
            <span x-text="days + ' Hari'">00 Hari</span>
            <span class="text-white/30 font-normal">|</span>
            <span x-text="hours + ' Jam'">20 Jam</span>
            <span class="text-white/30 font-normal">|</span>
            <span x-text="minutes + ' Menit'">00 Menit</span>
            <span class="text-white/30 font-normal">|</span>
            <span x-text="seconds + ' Detik'">00 Detik</span>
          </div>
        </div>

        <p class="mt-3 text-[11px] text-white/75">Foto masjid: ilustrasi &bull; Countdown pendaftaran</p>
      </div>
    </section>

    <!-- Sejarah Singkat -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-12">
      <div class="grid md:grid-cols-12 gap-8 lg:gap-12 items-start">
        <div class="md:col-span-7">
          <h2 class="text-3xl font-bold text-forest tracking-tight mb-5">Sejarah Singkat</h2>
          <p class="text-[15px] leading-relaxed text-ink/90">
            Pondok Pesantren Tebuireng Jombang Jawa Timur yang didirikan oleh Hadratus Syaikh KH. Muhammad Hasyim Asy'ari Pada tahun 1889, saat ini telah memiliki banyak cabang diseluruh indonesia, Pesantren Tebuireng 3 yang terletak di desa Petalongan Kec. Keritang Kab. Inhil Prov Riau adalah Pesantren cabang pertama yang berada diwilayah luar pulau Jawa. Pesantren Tebuireng 3 yang diresmikan pada tanggal 15 Syawwal 1434 H./22 Agustus 2013 M. oleh Dr(HC). KH. Salahuddin Wahid, selain mempelajari tentang pengetahuan agama Islam, ilmu syari'at, dan bahasa Arab, juga mengajarkan enterpreneurship kepada para santri, Sehingga diharapkan dapat meluluskan alumni yang memiliki ketrampilan, wawasan keagamaan yang utuh dan mampu menggunakan literatur kitab kuning sebagai referensi serta memiliki akhlakul karimah yang tinggi.
          </p>
        </div>
        <div class="md:col-span-5">
          <div class="rounded-xl overflow-hidden border border-gold-border/60 bg-sand">
            <img src="/assets/images/santri-hall.jpg"
                 alt="Kegiatan mengaji santri Pesantren Tebuireng 3"
                 class="w-full h-72 sm:h-80 object-cover" />
          </div>
        </div>
      </div>
    </section>

    <!-- Lokasi -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <h2 class="text-3xl font-bold text-forest tracking-tight mb-5">Lokasi</h2>
      <div class="relative rounded-xl overflow-hidden border border-gold-border/60 bg-sand">
        <img src="/assets/images/lokasi-campus.jpg"
             alt="Peta satelit kawasan Pesantren Tebuireng 3 di Petalongan, Keritang, Indragiri Hilir, Riau"
             class="w-full h-72 sm:h-96 object-cover" />
        <div class="absolute top-4 left-4 bg-cream/95 border border-gold-border rounded-md px-3 py-1.5 flex items-center gap-2 text-xs font-medium text-ink shadow-sm">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z" />
            <circle cx="12" cy="11" r="2.2" />
          </svg>
          <span>Petalongan, Keritang, Indragiri Hilir, Riau</span>
        </div>
        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/60 to-transparent px-4 py-2.5">
          <p class="text-[11px] text-white/85">Citra: Esri, Maxar, Earthstar Geographics</p>
        </div>
      </div>
      <div class="mt-6 flex justify-center">
        <button type="button"
                @click="mapModalOpen = true"
                class="px-6 py-2.5 rounded-md bg-gold text-forest-dark text-xs font-semibold hover:brightness-95 transition">
          Lihat lokasi
        </button>
      </div>
    </section>

    <!-- Informasi Pendaftaran -->
    <section id="informasi-pendaftaran" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-20">
      <h2 class="text-3xl font-bold text-forest tracking-tight mb-2">Informasi Pendaftaran</h2>
      <p class="text-sm text-ink/75 mb-6">Beberapa informasi yang harus Anda ketahui.</p>

      <div class="relative max-w-sm mb-6">
        <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gold">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <circle cx="11" cy="11" r="7" />
            <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
          </svg>
        </span>
        <input type="search"
               wire:model.live.debounce.250ms="search"
               aria-label="Telusuri informasi"
               placeholder="Telusuri informasi"
               class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-cream border border-gold-border text-sm placeholder:text-ink/50 focus:outline-none focus:border-forest" />
      </div>

      <div class="space-y-3">
        @forelse ($informasiList as $item)
          <a href="{{ route('informasi.detail', ['id' => $item->id]) }}" wire:navigate
             wire:key="info-home-{{ $item->id }}"
             class="flex items-center justify-between gap-4 px-5 py-4 rounded-lg bg-cream border border-gold-border hover:border-forest hover:bg-sand/40 transition group">
            <span class="text-sm font-semibold text-forest group-hover:translate-x-0.5 transition-transform">{{ $item->judul }}</span>
            <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
            </svg>
          </a>
        @empty
          <p class="text-sm text-ink/70 py-4">Tidak ada informasi yang sesuai dengan pencarian.</p>
        @endforelse
      </div>
    </section>
  </main>

  <!-- Modal Detail Lokasi -->
  <div x-show="mapModalOpen" x-cloak
       @keydown.escape.window="mapModalOpen = false"
       class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.outside="mapModalOpen = false"
         class="bg-cream border border-gold-border rounded-xl max-w-lg w-full p-6 shadow-xl">
      <div class="flex items-start justify-between gap-4 mb-4">
        <div>
          <h3 class="text-lg font-bold text-forest">Alamat Pesantren Tebuireng 3</h3>
          <p class="text-xs text-ink/70 mt-1">Desa Petalongan, Kec. Keritang, Kab. Indragiri Hilir, Provinsi Riau</p>
        </div>
        <button type="button" @click="mapModalOpen = false" aria-label="Tutup modal" class="p-1.5 rounded-md text-ink/70 hover:bg-sand">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <img src="/assets/images/lokasi-campus.jpg" alt="Lokasi Pesantren Tebuireng 3" class="w-full h-56 object-cover rounded-lg border border-gold-border mb-4" />
      <div class="flex items-center justify-between gap-3">
        <span class="text-xs text-ink/75">Koordinat: 0°52'14"S 102°48'20"E</span>
        <button type="button" @click="mapModalOpen = false" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-forest text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid sm:grid-cols-3 gap-8">
      <div>
        <p class="text-sm font-semibold mb-4">&copy; Pesantren Tebuireng 3</p>
        <img src="/assets/images/logo-tebuireng-3.svg" alt="Emblem Pesantren Tebuireng 3" class="w-14 h-14 object-contain" />
      </div>
      <div class="space-y-2.5 text-xs text-white/90">
        <a href="{{ route('informasi.detail') }}" wire:navigate class="block hover:text-gold transition">Informasi pendaftaran</a>
        <a href="{{ route('pendaftaran-awal') }}" wire:navigate class="block hover:text-gold transition">Daftar sekarang</a>
        <a href="{{ route('hasil-tes') }}" wire:navigate class="block hover:text-gold transition">Hasil tes seleksi</a>
        <a href="{{ route('pendaftaran-ulang') }}" wire:navigate class="block hover:text-gold transition">Pendaftaran ulang</a>
        <a href="{{ route('login') }}" wire:navigate class="block hover:text-gold transition">Login admin</a>
      </div>
      <div class="space-y-2.5 text-xs text-white/90">
        <a href="#informasi-pendaftaran" class="block hover:text-gold transition">Instagram</a>
        <a href="#informasi-pendaftaran" class="block hover:text-gold transition">YouTube</a>
        <a href="#informasi-pendaftaran" class="block hover:text-gold transition">Facebook</a>
        <p>WhatsApp (085920226291)</p>
      </div>
    </div>
  </footer>

</div>
