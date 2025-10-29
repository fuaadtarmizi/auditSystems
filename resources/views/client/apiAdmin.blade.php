@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/adminLayout')
@section('title', 'admin')

@section('content')
@php
 

  $projects = [
    ['name'=>'Company A',      'domain'=>'www.companyA.com',           'repo'=>'fuaadtarmizi/yeg',         'branch'=>'September 31, 2025',    'date'=>'Jul 31'],
    ['name'=>'Travel Agency',  'domain'=>'agency.com',          'repo'=>'fuaadtarmizi/yegtravel',   'branch'=>'March 21, 2025', 'date'=>'Jul 27'],
    ['name'=>'Sapura',         'domain'=>'fuaadtarmizi.com','repo'=>'fuaadtarmizi/fuaadtarmizi','branch'=>'July 1, 2025',   'date'=>'Jul 21'],
    ['name'=>'Zuss Coffee',    'domain'=>'www.misa-global.com',     'repo'=>'fuaadtarmizi/misaglobal',  'branch'=>'February 3, 2025', 'date'=>'Jul 8'],
    ['name'=>'mySewa',         'domain'=>'my-calculator.com','repo'=>'fuaadtarmizi/my-calculator','branch'=>'January 14, 2025','date'=>'Jul 6'],
    ['name'=>'KFC',           'domain'=>'yayasan.com',  'repo'=>'fuaadtarmizi/yayasan',     'branch'=>'October 3, 2025',   'date'=>'Jul 3'],
  ];
@endphp

<div class=" h-full">

  {{-- Top bar --}}
  <div class="flex items-center gap-3 p-6">
    <div class="relative flex-1">
      <input type="text" placeholder="Search Projects..."
      class="w-full pl-10 pr-3 py-2 rounded-md border border-slate-300 focus:ring-2 focus:ring-slate-200 outline-none">
      {{-- search icon --}}
      <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="11" cy="11" r="7"></circle><path d="M21 21l-4.3-4.3"></path>
      </svg>
    </div>

    <button class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-black text-white hover:opacity-90">
      Add New…
      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5H7z"/></svg>
    </button>
  </div>

  {{-- Body --}}
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mt-6">
    {{-- Projects --}}
    <div class="lg:col-span-12 ">
      <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3 ">
        @foreach($projects as $p)
          <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-md inline w-full ">
            <div class="flex items-start justify-between">
              <div class='space-y-1'>
                <div class="text-slate-800 text-lg font-semibold">{{ $p['name'] }}</div>
                <div class="text-slate-500 text-md">{{ $p['domain'] }}</div>
              </div>
              <div class="flex items-center gap-2 text-slate-500">
                {{-- delete icon --}}
                <button type="button" data-delete-row class="text-slate-600 hover:text-red-600" title="Delete">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </button>
              </div>
            </div>
            <div class='pt-2'>
              <h>Register:</h>
              <span class="ml-1">{{ $p['branch'] }}</span>
            </div>
            <div class='flex space-x-2'>
              <h>Due date: </h>
              <span >{{ $p['date'] }}</span>
            </div>
            <div class='h-[50px]'></div>
            <div class="bottom-0">
              <button class="inline-flex bg-cyan-600 items-center gap-1 text-xs px-4 p-2 rounded-md text-white">Detail</button>
            </div>
          </div>
        @endforeach
      </div>
    </div>

  </div>
</div>
@endsection
