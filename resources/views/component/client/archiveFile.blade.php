@php
  $title = 'Archiving Files';
  $total = 257;                       // <-- your real count
 
@endphp


<div class="relative rounded-md border h-full  bg-white p-5 shadow-sm">
  <h3 class="text-xl font-semibold text-slate-600">{{ $title }}</h3>

  <div class="mt-6 flex items-center gap-5">
    <span class="grid place-items-center w-14 h-14 rounded-full bg-blue-100 text-blue-600">
      <i class="fa-solid fa-box text-2xl"></i>
    </span>

    <div>
      <div class="text-sm text-slate-400">Total Archived Companies:</div>
      <div class="text-3xl font-extrabold text-slate-700">
        {{ number_format($total) }}
      </div>
    </div>
  </div>

  <!-- Enter button (bottom-right) -->
  <a href="#"
     class="absolute bottom-4 right-4 inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-white shadow hover:bg-blue-700">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
      <path d="M10 17v-2h5.59L13 12.41 14.41 11 20 16.59 14.41 22 13 20.59 15.59 18H10zM4 4h10v2H6v12h8v2H4z"/>
    </svg>
    Enter
  </a>
</div>
