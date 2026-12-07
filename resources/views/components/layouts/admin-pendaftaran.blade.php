@php
  $isDashboard = request()->routeIs('admin-pendaftaran.dashboard');
  $isAwal = request()->routeIs('admin-pendaftaran.pendaftaran-awal.*');
  $isTes = request()->routeIs('admin-pendaftaran.tes-seleksi.*');
  $isUlang = request()->routeIs('admin-pendaftaran.pendaftaran-ulang.*');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title ?? 'Admin Pendaftaran — Pesantren Tebuireng 3' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  @stack('styles')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @livewireStyles
</head>
<body class="bg-cream text-ink min-h-screen flex" x-data="{ mobileSidebarOpen: false }">

  @if ($isDashboard)
    <!-- Expanded Sidebar -->
    <aside class="hidden md:flex w-64 shrink-0 bg-forest text-white flex-col px-4 py-6">
      <a href="{{ route('admin-pendaftaran.dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 mb-10">
        <img src="/assets/images/logo-tebuireng-3.svg" alt="Logo Pesantren Tebuireng 3" class="w-9 h-9 object-contain" />
        <div class="leading-tight">
          <span class="block text-[9px] tracking-[0.14em] uppercase text-white/80 font-medium">PESANTREN</span>
          <span class="block text-sm font-bold tracking-tight">Tebuireng 3</span>
        </div>
      </a>

      <nav class="space-y-4">
        <a href="{{ route('admin-pendaftaran.dashboard') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-3 rounded-md border border-gold/80 text-white text-xs font-semibold">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
          </svg>
          <span>Beranda</span>
        </a>

        <a href="{{ route('admin-pendaftaran.pendaftaran-awal.index') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-3 rounded-md text-white/90 hover:bg-forest-dark text-xs font-medium transition">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
          </svg>
          <span>Pendaftaran awal</span>
        </a>

        <a href="{{ route('admin-pendaftaran.tes-seleksi.index') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-3 rounded-md text-white/90 hover:bg-forest-dark text-xs font-medium transition">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <span>Tes seleksi</span>
        </a>

        <a href="{{ route('admin-pendaftaran.pendaftaran-ulang.index') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-3 rounded-md text-white/90 hover:bg-forest-dark text-xs font-medium transition">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
          </svg>
          <span>Pendaftaran ulang</span>
        </a>
      </nav>
    </aside>
  @else
    <!-- Compact Sidebar -->
    <aside class="hidden md:flex w-24 shrink-0 bg-forest text-white flex-col items-center py-6">
      <a href="{{ route('admin-pendaftaran.dashboard') }}" wire:navigate aria-label="Dashboard Admin Pendaftaran" class="mb-12">
        <img src="/assets/images/logo-tebuireng-3.svg" alt="Logo Pesantren Tebuireng 3" class="w-9 h-9 object-contain" />
      </a>
      <nav class="flex flex-col items-center gap-6">
        <a href="{{ route('admin-pendaftaran.dashboard') }}" wire:navigate aria-label="Beranda"
           class="w-12 h-12 rounded-md flex items-center justify-center text-gold hover:bg-forest-dark transition">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
          </svg>
        </a>
        <a href="{{ route('admin-pendaftaran.pendaftaran-awal.index') }}" wire:navigate aria-label="Pendaftaran awal"
           class="w-12 h-12 rounded-md flex items-center justify-center text-gold {{ $isAwal ? 'border border-gold/80' : 'hover:bg-forest-dark transition' }}">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
          </svg>
        </a>
        <a href="{{ route('admin-pendaftaran.tes-seleksi.index') }}" wire:navigate aria-label="Tes seleksi"
           class="w-12 h-12 rounded-md flex items-center justify-center text-gold {{ $isTes ? 'border border-gold/80' : 'hover:bg-forest-dark transition' }}">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </a>
        <a href="{{ route('admin-pendaftaran.pendaftaran-ulang.index') }}" wire:navigate aria-label="Pendaftaran ulang"
           class="w-12 h-12 rounded-md flex items-center justify-center text-gold {{ $isUlang ? 'border border-gold/80' : 'hover:bg-forest-dark transition' }}">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
          </svg>
        </a>
      </nav>
    </aside>
  @endif

  <!-- Mobile Drawer -->
  <div x-show="mobileSidebarOpen" x-cloak class="fixed inset-0 z-50 md:hidden flex">
    <div @click="mobileSidebarOpen = false" class="fixed inset-0 bg-black/50"></div>
    <aside class="relative z-10 w-64 bg-forest text-white flex flex-col px-4 py-6">
      <div class="flex items-center justify-between px-2 mb-6">
        <span class="text-sm font-bold text-gold">Admin Pendaftaran</span>
        <button type="button" @click="mobileSidebarOpen = false" aria-label="Tutup menu" class="p-1 text-white/80">&times;</button>
      </div>
      <nav class="space-y-2 text-xs">
        <a href="{{ route('admin-pendaftaran.dashboard') }}" wire:navigate class="block px-4 py-3 rounded-md {{ $isDashboard ? 'border border-gold/80 font-semibold' : 'hover:bg-forest-dark' }}">Beranda</a>
        <a href="{{ route('admin-pendaftaran.pendaftaran-awal.index') }}" wire:navigate class="block px-4 py-3 rounded-md {{ $isAwal ? 'border border-gold/80 font-semibold' : 'hover:bg-forest-dark' }}">Pendaftaran awal</a>
        <a href="{{ route('admin-pendaftaran.tes-seleksi.index') }}" wire:navigate class="block px-4 py-3 rounded-md {{ $isTes ? 'border border-gold/80 font-semibold' : 'hover:bg-forest-dark' }}">Tes seleksi</a>
        <a href="{{ route('admin-pendaftaran.pendaftaran-ulang.index') }}" wire:navigate class="block px-4 py-3 rounded-md {{ $isUlang ? 'border border-gold/80 font-semibold' : 'hover:bg-forest-dark' }}">Pendaftaran ulang</a>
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
