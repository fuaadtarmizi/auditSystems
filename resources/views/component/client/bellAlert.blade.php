{{-- resources/views/inbox.blade.php --}}
@php
  $items = [
    [
      'type'   => 'warning',
      'title'  => 'Systems are update on November 12, 2025. ',
      'body'   => '',
      'date'   => 'Sep 7',
    ],
    
  ];
@endphp

<div class="max-w-lg p-4">
  {{-- Tabs --}}
  <div class="flex items-center gap-6 text-sm text-slate-600">
    <div class="relative pb-2 border-b border-slate-200 w-full">
      <span class="font-medium ">Inbox</span>
    </div>
    
  </div>

  {{-- List --}}
  <ul class="  divide-slate-200 bg-white">
    @foreach($items as $item)
      <li class="p-2 pt-5">
        <div class="flex gap-3">
          {{-- Left icon --}}
          @if($item['type']==='warning')
            <div class="grid place-items-center w-9 h-9 rounded-full bg-amber-50">
              <svg class="w-5 h-5 text-amber-500" viewBox="0 0 24 24" fill="currentColor">
                <path d="M13 13H11V7h2m0 10H11v-2h2m-1-14L1 21h22L12 1z"/>
              </svg>
            </div>
          @else
            <span class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-green-500 inline-block"></span>
          @endif

          {{-- Content --}}
          <div class="flex-1">
            <div class="font-medium text-slate-800 leading-snug">
              {{ $item['title'] }}
            </div>
            @if(!empty($item['body']))
              <div class="mt-1 text-sm text-slate-600">
                {{ $item['body'] }}
              </div>
            @endif
            <div class="mt-2 text-xs text-slate-500">{{ $item['date'] }}</div>
          </div>
        </div>
      </li>
    @endforeach
  </ul>
</div>
