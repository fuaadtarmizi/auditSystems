{{-- resources/views/inbox.blade.php --}}
@php
$items = [
    [
      'type'   => 'warning',
      'title'  => 'Systems are update on November 12, 2025. ',
      'body'   => '',
    
    ],
    
  ];
@endphp



<div class=' p-6 h-full'>
  <div>
    <h class='text-lg font-bold'>Systems Error Detection</h>
    <div class='flex gap-6 items-center  pb-4 pt-3'>
      <div>
        <div class='relative size-6 mt'>
          <span class="absolute top-0 left-0 inline-flex h-full w-full animate-ping rounded-full bg-red-200 opacity-75"></span>
          <i class="relative bottom-1 text-2xl text-red-600 fa-solid fa-triangle-exclamation"></i>
        </div>
      </div>
      <div class=''>
        <h class='text-2xl'>3<span class='text-lg pl-2'>Errors Detected</span></h>
      </div>
    </div>
  </div>
  
  @foreach($items as $item)
  <div class="p-2 pt-5 bg-gray-100 rounded-md border w-2/3">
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
        <div class="font-medium text-gray-600 leading-snug">
          {{ $item['title'] }}
        </div>
        @if(!empty($item['body']))
          <!-- <div class="mt-1 text-sm text-slate-600">
            {{ $item['body'] }}
          </div> -->
        @endif
      </div>
    </div>
  </div>
@endforeach
</div>
