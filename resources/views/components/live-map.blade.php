<div class="bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col overflow-hidden h-full" x-data="liveMapComponent()">
  <!-- Header -->
  <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100">
    <div class="flex items-center gap-2">
      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      <h2 class="text-sm font-semibold text-slate-800">Live Fleet Tracking</h2>
      <span class="text-xs text-slate-400 font-medium">• Updates every 2s</span>
    </div>
    <div class="flex items-center gap-2">
      <button @click="refresh()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors">
        <svg :class="{ 'animate-spin': isRefreshing }" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
      </button>
      <button class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
        </svg>
      </button>
    </div>
  </div>

  <!-- Map area -->
  <div class="flex-1 relative bg-slate-50 overflow-hidden" style="min-height: 280px;">
    <!-- Grid background -->
    <svg class="absolute inset-0 w-full h-full" aria-hidden="true">
      <defs>
        <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
          <path d="M 40 0 L 0 0 0 40" fill="none" stroke="#e2e8f0" stroke-width="0.5"></path>
        </pattern>
      </defs>
      <rect width="100%" height="100%" fill="url(#grid)"></rect>
    </svg>

    <!-- Map SVG with drivers -->
    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 600 380" preserveAspectRatio="none">
      <!-- Road lines (decorative) -->
      <line x1="288" y1="159.2" x2="259" y2="161.7" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="6,4"></line>
      <line x1="401" y1="115.3" x2="396" y2="74.5" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="6,4"></line>
      <line x1="278" y1="128.7" x2="316" y2="41.2" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="6,4"></line>
      <line x1="160" y1="128.3" x2="58" y2="224.3" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="6,4"></line>
      <line x1="491" y1="144.8" x2="417" y2="89.2" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="6,4"></line>
      <line x1="378" y1="164.9" x2="278" y2="155.7" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="6,4"></line>

      <!-- City dots & Truck markers -->
      @foreach($drivers as $driver)
        @php
          $lng = $driver['lng'] ?? 106.8456;
          $lat = $driver['lat'] ?? -6.2088;
          $x = max(15, min(585, (($lng - 106.6) / 0.5) * 600));
          $y = max(15, min(365, ((-6.0 - $lat) / 0.4) * 380));
          $colors = [
            'Active' => '#22c55e',
            'Idle' => '#f59e0b',
            'Off Duty' => '#94a3b8',
          ];
          $color = $colors[$driver['status']] ?? '#94a3b8';
        @endphp

        <!-- City pulse circle -->
        <circle cx="{{ $x }}" cy="{{ $y }}" r="18" fill="{{ $color }}" fill-opacity="0.08"></circle>

        <!-- Truck marker group -->
        <g transform="translate({{ $x }}, {{ $y }})" style="cursor: pointer;" @click="selectedDriver = selectedDriver === '{{ $driver['id'] }}' ? null : '{{ $driver['id'] }}'">
          <!-- Pulse for active -->
          @if($driver['status'] === 'Active')
            <circle r="14" fill="{{ $color }}" fill-opacity="0.15">
              <animate attributeName="r" values="10;18;10" dur="2s" repeatCount="indefinite"></animate>
              <animate attributeName="fill-opacity" values="0.2;0;0.2" dur="2s" repeatCount="indefinite"></animate>
            </circle>
          @endif

          <!-- Marker body -->
          <circle r="10" fill="{{ $color }}" stroke="white" stroke-width="2" filter="drop-shadow(0 2px 4px rgba(0,0,0,0.2))"></circle>
          <text text-anchor="middle" dominant-baseline="central" font-size="9" fill="white" font-weight="bold">T</text>
        </g>
      @endforeach
    </svg>

    <!-- Selected driver tooltip -->
    <template x-if="selectedDriver">
      @foreach($drivers as $driver)
        <template x-if="selectedDriver === '{{ $driver['id'] }}'">
          <div class="absolute bg-slate-900 text-white text-xs rounded-lg px-3 py-2.5 shadow-xl pointer-events-none z-10 min-w-40">
            <p class="font-semibold text-white mb-1">{{ $driver['name'] }}</p>
            <p class="text-slate-300">{{ $driver['truck'] ?? 'TRK-' . str_pad($loop->index, 4, '0', STR_PAD_LEFT) }}</p>
            <div class="flex items-center gap-2 mt-1.5">
              <span style="color: {{ $colors[$driver['status']] ?? '#94a3b8' }}" class="inline-flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $colors[$driver['status']] ?? '#94a3b8' }}"></span>
                {{ $driver['status'] }}
              </span>
              @if($driver['status'] === 'Active')
                <span class="text-slate-400">{{ $driver['speed'] ?? 0 }} mph</span>
              @endif
            </div>
          </div>
        </template>
      @endforeach
    </template>

    <!-- Legend -->
    <div class="absolute bottom-3 left-3 bg-white/90 backdrop-blur-sm rounded-lg px-3 py-2 border border-slate-200 shadow-sm">
      <p class="text-xs font-semibold text-slate-600 mb-1.5">Fleet Status</p>
      <div class="flex items-center gap-1.5 mb-1">
        <span class="w-2 h-2 rounded-full flex-shrink-0 bg-emerald-500"></span>
        <span class="text-xs text-slate-500">Active</span>
      </div>
      <div class="flex items-center gap-1.5 mb-1">
        <span class="w-2 h-2 rounded-full flex-shrink-0 bg-amber-400"></span>
        <span class="text-xs text-slate-500">Idle</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="w-2 h-2 rounded-full flex-shrink-0 bg-slate-400"></span>
        <span class="text-xs text-slate-500">Off Duty</span>
      </div>
    </div>

    <!-- Truck count badge -->
    <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm rounded-lg px-3 py-2 border border-slate-200 shadow-sm">
      <p class="text-xs text-slate-500">Tracking</p>
      <p class="text-lg font-bold text-slate-800">
        {{ count(array_filter($drivers, fn($d) => $d['status'] === 'Active')) }}<span class="text-xs font-normal text-slate-400"> / {{ count($drivers) }} trucks</span>
      </p>
    </div>
  </div>
</div>

@push('scripts')
<script>
  function liveMapComponent() {
    return {
      selectedDriver: null,
      isRefreshing: false,
      refresh() {
        this.isRefreshing = true;
        setTimeout(() => { this.isRefreshing = false; }, 1000);
      }
    };
  }
</script>
@endpush
