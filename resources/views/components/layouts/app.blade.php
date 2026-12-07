<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title ?? 'Pendaftaran Santri Baru — Pesantren Tebuireng 3' }}</title>
  <meta name="description" content="{{ $description ?? 'Portal resmi Pendaftaran Santri Baru (PSB) Pesantren Tebuireng 3 Riau.' }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  @stack('styles')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @livewireStyles
</head>
<body class="bg-cream text-ink min-h-screen flex flex-col">
  {{ $slot }}

  @livewireScripts
  @stack('scripts')
</body>
</html>
