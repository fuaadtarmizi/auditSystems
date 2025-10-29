{{-- resources/views/partials/engagement-card.blade.php --}}



<div class=" rounded-xl border border-slate-200 bg-white shadow-sm p-4 w-full">
  <div class="pointer-events-none absolute inset-x-0 -bottom-px h-2 rounded-b-xl bg-blue-100"></div>

  {{-- Header --}}
  <div class="flex items-center justify-between">
    <h3 class="text-slate-800 font-semibold">{{ $title }}</h3>
    <div class="flex items-center gap-2 text-slate-400">
      
      <button class="text-slate-700" title="Open in new">
        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor"><path d="M14 3h7v7h-2V6.41l-9.29 9.3l-1.42-1.42l9.3-9.29H14V3M5 5h6v2H7v10h10v-4h2v6H5V5Z"/></svg>
      </button>
    </div>
  </div>
  {{-- Bars --}}
  <div class="mt-1 space-y-3">
    <div class="flex items-center justify-between text-sm">
      <span class="text-slate-600">Completed</span>
      <span class="text-slate-500">{{ number_format($completed) }}</span>
    </div>
    <div class="h-2 rounded-full bg-slate-200 overflow-hidden">
      <div class="h-full bg-lime-500" style="width: {{ $completed }}%"></div>
    </div>

    <div class="flex items-center justify-between text-sm pt-2">
      <span class="text-slate-600">Pending</span>
      <span class="text-slate-500">{{ number_format($pending) }}</span>
    </div>
    <div class="h-2 rounded-full bg-slate-200 overflow-hidden">
      <div class="h-full bg-red-500" style="width: {{ $pending }}%"></div>
    </div>
  </div>
</div>

<script>
  // Animate/compute the donut arc based on data-pct
  (function () {
    document.querySelectorAll('circle[data-pct]').forEach(c => {
      const pct = parseFloat(c.dataset.pct || '0');
      const C   = parseFloat(c.dataset.circumference || '1');
      const offset = C * (1 - Math.max(0, Math.min(100, pct)) / 100);
      // animate a bit
      c.animate([{ strokeDashoffset: C }, { strokeDashoffset: offset }], {
        duration: 700, easing: 'ease-out', fill: 'forwards'
      });
      c.style.strokeDashoffset = offset;
    });
  })();
</script>
