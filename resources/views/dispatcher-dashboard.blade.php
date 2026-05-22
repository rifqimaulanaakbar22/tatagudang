<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dispatcher Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
<div class="flex min-h-screen bg-slate-50 font-sans">
  <!-- Sidebar -->
  @include('components.sidebar', ['activeNav' => $activeNav ?? 'dashboard'])

  <!-- Main content -->
  <div class="flex-1 flex flex-col ml-64 min-h-screen">
    <!-- Top bar -->
    <header class="bg-white border-b border-slate-200 px-8 py-3.5 flex items-center justify-between sticky top-0 z-10">
      <div>
        <h1 class="text-lg font-bold text-slate-900">Dispatcher Dashboard</h1>
        <p class="text-xs text-slate-400 mt-0.5">{{ now()->format('l, F j, Y') }} &nbsp;·&nbsp; {{ now()->format('H:i') }} EST</p>
      </div>
      <div class="flex items-center gap-3">
        <div class="relative hidden sm:block">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
          </svg>
          <input type="text" placeholder="Search..." class="pl-8 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all w-48 placeholder-slate-400">
        </div>
        <button class="relative p-2 rounded-lg hover:bg-slate-100 text-slate-500 hover:text-slate-700 transition-colors">
          <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
          </svg>
          <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-500 border-2 border-white"></span>
        </button>
        <button class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-lg hover:bg-slate-100 transition-colors">
          <div class="w-7 h-7 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold">JD</div>
          <span class="text-sm font-medium text-slate-700 hidden md:block">Jordan Davis</span>
          <svg class="w-3.5 h-3.5 text-slate-400 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
          </svg>
        </button>
      </div>
    </header>

    <!-- Page content -->
    <main class="flex-1 px-8 py-6 flex flex-col gap-6">
      <!-- Stats row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @include('components.stat-card', [
          'title' => 'Total Shipments',
          'value' => $stats['totalShipments'] ?? 284,
          'subtitle' => 'vs last month',
          'trend' => ['+12.4%', true],
          'accentColor' => 'text-blue-600',
          'iconBg' => 'bg-blue-50',
          'icon' => 'package'
        ])
        @include('components.stat-card', [
          'title' => 'Active Drivers',
          'value' => $stats['activeDrivers'] ?? 18,
          'subtitle' => 'currently on route',
          'trend' => ['+3', true],
          'accentColor' => 'text-emerald-600',
          'iconBg' => 'bg-emerald-50',
          'icon' => 'truck'
        ])
        @include('components.stat-card', [
          'title' => 'Pending Deliveries',
          'value' => $stats['pendingDeliveries'] ?? 47,
          'subtitle' => 'awaiting dispatch',
          'trend' => ['-5.2%', false],
          'accentColor' => 'text-amber-600',
          'iconBg' => 'bg-amber-50',
          'icon' => 'clock'
        ])
        @include('components.stat-card', [
          'title' => 'On-Time Rate',
          'value' => ($stats['onTimeRate'] ?? 94.2) . '%',
          'subtitle' => 'last 30 days',
          'trend' => ['+1.8%', true],
          'accentColor' => 'text-slate-700',
          'iconBg' => 'bg-slate-100',
          'icon' => 'trending'
        ])
      </div>

      <!-- Map + Table split -->
      <div class="flex gap-5 flex-1" style="min-height: 0; height: calc(100vh - 280px);">
        <div class="flex flex-col" style="flex: 0 0 55%; min-width: 0;">
          @include('components.live-map', ['drivers' => $drivers ?? []])
        </div>
        <div class="flex flex-col flex-1 min-w-0">
          @include('components.shipments-table', ['shipments' => $shipments ?? []])
        </div>
      </div>
    </main>
  </div>
</div>
@stack('scripts')
</body>
</html>
