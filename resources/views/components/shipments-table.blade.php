@php
  // Construct the active shipments list from Blade variables, matching the mockup's structure
  $activeShipmentsList = [];
  foreach ($shipments as $s) {
      // Parse destination to fit the double-line format of the mockup
      $destParts = explode(',', $s['destination']);
      $line1 = trim($destParts[0]);
      $line2 = isset($destParts[1]) ? trim($destParts[1]) : 'Logistic Hub';

      // Map driver initials
      $driverName = $s['driver_name'] ?? 'Marcus';
      $initials = '';
      foreach (explode(' ', $driverName) as $part) {
          $initials .= substr($part, 0, 1);
      }
      $initials = strtoupper(substr($initials, 0, 2));

      $activeShipmentsList[] = [
          'tracking_number' => str_replace('DTK-', 'SHP-', $s['tracking_number']),
          'destination_1' => $line1,
          'destination_2' => $line2,
          'driver_name' => $driverName,
          'driver_initials' => $initials,
          'status' => $s['status'] === 'Active' || $s['status'] === 'In Transit' ? 'In Transit' : ($s['status'] === 'Delivered' ? 'Delivered' : 'Pending'),
          'priority' => $s['priority'] ?? 'Medium',
      ];
  }

  // Ensure we have exactly 8 items for a gorgeous mockup like in the picture if using simulated data
  if (count($activeShipmentsList) < 8 && empty($realTotalShipments)) {
      $mockExtra = [
          [
              'tracking_number' => 'SHP-001284',
              'destination_1' => 'Detroit, MI',
              'destination_2' => 'Chicago, IL',
              'driver_name' => 'Marcus',
              'driver_initials' => 'MR',
              'status' => 'In Transit',
              'priority' => 'High',
          ],
          [
              'tracking_number' => 'SHP-001285',
              'destination_1' => 'Houston, TX',
              'destination_2' => 'Dallas, TX',
              'driver_name' => 'John',
              'driver_initials' => 'JH',
              'status' => 'In Transit',
              'priority' => 'Medium',
          ],
          [
              'tracking_number' => 'SHP-001286',
              'destination_1' => 'Cikarang, Bks',
              'destination_2' => 'Senen, Jkt',
              'driver_name' => 'Budi',
              'driver_initials' => 'BS',
              'status' => 'Pending',
              'priority' => 'High',
          ],
          [
              'tracking_number' => 'SHP-001287',
              'destination_1' => 'Sunter, Jkt',
              'destination_2' => 'Tangerang, Btn',
              'driver_name' => 'Ahmad',
              'driver_initials' => 'AF',
              'status' => 'Delivered',
              'priority' => 'Low',
          ],
          [
              'tracking_number' => 'SHP-001288',
              'destination_1' => 'Phoenix, AZ',
              'destination_2' => 'Tucson, AZ',
              'driver_name' => 'Steven',
              'driver_initials' => 'SV',
              'status' => 'Delivered',
              'priority' => 'Medium',
          ],
          [
              'tracking_number' => 'SHP-001289',
              'destination_1' => 'Depok, Jbr',
              'destination_2' => 'Parung, Bgr',
              'driver_name' => 'Hendra',
              'driver_initials' => 'HS',
              'status' => 'Pending',
              'priority' => 'Medium',
          ],
      ];
      $activeShipmentsList = array_merge($activeShipmentsList, $mockExtra);
      // Slice to keep exactly 8
      $activeShipmentsList = array_slice($activeShipmentsList, 0, 8);
  }
