<div class="flex-1 flex flex-col min-w-0">
  <header class="px-6 sm:px-10 lg:px-14 pt-6 pb-4 flex items-center justify-between gap-4">
    <div class="flex items-center gap-4 min-w-0">
      <button type="button" @click="mobileSidebarOpen = true" aria-label="Buka navigasi" class="md:hidden p-2 rounded-md border border-gold-border text-forest">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      <a href="{{ route('super-admin.biaya.index') }}" wire:navigate aria-label="Kembali" class="text-gold text-xl font-medium w-6 text-center shrink-0">$</a>
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight">Kelola biaya pendaftaran - detail</h1>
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

  <main class="flex-1 px-6 sm:px-10 lg:px-24 py-10">
    @if ($biaya)
      <div class="max-w-lg space-y-6">
        <div>
          <p class="text-xs text-ink/75 mb-1">Periode pendaftaran</p>
          <p class="text-lg font-medium text-ink tabular-nums">{{ $biaya->periode }}</p>
        </div>
        <div>
          <p class="text-xs text-ink/75 mb-1">Biaya untuk</p>
          <p class="text-lg font-medium text-ink">{{ strtolower($biaya->untuk) }}</p>
        </div>
        <div>
          <p class="text-xs text-ink/75 mb-1">Nominal pembayaran</p>
          <p class="text-lg font-medium text-ink tabular-nums">{{ \App\Models\BiayaPendaftaran::formatRupiah($biaya->nominal) }}</p>
        </div>
      </div>
    @else
      <p class="text-sm text-ink/70">Biaya pendaftaran tidak ditemukan.</p>
    @endif
  </main>
</div>
