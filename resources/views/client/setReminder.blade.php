@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Settings / Global configuration settings')

@php
  $cards = [
    ['title' => 'Audit',     'completed' => 71, 'pending' => 28],
    ['title' => 'Tax',       'completed' => 56, 'pending' => 43],
    ['title' => 'Secretary', 'completed' => 40, 'pending' => 60],
    ['title' => 'Account',   'completed' => 82, 'pending' => 17],
  ];
@endphp

@section('content')
<div class="min-h-screen bg-slate-50">
  <div class="w-full mx-auto">

    <div class="grid grid-cols-12 gap-5">
      {{-- LEFT COLUMN --}}
      <aside class="col-span-12 lg:col-span-3 md:col-span-3">
        @includeIf('component.client.calenderActivities')
      </aside>

      {{-- RIGHT MAIN AREA --}}
      <section class="col-span-12 md:col-span-9">
        {{-- Top row: 4 mini cards --}}
        <div class="grid grid-cols-12 gap-5 mb-5">
          @foreach ($cards as $c)
            <div class="col-span-12 sm:col-span-6 lg:col-span-3">
              <div class="h-full rounded-xl border border-slate-200 bg-white shadow-sm">
                @includeIf('component.client.chatbarReminder', $c)
              </div>
            </div>
          @endforeach
        </div>
        

        {{-- Bottom row: big canvas + right side panel --}}
        <div class="grid grid-cols-12 gap-5">
          <div class="col-span-12 lg:col-span-12 ">
            <div class=" w-full bg-gray-50">
              @includeIf('component.client.tabsReminder')
            </div>
          </div>
        </div>
      </section>
    </div>

  </div>
</div>

{{-- Tiny calendar renderer --}}
<script>
  (function() {
    const headerEl = document.getElementById('calHeader');
    const gridEl   = document.getElementById('calGrid');
    const btnPrev  = document.getElementById('calPrev');
    const btnNext  = document.getElementById('calNext');

    let view = new Date();  // current view month
    view.setDate(1);

    function render() {
      const y = view.getFullYear();
      const m = view.getMonth();
      headerEl.textContent = view.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });

      gridEl.innerHTML = '';

      const firstDay = new Date(y, m, 1).getDay();
      const daysInMonth = new Date(y, m + 1, 0).getDate();
      const today = new Date();

      // leading blanks
      for (let i = 0; i < firstDay; i++) {
        const cell = document.createElement('div');
        cell.className = 'h-8 text-slate-300';
        gridEl.appendChild(cell);
      }

      // days
      for (let d = 1; d <= daysInMonth; d++) {
        const cell = document.createElement('div');
        const isToday = (d === today.getDate() && m === today.getMonth() && y === today.getFullYear());

        cell.textContent = d;
        cell.className = [
          'h-8 flex items-center justify-center rounded',
          'text-slate-700',
          'hover:bg-slate-100 cursor-default',
          isToday ? 'bg-cyan-600 text-white font-medium' : ''
        ].join(' ');
        gridEl.appendChild(cell);
      }
    }

    btnPrev.addEventListener('click', () => { view.setMonth(view.getMonth() - 1); render(); });
    btnNext.addEventListener('click', () => { view.setMonth(view.getMonth() + 1); render(); });

    render();
  })();
</script>
@endsection
