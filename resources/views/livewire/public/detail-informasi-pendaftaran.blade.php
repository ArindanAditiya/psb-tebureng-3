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
    <h1 class="text-sm sm:text-base font-bold tracking-wide uppercase">DETAIL INFORMASI</h1>
    <div class="w-10"></div>
  </header>

  <!-- Main Content -->
  <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-10 py-10 sm:py-14">
    <div class="grid lg:grid-cols-12 gap-10 items-start">

      <!-- Dynamic Article Content -->
      <article class="lg:col-span-8">
        @if ($activeItem)
          <h2 class="text-2xl sm:text-3xl font-bold text-forest tracking-tight mb-4">{{ $activeItem->judul }}</h2>
          <p class="text-xs font-medium text-ink/70 mb-5">Periode {{ $activeItem->periode }} &bull; {{ $activeItem->jenis }}</p>
          <div class="space-y-4 text-[15px] leading-relaxed text-ink/90">
            {!! $activeItem->isi_html !!}
          </div>
        @else
          <p class="text-sm text-ink/75">Informasi pendaftaran belum tersedia.</p>
        @endif

        <div class="mt-12">
          <a href="{{ route('home') }}" wire:navigate
             class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-gold text-forest-dark text-xs font-semibold hover:brightness-95 transition">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6l-6 6 6 6" />
            </svg>
            <span>Kembali</span>
          </a>
        </div>
      </article>

      <!-- Topic Selector Sidebar -->
      <aside class="lg:col-span-4 space-y-3">
        @foreach ($items as $item)
          <button type="button"
                  wire:key="tab-{{ $item->id }}"
                  wire:click="selectTab({{ $item->id }})"
                  class="w-full text-left px-5 py-4 rounded-lg border flex items-center justify-between gap-3 transition {{ $activeItem && $activeItem->id === $item->id ? 'bg-sand border-gold-border' : 'bg-cream border-gold-border hover:bg-sand/50' }}">
            <span class="text-xs sm:text-sm font-semibold text-forest">{{ $item->judul }}</span>
            <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
            </svg>
          </button>
        @endforeach
      </aside>

    </div>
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
