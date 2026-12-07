<div class="flex-1 flex flex-col min-w-0" x-data="{ previewOpen: false, previewTitle: '', previewFile: '', previewSrc: '/assets/images/santri-hall.jpg' }">
  <header class="px-6 sm:px-10 lg:px-14 pt-6 pb-4 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
      <button type="button" @click="mobileSidebarOpen = true" aria-label="Buka navigasi" class="md:hidden p-2 rounded-md border border-gold-border text-forest">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      <h1 class="text-xl sm:text-2xl font-bold text-forest tracking-tight">Riwayat pembayaran &mdash; {{ $pendaftaran?->nama_santri ?? 'Santri' }}</h1>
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
    <div class="max-w-3xl space-y-6">
      @forelse ($entries as $entry)
        <article wire:key="riwayat-{{ $entry->id }}" class="rounded-md border border-gold-border bg-cream p-6 sm:p-8 relative">
          <div class="flex items-start justify-between gap-4 mb-5">
            <h2 class="text-sm font-bold text-forest">Pembayaran {{ $loop->iteration }}</h2>
            <button type="button" wire:click="deleteEntry({{ $entry->id }})" aria-label="Hapus Pembayaran {{ $loop->iteration }}" class="text-gold hover:text-red-700 transition">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2m2 0v14a1 1 0 01-1 1H7a1 1 0 01-1-1V6h12z" />
              </svg>
            </button>
          </div>

          <div class="space-y-1 text-sm text-ink mb-4 tabular-nums">
            <p><span class="font-bold text-forest">Nominal:</span> {{ \App\Models\BiayaPendaftaran::formatRupiah($entry->nominal) }}</p>
            <p><span class="font-bold text-forest">Tunggakan:</span> {{ \App\Models\BiayaPendaftaran::formatRupiah($entry->tunggakan) }}</p>
            <p><span class="font-bold text-forest">Tanggal pembayaran:</span> {{ $entry->tanggal_pembayaran }}</p>
            <p><span class="font-bold text-forest">Status konfirmasi:</span> {{ $entry->status_konfirmasi }}</p>
            <p class="font-bold text-forest pt-0.5">Bukti pembayaran:</p>
          </div>

          <button type="button"
                  @click="previewTitle = 'Pembayaran {{ $loop->iteration }}'; previewFile = @js($entry->bukti_name ?? 'bukti_pembayaran.jpg'); previewSrc = @js($entry->bukti_path ?? '/assets/images/santri-hall.jpg'); previewOpen = true"
                  class="w-64 h-40 rounded-md border border-gold-border bg-sand hover:bg-[#E7E0C9] transition flex flex-col items-center justify-center gap-2">
            <svg class="w-9 h-9 text-ink/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
              <rect x="3" y="4" width="18" height="16" rx="2.5" />
              <circle cx="8.5" cy="9.5" r="1.5" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5.2-5.2a1.2 1.2 0 00-1.7 0L8 17l-2.2-2.2a1.2 1.2 0 00-1.7 0L3 16" />
            </svg>
            <span class="text-xs text-ink/85">{{ $entry->bukti_name ?? 'bukti_pembayaran.jpg' }}</span>
          </button>
        </article>
      @empty
        <div class="rounded-md border border-gold-border bg-cream p-6 text-sm text-ink/70">
          Belum ada catatan riwayat pembayaran.
        </div>
      @endforelse
    </div>
  </main>

  <!-- Image Preview Modal -->
  <div x-show="previewOpen" x-cloak
       @keydown.escape.window="previewOpen = false"
       class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55">
    <div @click.outside="previewOpen = false" class="bg-cream border border-gold-border rounded-xl max-w-md w-full p-6 shadow-xl">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="text-base font-bold text-forest" x-text="previewTitle"></h3>
          <p class="text-xs text-ink/70" x-text="previewFile"></p>
        </div>
        <button type="button" @click="previewOpen = false" aria-label="Tutup" class="p-1.5 text-ink/70 hover:bg-sand rounded-md">&times;</button>
      </div>
      <img :src="previewSrc" alt="Bukti pembayaran" class="w-full h-56 object-cover rounded-lg border border-gold-border mb-4" />
      <div class="flex justify-end">
        <button type="button" @click="previewOpen = false" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold">Tutup</button>
      </div>
    </div>
  </div>
</div>
