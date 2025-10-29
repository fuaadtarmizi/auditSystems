{{-- resources/views/component/client/stat-card.blade.php --}}

@php
  /**
   * Pass $cards from the parent. Each card can use:
   *  - title
   *  - engagement: ['value' => N, 'total' => M]  // donut percentage = value/total
   *  - completed or completed_pct                // 0..100
   *  - pending   or pending_pct                  // 0..100
   *
   * Example in dashboard.blade:
   *   $cards = [
   *     ['title'=>'Tax','engagement'=>['value'=>15,'total'=>45],'completed'=>33,'pending'=>33.3],
   *     ...
   *   ];
   */

  $cards = $cards ?? [
    ['title'=>'Tax',       'engagement'=>['value'=>15,'total'=>45],'completed'=>33.3,'pending'=>33.3],
    ['title'=>'Audit',     'engagement'=>['value'=>20,'total'=>56],'completed'=>45,  'pending'=>20  ],
    ['title'=>'Account',   'engagement'=>['value'=>32,'total'=>54],'completed'=>55,  'pending'=>25  ],
    ['title'=>'Secretary', 'engagement'=>['value'=>26,'total'=>42],'completed'=>62,  'pending'=>18  ],
  ];

  $cardShell = 'bg-white border-1 rounded-lg hover:shadow-[0_-8px_16px_-2px_rgba(0,0,0,0.04)]
                border-b-4 border-b-[#081f5c] p-4 transition-all hover:border-b-blue-600 duration-200';
@endphp

{{-- "contents" makes each looped card become a direct child of the parent grid --}}
<div class="contents">
@foreach ($cards as $c)
  @php
    // ------- Completed/Pending %
    $completedPct = $c['completed_pct'] ?? $c['completed'] ?? null;
    $pendingPct   = $c['pending_pct']   ?? $c['pending']   ?? null;

    if ($completedPct === null && $pendingPct !== null) $completedPct = 100 - (float)$pendingPct;
    if ($pendingPct   === null && $completedPct !== null) $pendingPct   = 100 - (float)$completedPct;

    // If both missing, fallback to engagement ratio
    if ($completedPct === null && $pendingPct === null) {
      $ev = (float)($c['engagement']['value'] ?? 0);
      $et = (float)($c['engagement']['total'] ?? 100);
      $completedPct = $et > 0 ? round(100 * $ev / $et, 1) : 0;
      $pendingPct   = 100 - $completedPct;
    }

    $completedPct = max(0, min(100, (float)$completedPct));
    $pendingPct   = max(0, min(100, (float)$pendingPct));

    // ------- Donut %
    $ev = (float)($c['engagement']['value'] ?? 0);
    $et = (float)($c['engagement']['total'] ?? 0);
    if ($et > 0) {
      $donutPct = max(0, min(100, round(100 * $ev / $et, 1)));
    } else {
      // If no engagement given, mirror completed
      $donutPct = $completedPct;
      $et = 100; $ev = round($donutPct);
    }

    $size = 130;
    $r    = 60;
    $circ = 2 * M_PI * $r;
    $dash = ($donutPct / 100) * $circ;
    $offset = $circ - $dash;
  @endphp

  <div class="shadow-md rounded-lg">
    <div class="{{ $cardShell }}">
      {{-- Header --}}
      <div class="flex items-start justify-between mb-3">
        <h3 class="text-lg font-semibold text-slate-600">{{ $c['title'] ?? 'Title' }}</h3>
      </div>

      {{-- Body --}}
      <div class="w-full grid">
        {{-- Donut --}}
        <div class="flex justify-center">
          <div class="relative" style="width: {{ $size }}px; height: {{ $size }}px;">
            <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 {{ $size }} {{ $size }}">
              <g transform="translate({{ $size/2 }}, {{ $size/2 }}) rotate(-90)">
                <!-- track -->
                <circle r="{{ $r }}" fill="transparent" stroke="#e5e7eb" stroke-width="6"/>
                <!-- value -->
                <circle r="{{ $r }}" fill="transparent" stroke="#71dd37" stroke-width="9" stroke-linecap="round" stroke-dasharray="{{ $dash }} {{ $circ - $dash }}" stroke-dashoffset="{{ $offset }}"/>
              </g>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
              <div class="text-xl font-semibold text-slate-700">{{ number_format($donutPct, 0) }}%</div>
              <div class="text-[11px] text-slate-500">Engagement</div>
              <div class="text-[10px] text-slate-400">{{ $ev }}/{{ $et }}</div>
            </div>
          </div>
        </div>

        {{-- Progress bars --}}
        <div class="w-full space-y-2">
          {{-- Completed --}}
          <div class="mt-4">
            <div class="flex items-center gap-2">
              <div class="text-xs font-medium text-gray-700 w-[60px]">Completed</div>
              <div class="flex-1 bg-gray-200 rounded-full overflow-hidden h-2">
                <div class="h-full rounded-full bg-[#71dd37] transition-all duration-500"
                     style="width: {{ max(0,min(100,$completedPct)) }}%"></div>
              </div>
              <span class="text-xs text-gray-600 w-6 text-right">{{ number_format($completedPct) }}</span>
            </div>
          </div>
          {{-- Pending --}}
          <div>
            <div class="flex items-center gap-2">
              <div class="text-xs font-medium text-gray-700 w-[60px]">Pending</div>
              <div class="flex-1 bg-gray-200 rounded-full overflow-hidden h-2">
                <div class="h-full rounded-full bg-[#ff3e1d] transition-all duration-500"
                     style="width: {{ max(0,min(100,$pendingPct)) }}%"></div>
              </div>
              <span class="text-xs text-gray-600 w-6 text-right">{{ number_format($pendingPct) }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endforeach
</div>
