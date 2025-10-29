@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Settings / Global configuration settings')

@section('content')
<div class="min-h-screen bg-slate-50 py-8">
  <div class="w-full mx-auto px-6">
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
      <div class="p-6">
        <h2 class="text-2xl font-semibold text-slate-900">Invoices</h2>
      </div>

      <div id="rows" class="divide-y divide-slate-200">
        <!-- rows injected here -->
      </div>
    </div>
  </div>
</div>

<template id="rowTpl">
  <div class="relative group">
    <div class="grid grid-cols-12 items-start gap-4 p-5 md:p-6">
      <!-- Left: Month + status + desc -->
      <div class="col-span-12 md:col-span-5 min-w-0">
        <div class="flex items-center gap-2">
          <div class="font-semibold text-slate-900 truncate" data-month>September 2025</div>
          <span class="inline-flex items-center rounded-full bg-green-100 text-green-700 text-xs font-medium px-2 py-0.5" data-badge>Paid</span>
        </div>
        <div class="mt-1 text-slate-600 truncate">Infrastructure usage &amp; docuPlus platform</div>
      </div>

      <!-- Middle: Total Due -->
      <div class="col-span-6 md:col-span-3">
        <div class="text-slate-700 font-medium">Total Due</div>
        <div class="text-slate-900" data-amount>$0.00</div>
      </div>

      <!-- Right: Invoiced on -->
      <div class="col-span-5 md:col-span-3 text-slate-600" data-invoiced>
        Invoiced Sep 5, 2025
      </div>
      <!-- Menu -->
      <div class="col-span-1 md:col-span-1 flex justify-end">
        <div class="relative">
          <button class="rounded-md border border-slate-200 px-2 py-1 text-slate-700 hover:bg-slate-50" data-menu-btn aria-label="More">
            ⋯
          </button>
          <div class="absolute right-0 mt-2 hidden min-w-[200px] rounded-xl border border-slate-200 bg-white shadow-lg z-10" data-menu>
            <a href="#" class="block px-4 py-2 text-sm hover:bg-slate-50">View Invoice</a>
            <a href="#" class="block px-4 py-2 text-sm hover:bg-slate-50">Download PDF</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
(() => {
  // Demo data
  const invoices = [
    { month: 'September 2025', amount: 20, invoiced: 'Sep 5, 2025', status: 'Paid', active: true },
    { month: 'August 2025',    amount: 20, invoiced: 'Aug 5, 2025', status: 'Paid' },
    { month: 'July 2025',      amount: 20, invoiced: 'Jul 5, 2025', status: 'Paid' },
    { month: 'June 2025',      amount: 20, invoiced: 'Jun 5, 2025', status: 'Paid' },
    { month: 'May 2025',       amount: 20, invoiced: 'May 5, 2025', status: 'Paid' },
    { month: 'April 2025',     amount: 20, invoiced: 'Apr 5, 2025', status: 'Paid' },
    { month: 'March 2025',     amount: 20, invoiced: 'Mar 5, 2025', status: 'Paid' },
    { month: 'February 2025',  amount: 20, invoiced: 'Feb 5, 2025', status: 'Paid' },
  ];
  const rows = document.getElementById('rows');
  function render() {
    rows.innerHTML = '';
    invoices.forEach((inv, idx) => {
      const node = document.getElementById('rowTpl').content.cloneNode(true);
      node.querySelector('[data-month]').textContent   = inv.month;
      node.querySelector('[data-amount]').textContent  = `$${inv.amount.toFixed(2)}`;
      node.querySelector('[data-invoiced]').textContent = `Invoiced ${inv.invoiced}`;

      // Highlight the first/active row like the screenshot
      const wrap = node.querySelector('.group');
      if (inv.active && idx === 0) {
        wrap.classList.add('bg-slate-50');
      } else {
        wrap.classList.add('hover:bg-slate-50');
      }

      // Menu logic
      const btn  = node.querySelector('[data-menu-btn]');
      const menu = node.querySelector('[data-menu]');
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        menu.classList.toggle('hidden');
      });
      document.addEventListener('click', () => menu.classList.add('hidden'));

      rows.appendChild(node);
    });
  }

  render();
})();
</script>

@endsection
