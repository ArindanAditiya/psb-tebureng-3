@php
  $isRiwayat = request()->routeIs('admin-pembayaran.riwayat');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title ?? 'Admin Pembayaran — Pesantren Tebuireng 3' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  @stack('styles')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @livewireStyles
</head>
<body class="bg-cream text-ink min-h-screen flex" x-data="{ mobileSidebarOpen: false }">

  <!-- Compact Sidebar (Admin Pembayaran) -->
  <aside class="hidden md:flex w-24 shrink-0 bg-forest text-white flex-col items-center py-6">
    <a href="{{ route('admin-pembayaran.transaksi.index') }}" wire:navigate aria-label="Dashboard Pembayaran" class="mb-12 text-gold hover:opacity-80">
      <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
        <rect x="4" y="4" width="6" height="6" rx="1" />
        <rect x="14" y="4" width="6" height="6" rx="1" />
        <rect x="4" y="14" width="6" height="6" rx="1" />
        <rect x="14" y="14" width="6" height="6" rx="1" />
      </svg>
    </a>
    <nav class="flex flex-col items-center gap-6">
      <a href="{{ route('admin-pembayaran.transaksi.index') }}" wire:navigate aria-label="Transaksi pembayaran"
         class="w-12 h-12 rounded-md border border-gold/80 flex items-center justify-center text-gold">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
        </svg>
      </a>
    </nav>
  </aside>

  <!-- Mobile Drawer -->
  <div x-show="mobileSidebarOpen" x-cloak class="fixed inset-0 z-50 md:hidden flex">
    <div @click="mobileSidebarOpen = false" class="fixed inset-0 bg-black/50"></div>
    <aside class="relative z-10 w-64 bg-forest text-white flex flex-col px-4 py-6">
      <div class="flex items-center justify-between px-2 mb-6">
        <span class="text-sm font-bold text-gold">Admin Pembayaran</span>
        <button type="button" @click="mobileSidebarOpen = false" aria-label="Tutup menu" class="p-1 text-white/80">&times;</button>
      </div>
      <nav class="space-y-2 text-xs">
        <a href="{{ route('admin-pembayaran.transaksi.index') }}" wire:navigate class="block px-4 py-3 rounded-md {{ ! $isRiwayat ? 'border border-gold/80 font-semibold' : 'hover:bg-forest-dark' }}">Transaksi pembayaran</a>
        <a href="{{ route('admin-pembayaran.riwayat') }}" wire:navigate class="block px-4 py-3 rounded-md {{ $isRiwayat ? 'border border-gold/80 font-semibold' : 'hover:bg-forest-dark' }}">Riwayat pembayaran</a>
      </nav>
    </aside>
  </div>

  <!-- Main Content -->
  <div class="flex-1 flex flex-col min-w-0">
    {{ $slot }}
  </div>

  @livewireScripts
  @stack('scripts')
</body>
</html>
