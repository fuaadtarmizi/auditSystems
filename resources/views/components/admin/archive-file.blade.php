@php
  $archiveData = [
    'total_archived' => '1,257',
    'title' => 'Archiving Files'
  ];
@endphp

<div class="bg-white grid rounded-lg shadow-sm flex items-center p-4">
  <!-- Left Side - Icon -->
  <h3 class="text-[16px] font-bold text-gray-500 mb-2">{{ $archiveData['title'] }}</h3>
  
  <!-- Center - Content -->
  <div class="flex justify-center py-6">
    <span class="badge bg-label-primary rounded-circle me-3 p-4">
      <i class="fa-regular bx bx-archive-in" style="font-size:30px"></i>
    </span>
    <div class="grid items-center gap-">
      <span class="text-[11px] text-gray-500">Total Archived Companies:</span>
      <span class=" text-[22px] font-bold text-gray-500">{{ $archiveData['total_archived'] }}</span>
    </div>
  </div>
  
  <!-- Right Side - Enter Button -->
  <div class="flex w-full justify-end">
    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full flex items-center space-x-2 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
      </svg>
      <span class="text-sm font-medium">Enter</span>
    </button>
  </div>
</div>