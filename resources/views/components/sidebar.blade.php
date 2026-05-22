<aside class="w-64 min-h-screen bg-slate-900 flex flex-col border-r border-slate-800 fixed left-0 top-0 bottom-0 z-20">
  <!-- Logo -->
  <div class="px-6 py-5 border-b border-slate-800">
    <div class="flex items-center gap-3">
      <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center flex-shrink-0">
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
        </svg>
      </div>
      <div>
        <span class="text-white font-bold text-base tracking-tight">LogiDispatch</span>
        <span class="block text-slate-500 text-xs">Enterprise</span>
      </div>
    </div>
  </div>

  <!-- Nav -->
  <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto" x-data="{ activeNav: '{{ $activeNav ?? 'dashboard' }}' }">
    <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Main</p>

    @php
      $navItems = [
        ['id' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard'],
        ['id' => 'tracking', 'label' => 'Live Tracking', 'icon' => 'map'],
        ['id' => 'shipments', 'label' => 'Shipments', 'icon' => 'package'],
        ['id' => 'fleet', 'label' => 'Fleet', 'icon' => 'truck'],
        ['id' => 'routes', 'label' => 'Routes', 'icon' => 'route'],
        ['id' => 'drivers', 'label' => 'Drivers', 'icon' => 'users'],
        ['id' => 'analytics', 'label' => 'Analytics', 'icon' => 'chart'],
      ];
    @endphp

    @foreach($navItems as $item)
      <button
        @click="activeNav = '{{ $item['id'] }}'"
        :class="{
          'bg-blue-600 text-white shadow-sm': activeNav === '{{ $item['id'] }}',
          'text-slate-400 hover:bg-slate-800 hover:text-slate-100': activeNav !== '{{ $item['id'] }}'
        }"
        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150"
      >
        @include('icons.' . $item['icon'], ['size' => 17])
        {{ $item['label'] }}
        @if($item['id'] === 'shipments')
          <span class="ml-auto bg-blue-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">47</span>
        @endif
      </button>
    @endforeach
  </nav>

  <!-- Bottom -->
  <div class="px-3 py-4 border-t border-slate-800 space-y-0.5">
    <button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-slate-100 transition-all relative">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
      </svg>
      Notifications
      <span class="ml-auto w-2 h-2 rounded-full bg-red-500"></span>
    </button>
    <button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-slate-100 transition-all">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
      </svg>
      Settings
    </button>
    <div class="border-t border-slate-800 mt-2 pt-2">
      <div class="flex items-center gap-3 px-3 py-2">
        <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">JD</div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-slate-200 truncate">Jordan Davis</p>
          <p class="text-xs text-slate-500 truncate">Dispatcher</p>
        </div>
        <button class="text-slate-500 hover:text-slate-300 transition-colors">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</aside>
