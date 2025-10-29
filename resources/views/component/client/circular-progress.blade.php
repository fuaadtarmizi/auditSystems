{{-- Modern circular progress with icon (like green design) --}}
@php
  // Props with defaults
  $value = (int)($value ?? 0);
  $total = max(1, (int)($total ?? 100)); // avoid /0
  $size  = (int)($size ?? 130);          // overall SVG size (larger for better icon display)
  $stroke = (int)($stroke ?? 7);       // stroke width for progress circle
  $strokeTrack = (int)($strokeTrack ?? 4); // stroke width for background track (thinner)

  $radius = ($size - $stroke) / 2;
  $circumference = 2 * M_PI * $radius;
  $ratio = max(0, min(1, $value / $total));
  $dashOffset = $circumference * (1 - $ratio);
  $percentage = round($ratio * 100);
@endphp

<div class="relative inline-flex items-center justify-center" style="width: {{ $size }}px; height: {{ $size }}px;">
  <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 {{ $size }} {{ $size }}" aria-label="Progress {{ $percentage }}%">
    {{-- track (light gray background) - THINNER --}}
    <circle
      cx="{{ $size/2 }}" cy="{{ $size/2 }}" r="{{ $radius }}"
      fill="transparent"
      stroke="currentColor"
      class="text-gray-100"
      stroke-width="{{ $strokeTrack }}"
    />
    {{-- progress (lime green) - THICKER --}}
    <circle
      cx="{{ $size/2 }}" cy="{{ $size/2 }}" r="{{ $radius }}"
      fill="transparent"
      stroke="rgba(113,221,55,0.85)"
      class="text-lime-400"
      stroke-width="{{ $stroke }}"
      stroke-linecap="round"
      stroke-dasharray="{{ $circumference }}"
      stroke-dashoffset="{{ $dashOffset }}"
      transform="rotate(-90 {{ $size/2 }} {{ $size/2 }})"
    />
  </svg>
  
  {{-- Center content with icon --}}
  <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
    {{-- Icon (clipboard with plus signs) --}}
    <div class="mb-2">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" class="text-[#71dd37]">
        {{-- Clipboard body --}}
        <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z"/>
        {{-- Plus signs on the left --}}
        <path d="M6 8h1v1H6zm0 2h1v1H6zm0 2h1v1H6z" fill="currentColor"/>
        {{-- Horizontal lines on the right --}}
        <path d="M9 10h5v1H9zm0 2h5v1H9z" fill="currentColor"/>
      </svg>
    </div>
    
    {{-- Percentage --}}
    <div class="text-2xl font-normal text-gray-800 mb-1">{{ $percentage }}%</div>
    
    {{-- Label --}}
    <div class="text-sm font-medium text-gray-500 mb-1">{{ $label ?? 'Engagement' }}</div>
    
    {{-- Count --}}
    <div class="text-xs text-gray-500">({{ $value }}/{{ $total }})</div>
  </div>
</div>
