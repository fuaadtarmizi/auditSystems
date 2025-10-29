@php
  // Default data structure for task panel
  $tasks = $tasks ?? [
    '2021' => [
      'Tax' => ['completed' => 45, 'pending' => 3],
      'Audit' => ['completed' => 38, 'pending' => 7],
      'Account' => ['completed' => 52, 'pending' => 2],
      'Secretary' => ['completed' => 28, 'pending' => 5],
    ],
    '2022' => [
      'Tax' => ['completed' => 67, 'pending' => 4],
      'Audit' => ['completed' => 55, 'pending' => 6],
      'Account' => ['completed' => 71, 'pending' => 3],
      'Secretary' => ['completed' => 42, 'pending' => 8],
    ],
    '2023' => [
      'Tax' => ['completed' => 89, 'pending' => 2],
      'Audit' => ['completed' => 76, 'pending' => 5],
      'Account' => ['completed' => 94, 'pending' => 1],
      'Secretary' => ['completed' => 58, 'pending' => 4],
    ],
  ];
  
  $teamMembers = $teamMembers ?? [
    ['name' => 'John', 'avatar' => 'J'],
    ['name' => 'Sarah', 'avatar' => 'S'],
    ['name' => 'Mike', 'avatar' => 'M'],
    ['name' => 'Lisa', 'avatar' => 'L'],
  ];
@endphp

<div class="space-y-4 h-96">
  

  {{-- Task Engagement Section --}}
  <div class="rounded-xl bg-white shadow-sm ring-1 ring-black/5 p-4">
    <h3 class="text-sm font-semibold text-slate-800 mb-3">Task Engagement</h3>
    
    <div class="space-y-2">
      @foreach($tasks as $year => $categories)
        <div class="border border-slate-200 rounded-lg">
          {{-- Year Header --}}
          <button type="button" class="w-full px-3 py-2 text-left flex items-center justify-between hover:bg-slate-50" 
                  data-toggle="year-{{ $year }}">
            <span class="font-medium text-slate-800">{{ $year }}</span>
            <svg width="16" height="16" viewBox="0 0 24 24" class="text-slate-400 transition-transform" 
                 data-icon="year-{{ $year }}">
              <path fill="currentColor" d="M7 14l5-5l5 5z"/>
            </svg>
          </button>
          
          {{-- Categories --}}
          <div class="px-3 pb-2 space-y-1 hidden" data-content="year-{{ $year }}">
            @foreach($categories as $category => $stats)
              <div class="flex items-center justify-between py-1 px-2 hover:bg-slate-50 rounded">
                <span class="text-sm text-slate-600">{{ $category }}</span>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                  <span class="text-[rgba(113,221,55,0.85)]">{{ $stats['completed'] }}</span>
                  <span>/</span>
                  <span class="text-red-500">{{ $stats['pending'] }}</span>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Toggle year sections
  document.querySelectorAll('[data-toggle^="year-"]').forEach(button => {
    button.addEventListener('click', function() {
      const year = this.getAttribute('data-toggle');
      const content = document.querySelector(`[data-content="${year}"]`);
      const icon = document.querySelector(`[data-icon="${year}"]`);
      
      if (content && icon) {
        content.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
      }
    });
  });
  
  // Open first year by default
  const firstYear = document.querySelector('[data-content^="year-"]');
  if (firstYear) {
    firstYear.classList.remove('hidden');
    const firstIcon = document.querySelector('[data-icon^="year-"]');
    if (firstIcon) {
      firstIcon.classList.add('rotate-180');
    }
  }
});
</script>
