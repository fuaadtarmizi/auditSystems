@php
  $title = 'Inbox Messaging';
  $total = 45;                       // <-- your real count
 
@endphp


<div class="relative rounded-md border h-full  bg-white p-5 shadow-sm">
  <h3 class="text-xl font-semibold text-slate-600">{{ $title }}</h3>

  <div class="mt-6 flex items-center gap-5">
    <span class="grid place-items-center w-14 h-14 rounded-full bg-blue-100 text-blue-600">
      <i class="fa-solid fa-box text-2xl"></i>
    </span>

    <div>
      <div class="text-sm text-slate-400">Total Messaging Companies:</div>
      <div class="text-3xl font-extrabold text-slate-700">
        {{ number_format($total) }}
      </div>
    </div>
  </div>


</div>