@endphp

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col overflow-hidden h-full font-sans" x-data="shipmentsTableComponent({{ json_encode($activeShipmentsList) }})">
  <!-- Top Section -->
  <div class="px-6 py-5 border-b border-slate-100 flex-shrink-0">
    <div class="flex items-center justify-between">
      <h2 class="text-base font-bold text-slate-800">Active Shipments</h2>
      <a href="#" class="text-xs text-blue-600 hover:text-blue-700 font-bold transition-colors">View all</a>
    </div>

    <!-- Search Input -->
    <div class="relative mt-4">
      <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
      </span>
      <input 
        type="text" 
        x-model="searchQuery" 
        placeholder="Search shipments, drivers..." 
        class="w-full pl-10 pr-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder-slate-450 text-slate-700 font-medium"
      >
    </div>

    <!-- Filters Row -->
    <div class="flex items-center justify-between mt-4 gap-2">
      <div class="flex items-center gap-1.5 overflow-x-auto flex-1 pb-1">
        <!-- Filter Tabs -->
        <template x-for="tab in tabs" :key="tab.id">
          <button 
            @click="currentFilter = tab.id"
            :class="{
              'bg-slate-950 text-white shadow-md': currentFilter === tab.id,
              'bg-slate-50 text-slate-500 hover:bg-slate-100': currentFilter !== tab.id
            }"
            class="px-3.5 py-1.5 rounded-xl text-[11px] font-bold transition-all duration-150 flex flex-col items-center justify-center min-w-14"
          >
            <span x-text="tab.label"></span>
            <span class="text-[9px] mt-0.5" :class="currentFilter === tab.id ? 'text-slate-300' : 'text-slate-400'" x-text="getTabCount(tab.id)"></span>
          </button>
        </template>
      </div>

      <!-- Filters Dropdown Button -->
      <button class="flex items-center gap-1.5 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-650 hover:bg-slate-50 hover:text-slate-800 transition-all flex-shrink-0">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
        </svg>
        Filters
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
        </svg>
      </button>
    </div>
  </div>

  <!-- Shipments Table/List Area -->
  <div class="flex-1 overflow-y-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-slate-50/50 border-b border-slate-100 select-none">
          <th class="px-6 py-3 text-[10px] font-bold text-slate-450 uppercase tracking-wider cursor-pointer hover:text-slate-700 transition-colors">
            Tracking # <span class="text-[9px] text-slate-400 ml-0.5">↕</span>
          </th>
          <th class="px-6 py-3 text-[10px] font-bold text-slate-450 uppercase tracking-wider cursor-pointer hover:text-slate-700 transition-colors">
            Destination <span class="text-[9px] text-slate-400 ml-0.5">↕</span>
          </th>
          <th class="px-6 py-3 text-[10px] font-bold text-slate-450 uppercase tracking-wider cursor-pointer hover:text-slate-700 transition-colors">
            Driver <span class="text-[9px] text-slate-400 ml-0.5">↕</span>
          </th>
          <th class="px-6 py-3 text-[10px] font-bold text-slate-450 uppercase tracking-wider cursor-pointer hover:text-slate-700 transition-colors">
            Status <span class="text-[9px] text-slate-400 ml-0.5">↕</span>
          </th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <!-- Render via Alpine.js for full interactive filtering/search! -->
        <template x-for="shipment in filteredShipments" :key="shipment.tracking_number">
          <tr class="hover:bg-slate-50/40 transition-colors">
            <!-- Tracking ID -->
            <td class="px-6 py-3.5">
              <span class="text-xs font-bold text-slate-800 tracking-tight block" x-text="shipment.tracking_number"></span>
            </td>
            
            <!-- Destination (Double line style) -->
            <td class="px-6 py-3.5">
              <p class="text-xs font-bold text-slate-800 leading-snug" x-text="shipment.destination_1"></p>
              <p class="text-[10px] text-slate-400 font-medium mt-0.5" x-text="shipment.destination_2"></p>
            </td>

            <!-- Driver initials + name -->
            <td class="px-6 py-3.5">
              <div class="flex items-center gap-2">
                <div class="w-6.5 h-6.5 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600 flex-shrink-0" x-text="shipment.driver_initials"></div>
                <span class="text-xs font-semibold text-slate-700 truncate max-w-24" x-text="shipment.driver_name"></span>
              </div>
            </td>

            <!-- Status Dot + Label -->
            <td class="px-6 py-3.5">
              <span class="inline-flex items-center gap-1.5 text-xs font-bold" 
                    :class="{
                      'text-blue-600': shipment.status === 'In Transit',
                      'text-emerald-600': shipment.status === 'Delivered',
                      'text-amber-500': shipment.status === 'Pending'
                    }">
                <span class="w-1.5 h-1.5 rounded-full" 
                      :class="{
                        'bg-blue-500 animate-pulse': shipment.status === 'In Transit',
                        'bg-emerald-500': shipment.status === 'Delivered',
                        'bg-amber-400': shipment.status === 'Pending'
                      }"></span>
                <span x-text="shipment.status"></span>
              </span>
            </td>
          </tr>
        </template>
        
        <!-- Empty State -->
        <tr x-show="filteredShipments.length === 0">
          <td colspan="4" class="px-6 py-12 text-center">
            <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <p class="text-xs text-slate-400 font-semibold">No active shipments match your search.</p>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

@push('scripts')
<script>
  function shipmentsTableComponent(initialShipments) {
    return {
      searchQuery: '',
      currentFilter: 'All',
      allShipments: initialShipments,
      tabs: [
        { id: 'All', label: 'All' },
        { id: 'Pending', label: 'Pending' },
        { id: 'In Transit', label: 'In Transit' },
        { id: 'Delivered', label: 'Delivered' }
      ],
      get filteredShipments() {
        return this.allShipments.filter(s => {
          // Filter by Tab
          const matchesTab = this.currentFilter === 'All' || s.status === this.currentFilter;
          
          // Filter by Search Query
          const query = this.searchQuery.toLowerCase().trim();
          const matchesSearch = !query || 
                                s.tracking_number.toLowerCase().includes(query) ||
                                s.driver_name.toLowerCase().includes(query) ||
                                s.destination_1.toLowerCase().includes(query) ||
                                s.destination_2.toLowerCase().includes(query);
                                
          return matchesTab && matchesSearch;
        });
      },
      getTabCount(tabId) {
        if (tabId === 'All') return this.allShipments.length;
        return this.allShipments.filter(s => s.status === tabId).length;
      }
    };
  }
</script>
@endpush
