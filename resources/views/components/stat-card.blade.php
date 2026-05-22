<div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col gap-3 shadow-sm hover:shadow-md transition-shadow duration-200">
  <div class="flex items-start justify-between">
    <div>
      <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $title }}</p>
      <p class="text-3xl font-bold mt-1 {{ $accentColor }}">{{ $value }}</p>
    </div>
    <div class="w-11 h-11 rounded-xl flex items-center justify-center {{ $iconBg }}">
      @include('icons.' . $icon, ['size' => 20, 'color' => $accentColor])
    </div>
  </div>
  <div class="flex items-center gap-2">
    @if(isset($trend))
      <span class="flex items-center gap-0.5 text-xs font-semibold {{ $trend[1] ? 'text-emerald-600' : 'text-red-500' }}">
        @if($trend[1])
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8L5.25 19.25"></path>
          </svg>
        @else
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8L5.25 4.75"></path>
          </svg>
        @endif
        {{ $trend[0] }}
      </span>
    @endif
    <span class="text-xs text-slate-400">{{ $subtitle }}</span>
  </div>
</div>
