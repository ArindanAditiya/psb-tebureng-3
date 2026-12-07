@php
  $isDashboard = request()->routeIs('super-admin.dashboard');
  $isUsers = request()->routeIs('super-admin.pengguna.*');
  $isInfo = request()->routeIs('super-admin.informasi.*');
  $isFees = request()->routeIs('super-admin.biaya.*');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title ?? 'Super Admin — Pesantren Tebuireng 3' }}</title>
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
      <div class="px-3 mb-10">
        <a href="{{ route('super-admin.dashboard') }}" wire:navigate aria-label="Dashboard Super Admin" class="inline-flex items-center justify-center text-gold">
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <rect x="4" y="4" width="6" height="6" rx="1" />
            <rect x="14" y="4" width="6" height="6" rx="1" />
            <rect x="4" y="14" width="6" height="6" rx="1" />
            <rect x="14" y="14" width="6" height="6" rx="1" />
          </svg>
        </a>
      </div>

      <nav class="space-y-4">
        <a href="{{ route('super-admin.dashboard') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-3 rounded-md border border-gold/80 text-white text-xs font-semibold">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
          </svg>
          <span>Beranda</span>
        </a>

        <a href="{{ route('super-admin.pengguna.index') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-3 rounded-md text-white/90 hover:bg-forest-dark text-xs font-medium transition">
          <svg class="w-4 h-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <circle cx="12" cy="8" r="3.5" />
            <path stroke-linecap="round" d="M5 20a7 7 0 0114 0" />
          </svg>
          <span>Kelola pengguna</span>
        </a>

        <a href="{{ route('super-admin.informasi.index') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-3 rounded-md text-white/90 hover:bg-forest-dark text-xs font-medium transition">
          <span class="w-4 h-4 text-gold font-semibold flex items-center justify-center text-sm shrink-0">i</span>
          <span>Informasi pendaftaran</span>
        </a>

        <a href="{{ route('super-admin.biaya.index') }}" wire:navigate
           class="flex items-center gap-3 px-4 py-3 rounded-md text-white/90 hover:bg-forest-dark text-xs font-medium transition">
          <span class="w-4 h-4 text-gold font-semibold flex items-center justify-center text-sm shrink-0">$</span>
          <span>Biaya pendaftaran</span>
        </a>
      </nav>
    </aside>
  @else
    <!-- Compact Sidebar -->
    <aside class="hidden md:flex w-24 shrink-0 bg-forest text-white flex-col items-center py-6">
      <a href="{{ route('super-admin.dashboard') }}" wire:navigate aria-label="Dashboard Super Admin" class="mb-12 text-gold hover:opacity-80">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
          <rect x="4" y="4" width="6" height="6" rx="1" />
          <rect x="14" y="4" width="6" height="6" rx="1" />
          <rect x="4" y="14" width="6" height="6" rx="1" />
          <rect x="14" y="14" width="6" height="6" rx="1" />
        </svg>
      </a>

      <nav class="flex flex-col items-center gap-6">
        <a href="{{ route('super-admin.dashboard') }}" wire:navigate aria-label="Beranda"
           class="w-12 h-12 rounded-md flex items-center justify-center text-gold hover:bg-forest-dark transition">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
          </svg>
        </a>
        <a href="{{ route('super-admin.pengguna.index') }}" wire:navigate aria-label="Kelola pengguna"
           class="w-12 h-12 rounded-md flex items-center justify-center text-gold {{ $isUsers ? 'border border-gold/80' : 'hover:bg-forest-dark transition' }}">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <circle cx="12" cy="8" r="3.5" />
            <path stroke-linecap="round" d="M5 20a7 7 0 0114 0" />
          </svg>
        </a>
        <a href="{{ route('super-admin.informasi.index') }}" wire:navigate aria-label="Kelola informasi"
           class="w-12 h-12 rounded-md flex items-center justify-center text-gold text-lg font-medium {{ $isInfo ? 'border border-gold/80' : 'hover:bg-forest-dark transition' }}">
          i
        </a>
        <a href="{{ route('super-admin.biaya.index') }}" wire:navigate aria-label="Kelola biaya"
           class="w-12 h-12 rounded-md flex items-center justify-center text-gold text-lg font-medium {{ $isFees ? 'border border-gold/80' : 'hover:bg-forest-dark transition' }}">
          $
        </a>
      </nav>
    </aside>
  @endif

  <!-- Mobile Drawer -->
  <div x-show="mobileSidebarOpen" x-cloak class="fixed inset-0 z-50 md:hidden flex">
    <div @click="mobileSidebarOpen = false" class="fixed inset-0 bg-black/50"></div>
    <aside class="relative z-10 w-64 bg-forest text-white flex flex-col px-4 py-6">
      <div class="flex items-center justify-between px-2 mb-6">
        <span class="text-sm font-bold text-gold">Super Admin</span>
        <button type="button" @click="mobileSidebarOpen = false" aria-label="Tutup menu" class="p-1 text-white/80">&times;</button>
      </div>
      <nav class="space-y-2 text-xs">
        <a href="{{ route('super-admin.dashboard') }}" wire:navigate class="block px-4 py-3 rounded-md {{ $isDashboard ? 'border border-gold/80 font-semibold' : 'hover:bg-forest-dark' }}">Beranda</a>
        <a href="{{ route('super-admin.pengguna.index') }}" wire:navigate class="block px-4 py-3 rounded-md {{ $isUsers ? 'border border-gold/80 font-semibold' : 'hover:bg-forest-dark' }}">Kelola pengguna</a>
        <a href="{{ route('super-admin.informasi.index') }}" wire:navigate class="block px-4 py-3 rounded-md {{ $isInfo ? 'border border-gold/80 font-semibold' : 'hover:bg-forest-dark' }}">Informasi pendaftaran</a>
        <a href="{{ route('super-admin.biaya.index') }}" wire:navigate class="block px-4 py-3 rounded-md {{ $isFees ? 'border border-gold/80 font-semibold' : 'hover:bg-forest-dark' }}">Biaya pendaftaran</a>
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
