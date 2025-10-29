@php
  $value = $value ?? 0;
  $max = $max ?? 100;
  $label = $label ?? '';
  $showPercentage = $showPercentage ?? true;
  $color = $color ?? 'blue';
  $size = $size ?? 'md';
  $animated = $animated ?? false;
  
  // Calculate percentage
  $percentage = $max > 0 ? min(100, max(0, ($value / $max) * 100)) : 0;
  
  // Color classes
  $colorClasses = [
    'blue' => 'bg-blue-500',
    'green' => 'bg-green-500',
    'red' => 'bg-red-500',
    'yellow' => 'bg-yellow-500',
    'purple' => 'bg-purple-500',
    'indigo' => 'bg-indigo-500',
    'pink' => 'bg-pink-500',
    'gray' => 'bg-gray-500'
  ];
  
  // Size classes
  $sizeClasses = [
    'sm' => 'h-2',
    'md' => 'h-3',
    'lg' => 'h-4',
    'xl' => 'h-6'
  ];
  
  // Check if color is a custom CSS class or predefined color
  $barColor = isset($colorClasses[$color]) ? $colorClasses[$color] : $color;
  $barSize = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

<div class="w-full gap">
  <div class="flex items-center ">
    {{-- Label on the left --}}
    @if($label)
      <div class="text-xs font-medium text-gray-700 w-[80px]">{{ $label }}</div>
    @endif
    
    {{-- Progress bar with fixed width --}}
    <div class="w-1/2 bg-gray-200 rounded-full overflow-hidden {{ $barSize }}">
      <div 
        class="h-full rounded-full transition-all duration-500 ease-out {{ $animated ? 'animate-pulse' : '' }} {{ isset($colorClasses[$color]) ? $barColor : $color }}"
        style="width: {{ $percentage }}%"
      ></div>
    </div>
    
   
      <span class="text-xs text-gray-500 w-12 text-right">{{ number_format($percentage, 1) }}%</span>
   
  </div>
  
  
  
  
  
</div>
