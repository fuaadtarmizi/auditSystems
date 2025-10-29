{{-- Company card --}}
@php
  $company = [
    'name' => 'Zuss Coffee Sdn. Bhd.',
    'reg'  => '2233',
    'addr' => 'No. 23 Jalan Firma 2/1, Kawasan Perindustrian Tebrau 1, Johor Bahru, 81100, Malaysia',
    'date' => '2022-09-30',
    'picName' => 'Mr.Lee',
    'picNo' => '0123456789',
  ];
@endphp

<div class="bg-white rounded-md p-3">
  <div class='flex justify-between'>
    <h3 class="text-xl font-semibold text-blue-700">
      {{ $company['name'] }}
    </h3>
    <a href="{{ route('registerClient') }}" class=" top-4 right-4 text-xs px-3 py-1 text-blue-700 rounded-md">
      <i class="fa-solid fa-user-gear text-xl"></i>
    </a>
  </div>

  <div class="mt-4 grid grid-cols-12 gap-y-2 text-sm">
    <dt class="col-span-3 text-slate-400">Registration No:</dt>
    <dd class="col-span-9 text-slate-700">{{ $company['reg'] }}</dd>

    <dt class="col-span-3 text-slate-400">Address:</dt>
    <dd class="col-span-9 text-slate-700 leading-relaxed">
      {{ $company['addr'] }}
    </dd>
    <dt class="col-span-3 text-slate-400">PIC Name:</dt>
    <dd class="col-span-9 text-slate-700">{{ $company['picName'] }}</dd>
    <dt class="col-span-3 text-slate-400">PIC Contact:</dt>
    <dd class="col-span-9 text-slate-700">{{ $company['picNo'] }}</dd>
  </div>
  <div class='w-full text-right'>
    <span class=" text-end text-xs px-3 py-1 bg-blue-100 text-blue-700 rounded-md">
      {{ $company['date'] }}
    </span>
  </div>
  
</div>
