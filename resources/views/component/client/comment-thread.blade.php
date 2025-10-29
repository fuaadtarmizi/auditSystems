@php
  // Props (override when including)
  $comments = $comments ?? [
    ['id'=>1,'from'=>'Head Manager','time'=>'23/08/2025 14:32','body'=>'Tax file need to convert into PDF','side'=>'left'],
    ['id'=>2,'from'=>'Staff','time'=>'23/08/2025 14:32','body'=>'Already convert and need to sign with E-sign','side'=>'right'],
    ['id'=>3,'from'=>'Head Manager','time'=>'23/08/2025 14:32','body'=>'Okey Noted','side'=>'left'],
  ];
  $youName = $youName ?? 'You';

  // Safe unique IDs (no Str facade)
  $rootId = $rootId ?? ('commentthread-'.uniqid());
  $listId = $listId ?? ($rootId.'-list');
  $inputId = $inputId ?? ($rootId.'-input');
  $sendId  = $sendId  ?? ($rootId.'-send');
@endphp


<div id="comment" class=" h-full w-full bg-slate-50 border-r border-gray-200 {{ isset($configData['menuCollapsed']) && $configData['menuCollapsed'] ? 'collapsed' : '' }}">
<div id="{{ $rootId }}"
     class="flex flex-col "
     data-comments='@json($comments)'
     data-you="{{ e($youName) }}"
     data-list="{{ $listId }}"
     data-input="{{ $inputId }}"
     data-send="{{ $sendId }}">

  {{-- Title --}}
  <div class="px-4 py-3 text-sm font-semibold text-slate-700 border-b border-slate-200 flex justify-between items-center">
    <span id="{{ $rootId }}-title">{{ $title ?? 'Comments' }}</span>
    <button onclick="closeThread()" class="text-gray-400 hover:text-gray-600 transition-colors">
      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
      </svg>
    </button>
  </div>

  {{-- messages list --}}
  <div id="{{ $listId }}" class="px-4 pb-4 space-y-3 bg-yellow ">
    @foreach ($comments as $c)
      <div class="flex {{ ($c['side'] ?? 'left') === 'right' ? 'justify-end' : 'justify-start' }}">
        <div
          class="max-w-[80%] rounded-lg px-3 py-2 text-[13px] shadow {{ ($c['side'] ?? 'left') === 'right' ? 'bg-green-100' : 'bg-slate-100' }}"
          style="{{ ($c['side'] ?? 'left') === 'right'
                  ? 'clip-path:polygon(8px 0,100% 0,100% 100%,0 100%,0 14px)'
                  : 'clip-path:polygon(0 0,calc(100% - 8px) 0,100% 14px,100% 100%,0 100%)' }}">
          <div class="mb-1 flex items-center gap-2 text-[10px] text-slate-500">
            {{-- TinyBadge --}}
            <span class="inline-flex items-center gap-2 text-[10px] leading-none">
              <span class="h-0 w-0 border-l-4 border-y-4 border-y-transparent border-l-amber-400"></span>
              <span class="inline-flex items-center gap-1 rounded px-2 py-1 bg-amber-100 text-amber-800 font-medium">
                <span class="inline-flex h-4 w-4 items-center justify-center rounded bg-amber-400 text-white text-[9px] font-bold">J</span>
                From : <span class="font-semibold">{{ e($c['from']) }}</span>
              </span>
            </span>
            <span>{{ e($c['time']) }}</span>
          </div>
          <div class="text-slate-800 whitespace-pre-wrap">{{ e($c['body']) }}</div>
        </div>
      </div>
    @endforeach
  </div>
  {{-- input bar --}}
  <div class="bottom-0 ">
    <div class="flex items-center gap-2">
      <textarea id="{{ $inputId }}" rows="1" placeholder="Type a message"
        class="flex-1 rounded-full border border-slate-200 bg-slate-100 px-4 py-2 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-300"></textarea>
      <button id="{{ $sendId }}" type="button"
        class="rounded-full bg-lime-500 px-5 py-2 text-sm font-semibold text-white hover:bg-lime-600 active:bg-lime-700">
        Send
      </button>
    </div>
  </div>
</div>
</div>

{{-- controller (vanilla JS) --}}
<script>
(() => {
  const root = document.getElementById(@json($rootId));
  if (!root) return;

  const listId = root.dataset.list;
  const inputId = root.dataset.input;
  const sendId = root.dataset.send;

  const list  = document.getElementById(listId);
  const input = document.getElementById(inputId);
  const send  = document.getElementById(sendId);

  let comments = [];
  try { comments = JSON.parse(root.dataset.comments || '[]'); } catch {}
  const youName = root.dataset.you || 'You';

  function escapeHtml(s){
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;')
                    .replace(/>/g,'&gt;').replace(/"/g,'&quot;')
                    .replace(/'/g,'&#039;');
  }

  function formatTime(){
    const d = new Date();
    const pad = n => String(n).padStart(2,'0');
    return `${pad(d.getDate())}/${pad(d.getMonth()+1)}/${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
  }

  function render(){
    if (!list) return;
    list.innerHTML = comments.map(c => {
      const right = c.side === 'right';
      const bubble = right
        ? 'clip-path:polygon(8px 0,100% 0,100% 100%,0 100%,0 14px)'
        : 'clip-path:polygon(0 0,calc(100% - 8px) 0,100% 14px,100% 100%,0 100%)';
      const bg = right ? 'bg-green-100' : 'bg-slate-100';
      return`
        <div class="flex ${right ? 'justify-end' : 'justify-start'}">
          <div class="max-w-[80%] rounded-lg px-3 py-2 text-[13px] shadow ${bg}" style="${bubble}">
            <div class="mb-1 flex items-center gap-2 text-[10px] text-slate-500">
              <span class="inline-flex items-center gap-2 text-[10px] leading-none">
                <span class="h-0 w-0 border-l-4 border-y-4 border-y-transparent border-l-amber-400"></span>
                <span class="inline-flex items-center gap-1 rounded px-2 py-1 bg-amber-100 text-amber-800 font-medium">
                  <span class="inline-flex h-4 w-4 items-center justify-center rounded bg-amber-400 text-white text-[9px] font-bold">J</span>
                  From : <span class="font-semibold">${escapeHtml(c.from)}</span>
                </span>
              </span>
              <span>${escapeHtml(c.time)}</span>
            </div>
            <div class="text-slate-800 whitespace-pre-wrap">${escapeHtml(c.body)}</div>
          </div>
        </div>
      `;
    }).join('');
    list.scrollTop = list.scrollHeight;
  }

  function sendMessage(){
    const text = (input?.value || '').trim();
    if (!text) return;
    comments.push({
      id: Date.now(),
      from: youName,
      time: formatTime(),
      body: text,
      side: 'right',
    });
    input.value = '';
    render();

    // bubble an event in case the parent wants to persist to server
    root.dispatchEvent(new CustomEvent('commentthread:send', {
      bubbles: true,
      detail: { text, youName }
    }));
  }

  send?.addEventListener('click', sendMessage);
  input?.addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
  });

  // initial autoscroll
  render();
})();
</script>
