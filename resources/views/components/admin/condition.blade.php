@php
  $progressData = [
    [
      'label' => 'storage capacity',
      'percentage' => 85,
      'color' => 'red'
    ],
    [
      'label' => 'Out Standing Issues',
      'percentage' => 23,
      'color' => 'green'
    ],
    [
      'label' => 'Traffic systems',
      'percentage' => 45,
      'color' => 'yellow'
    ],
    [
      'label' => 'Total Users',
      'percentage' => 55,
      'color' => 'yellow'
    ],
  ];
@endphp

<div class="space-y-4">
  @foreach($progressData as $item)
    <div class="flex items-center justify-between">
      <!-- Label -->
      <span class="text-sm font-medium text-gray-700 w-20">{{ $item['label'] }}</span>

      <!-- Progress Bar -->
      <div class="flex-1 mx-4">
        <div class="w-full bg-gray-200 rounded-full h-[9px]">
          <div 
            class="h-[9px] shadow rounded-full {{ $item['color'] === 'green' ? 'bg-[71dd37]' : ($item['color'] === 'red' ? 'bg-[ff3e1d]' : 'bg-[ffab00]') }} transition-all duration-300"
            style="width: {{ $item['percentage'] }}%"
          ></div>
        </div>
      </div>
      
      <!-- Percentage -->
      <span class="text-sm font-medium text-gray-700 w-12 text-right">{{ $item['percentage'] }}%</span>
    </div>
  @endforeach
</div>
