@php
  $dbStatus = [
    'overall_status' => 'CONNECTED (MASTER, TENANT)',
    'master_connection' => 'connected to: test00060_MasterDataTemplate_gdoybzju',
    'tenant_connection' => 'connected to: test00060_cust_comp_2krPjhADn0',
    'active_connections' => 'Active Connections: master, tenant'
  ];
@endphp

<div class=" rounded-lg ">
  <span class="text-[12px] font-semibold text-black ">Database Connection Status</span>
  
  <!-- Overall Status -->
  <div class="mb-6">
    <span class="text-[11px] font-bold text-black">Overall Status:</span>
    <span class=" inline-block bg-green-500 bg-[#71dd37] text-white text-[9px] font-normal  p-[2px] rounded-md uppercase">
      {{ $dbStatus['overall_status'] }}
    </span>
  </div>
  
  <!-- Connection Details -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Master Connection -->
    <div class='grid '>
      <span class="text-[11px] font-bold text-black mb-2">Master Connection:</span>
      <span class="text-[11px] text-[#71dd37] font-medium mb-2">{{ $dbStatus['master_connection'] }}</span>
    </div>
    <!-- Tenant Connection -->
    <div>
      <h4 class="text-[11px] font-bold text-gray-800 mb-2">Tenant Connection:</h4>
      <p class="text-[11px] text-[#71dd37] font-semibold mb-2">{{ $dbStatus['tenant_connection'] }}</p>
    </div>
  </div>
  
  <!-- Active Connections -->
  <div class="">
    <p class="text-[11px] font-semibold text-gray-700">{{ $dbStatus['active_connections'] }}</p>
  </div>
</div>