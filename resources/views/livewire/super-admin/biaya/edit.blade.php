<div class="flex-1 flex flex-col min-w-0">
  <header class="px-6 sm:px-10 lg:px-14 pt-6 pb-4 flex items-center justify-between gap-4">
    <div class="flex items-center gap-4 min-w-0">
      <button type="button" @click="mobileSidebarOpen = true" aria-label="Buka navigasi" class="md:hidden p-2 rounded-md border border-gold-border text-forest">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      <a href="{{ route('super-admin.biaya.index') }}" wire:navigate aria-label="Kembali" class="text-gold text-xl font-medium w-6 text-center shrink-0">$</a>
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight">Kelola Biaya pendaftaran - create/update</h1>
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

  <main class="flex-1 px-6 sm:px-10 lg:px-14 py-8">
    <form wire:submit="save" class="max-w-lg mx-auto space-y-4">
      <div>
        <label for="periode" class="block text-xs font-medium text-ink mb-1.5">Periode pendaftaran</label>
        <div class="relative">
          <select id="periode" wire:model="periode"
                  class="w-full appearance-none px-4 py-3 pr-10 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest">
            <option value="2025/2026">2025/2026</option>
            <option value="2024/2025">2024/2025</option>
            <option value="2026/2027">2026/2027</option>
          </select>
          <svg class="w-4 h-4 text-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </div>
        @error('periode') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="biaya_untuk" class="block text-xs font-medium text-ink mb-1.5">Biaya untuk</label>
        <div class="relative">
          <select id="biaya_untuk" wire:model="untuk"
                  class="w-full appearance-none px-4 py-3 pr-10 rounded-md bg-white/80 border border-gold-border text-sm text-ink focus:outline-none focus:border-forest">
            <option value="Pesantren">Pesantren</option>
            <option value="Pendaftaran ulang reguler">Pendaftaran ulang reguler</option>
          </select>
          <svg class="w-4 h-4 text-gold pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </div>
        @error('untuk') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="nominal" class="block text-xs font-medium text-ink mb-1.5">Nominal pembayaran</label>
        <input id="nominal" wire:model="nominal" type="text"
               class="w-full px-4 py-3 rounded-md bg-white/80 border border-gold-border text-sm text-ink tabular-nums focus:outline-none focus:border-forest" />
        @error('nominal') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
      </div>

      <div class="pt-4">
        <button type="submit"
                wire:loading.attr="disabled"
                class="inline-flex items-center gap-4 px-5 py-3 rounded-md bg-forest text-white text-xs font-semibold hover:bg-forest-dark transition disabled:opacity-60">
          <span>Tambahkan / update</span>
          <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
          </svg>
        </button>
      </div>
    </form>
  </main>
</div>
