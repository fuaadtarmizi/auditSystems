@php
  // Sample data based on the table structure
  $sections = [
    [
      'id' => 'tax',
      'title' => 'Tax',
      'filesDone' => 50,
      'filesTotal' => 60,
      'date' => 'March 4, 2025',
      'items' => [
        ['name' => 'Tax Returns', 'desc' => 'Tax must be pdf before submit', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => '1'],
        ['name' => 'Tax Documents', 'desc' => 'Tax must be pdf before submit', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => '2'],
        ['name' => 'Tax Calculations', 'desc' => 'Tax must be pdf before submit', 'date' => 'March 6, 2025', 'status' => 'Reject', 'files' => [], 'hasComment' => true, 'firm_index' => '3'],
        ['name' => 'Tax Company', 'desc' => 'Tax must be pdf before submit', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => '4'],
        ['name' => 'Tax 2023', 'desc' => 'Tax must be pdf before submit', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => '5'],
      ],
    ],
    [
      'id' => 'audit',
      'title' => 'Audit',
      'filesDone' => 50,
      'filesTotal' => 60,
      'date' => 'March 15, 2025',
      'items' => [
        ['name' => 'Audit Report', 'desc' => 'Audit must be pdf before submit', 'date' => 'March 15, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => '1'],
        ['name' => 'Financial Statements', 'desc' => 'Audit must be pdf before submit', 'date' => 'March 16, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => '2'],
        ['name' => 'Compliance Check', 'desc' => 'Audit must be pdf before submit', 'date' => 'March 17, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => '3'],
        ['name' => 'Tax Calculations', 'desc' => 'Audit must be pdf before submit', 'date' => 'March 6, 2025', 'status' => 'Reject', 'files' => [], 'hasComment' => true, 'firm_index' => '4'],
        ['name' => 'Tax Company', 'desc' => 'Audit must be pdf before submit', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => '5'],
        ['name' => 'Tax 2023', 'desc' => 'Audit must be pdf before submit', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => '6'],
        ['name' => 'Tax 2023', 'desc' => 'Audit must be pdf before submit', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => '7'],
        ['name' => 'Tax Company', 'desc' => 'Audit must be pdf before submit', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => '8'],
        ['name' => 'Tax 2023', 'desc' => 'Audit must be pdf before submit', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => '9'],
        ['name' => 'Tax 2023', 'desc' => 'Audit must be pdf before submit', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => '10'],
      ],
    ],
    [
      'id' => 'account',
      'title' => 'Account',
      'filesDone' => 50,
      'filesTotal' => 60,
      'date' => 'March 16, 2025',
      'items' => [
        ['name' => 'All Staff List', 'desc' => 'Account must be pdf before submit', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => '1'],
        ['name' => 'Staff Claim', 'desc' => 'Account must be pdf before submit', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => '2'],
        ['name' => 'Staff Expenses', 'desc' => 'Account must be pdf before submit', 'date' => 'March 16, 2025', 'status' => 'Reject', 'files' => [], 'hasComment' => true, 'firm_index' => '3'],
        ['name' => 'Staff Inventory', 'desc' => 'Account must be pdf before submit', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => '4'],
      ],
    ],
    [
      'id' => 'secretary',
      'title' => 'Secretary',
      'filesDone' => 50,
      'filesTotal' => 60,
      'date' => 'March 4, 2025',
      'items' => [
        ['name' => 'Secretary Report', 'desc' => 'Secretary must be pdf before submit', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => false, 'firm_index' => '1'],
        ['name' => 'Meeting Minutes', 'desc' => 'Secretary must be pdf before submit', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => '2'],
        ['name' => 'Tax Calculations', 'desc' => 'Secretary must be pdf before submit', 'date' => 'March 6, 2025', 'status' => 'Reject', 'files' => [], 'hasComment' => true, 'firm_index' => '3'],
        ['name' => 'Tax Company', 'desc' => 'Secretary must be pdf before submit', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => '4'],
        ['name' => 'Tax 2023', 'desc' => 'Secretary must be pdf before submit', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => '5'],
      ],
    ],
  ];

  // Comment threads data
  $threads = [
    
  ];

  $active = [ 'taskKey' => 'default', 'title' => 'General' ];

  function getStatusColor($status) {
    switch($status) {
      case 'Approved':
        return 'bg-green-100 text-green-800';
      case 'Need to check':
        return 'bg-yellow-100 text-yellow-800';
      case 'Reject':
        return 'bg-red-100 text-red-800';
      default:
        return 'bg-gray-100 text-gray-800';
    }
  }
  $status = $status ?? 'Status';
@endphp

<div class="">
  <div id="engagement-panel" class="">
    <div class='pt-10'>
      <ul class=''>
      @foreach ($sections as $index => $section)
        <button 
          onclick="switchTab('{{ $section['id'] }}')"
          id="tab-{{ $section['id'] }}"
          class="">
          {{ $section['title'] }}
        </button>
      @endforeach
      </ul>
    </div>

    <div id="" class="">
      <div class="">
        <div class="">
          <div class="">
            <button type="button" class="">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
              </svg>
              Add New Engagement
            </button>
              <div class="dt-search ">
                <label for="dt-search-0" class='text-[11px]'>Search: </label>
                <input type="search" class="dt-input border rounded-md" id="dt-search-0" placeholder="" aria-controls="section-index-table">
              </div>
          </div>
          <table class="">
            <thead class="">
              <tr class=''>
                <th class="">
                  No
                </th>
                <th class="">
                  Engagement Task
                </th>
                <th class="">
                  Files
                </th>
                <th class="">
                  Status
                </th>
                <th class="">
                  Upload By
                </th>
                <th class="">
                  Approved By
                </th>
                <th class="">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="">
              @foreach ($sections as $sectionIndex => $section)
                @foreach($section['items'] as $itemIndex => $item)
                  @php
                    $taskId = $section['id'] . '-' . $itemIndex;
                  @endphp
                  <tr class="hover:bg-gray-50 transition-colors duration-150 tab-content" 
                      id="content-{{ $section['id'] }}-{{ $itemIndex }}"
                      style="display: {{ $sectionIndex === 0 ? 'table-row' : 'none' }}">
                    
                    <!-- Number -->
                    <td class="px-6 py-4 whitespace-nowrap border">
                      <span class="text-sm font-medium text-gray-900">{{ $item['firm_index'] }}</span>
                    </td>

                    <!-- engagement task -->
                    <td class="px-6 py-4 border">
                      <div class="grid">
                        <a href="#" class="hover:text-current text-slate-700 text-md">
                          {{ $item['name'] }}
                        </a>
                        <a href="#" class="hover:text-current text-slate-400 text-sm">
                          {{ $item['desc'] }}
                        </a>
                      </div>
                    </td>

                    <!-- Upload -->
                    <td class="px-6 py-4 whitespace-nowrap border">
                      <div class="border-2 border-dashed border-gray-300 rounded-md p-2 hover:border-blue-400 hover:bg-blue-50 transition-colors duration-200 cursor-pointer">
                        <span class="text-[11px] text-gray-600 text-center font-semibold">
                          Upload File
                        </span>
                      </div>
                    </td>

                    <!-- status -->
                    <td class="px-2 py-4 whitespace-nowrap border">
                      <label for="status-{{ $loop->index ?? uniqid() }}" class="sr-only">Status</label>
                      <select
                        id="status-{{ $loop->index ?? uniqid() }}"
                        name="status"
                        class=" rounded-full border border-slate-300 bg-white px-3 py-1.5 text-sm text-slate-700
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                      >
                        <option value="" {{ $status==='Status' ? 'selected' : '' }}>Status</option>
                        <option value="Need to check" {{ $status==='Need to check' ? 'selected' : '' }}>Need to check</option>
                        <option value="Approved" {{ $status==='Approved' ? 'selected' : '' }}>Approved</option>
                        <option value="Reject" {{ $status==='Reject' ? 'selected' : '' }}>Reject</option>
                      </select>
                    </td>
                    

                    <!-- Reviewed By -->
                    <td class="px-2 py-4 border">
                      <input type="text" class="border border-slate-300 bg-white px-3 py-1.5 text-sm text-slate-700" placeholder="Upload By">
                    </td>

                    <!-- Approved By -->
                    <td class="px-2 py-4 border">
                    <input type="text" class="border border-slate-300 bg-white px-3 py-1.5 text-sm text-slate-700" placeholder="Approved By">
                    </td>

                    <!-- Actions -->
                    <td class="px-6 py-4 whitespace-nowrap text-center border">
                      <div>
                        <!-- Action Buttons -->
                        <div class="flex items-center space-x-2">
                          <!-- Comment Button -->
                          <button type="button" class=" p-1 text-gray-600 hover:text-blue-600 transition-colors"
                            data-open-thread
                            data-task-key="{{ $taskId }}"
                            data-title="{{ $section['title'] }} • {{ $item['name'] }}">
                            <i class="fa-solid fa-comment"></i>
                          </button>

                          <!-- View Button -->
                          <button type="button" class="p-1 text-gray-600 hover:text-blue-600 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                              <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                              <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                            </svg>
                          </button>

                          <!-- Delete Button -->
                          <button type="button" class="p-1 text-gray-600 hover:text-red-600 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                          </button>
                        </div>
                      </div>
                    </td>
                  </tr>
                @endforeach
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  {{-- RIGHT: Sliding comment panel (collapsed by default) --}}
    <aside id="comment-wrapper"
         class=" w-0 overflow-hidden transition-[width] duration-300 border-l">
    {{-- mount a single shared comment thread --}}
    @include('component.client.comment-thread', [
      'rootId'   => 'commentthread',               // fixed ID so JS can target it
      'title'    => $active['title'] ?? 'General', // initial title
      'comments' => $threads[$active['taskKey']] ?? []  // initial messages
    ])
    </aside>
</div>



<!-- <script>

  (function () {
  let threads = @json($threads);
  let active = @json($active);

  function getElementsForTask(taskKey) {
    return {
      titleEl: document.getElementById(`comment-thread-${taskKey}-title`),
      messagesEl: document.getElementById(`comment-list-${taskKey}`),
      inputEl: document.getElementById(`comment-input-${taskKey}`),
      sendBtn: document.getElementById(`comment-send-${taskKey}`),
      sectionEl: document.getElementById(`comment-thread-${taskKey}`)
    };
  }

  function renderMessages(taskKey) {
    const elements = getElementsForTask(taskKey);
    if (!elements.messagesEl) return;
    
    const list = threads[taskKey] || [];
    elements.messagesEl.innerHTML = list.map(m => {
      const right = m.side === 'right';
      return `
        <div class="flex ${right ? 'justify-end' : 'justify-start'}">
          <div class="rounded-lg px-3 py-2 text-sm ${right ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-800'}">
            <div class="font-medium">${escapeHtml(m.from)}</div>
            <div>${escapeHtml(m.body)}</div>
            <div class="text-[10px] opacity-75 mt-1">${escapeHtml(m.time)}</div>
          </div>
        </div>
      `;
    }).join('');
    elements.messagesEl.scrollTop = elements.messagesEl.scrollHeight;
  }

  function sendMessage(taskKey) {
    const elements = getElementsForTask(taskKey);
    if (!elements.inputEl) return;
    
    const msg = elements.inputEl.value.trim();
    if (!msg) return;

    const now = new Date();
    const timeStr = `${now.getDate().toString().padStart(2, '0')}/${(now.getMonth() + 1).toString().padStart(2, '0')}/${now.getFullYear()} ${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}`;

    threads[taskKey].push({
      id: Date.now(),
      from: 'You',
      time: timeStr,
      body: msg,
      side: 'right'
    });

    elements.inputEl.value = '';
    renderMessages(taskKey);
  }

  function escapeHtml(s) {
    return String(s)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;')
      .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  document.addEventListener('click', function (e) {
    const t = e.target.closest('[data-open-thread]');
    if (t) {
      const key = t.getAttribute('data-task-key') || t.getAttribute('data-task') || 'default';
      const title = t.getAttribute('data-title') || 'General';
      openThread(key, title);
    }
  });

  document.addEventListener('open-thread', function (e) {
    const { taskKey, title } = e.detail;
    openThread(taskKey, title);
  });

  const allTaskKeys = [
    'default', 
    'tax-0', 'tax-1', 'tax-2', 'tax-3', 'tax-4',
    'audit-0', 'audit-1', 'audit-2', 'audit-3', 'audit-4', 'audit-5',
    'account-0', 'account-1', 'account-2', 'account-3',
    'secretary-0', 'secretary-1', 'secretary-2', 'secretary-3', 'secretary-4'
  ];
  
  allTaskKeys.forEach(taskKey => {
    const elements = getElementsForTask(taskKey);
    
    if (elements.sendBtn) {
      elements.sendBtn.addEventListener('click', () => sendMessage(taskKey));
    }
    
    if (elements.inputEl) {
      elements.inputEl.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
          e.preventDefault();
          sendMessage(taskKey);
        }
      });
    }
  });

  allTaskKeys.forEach(taskKey => {
    renderMessages(taskKey);
  });
  
  openThread(active.taskKey, active.title);
  })();

  function switchTab(tabId) {
  // Hide all tab contents
  document.querySelectorAll('.tab-content').forEach(content => {
    content.style.display = 'none';
  });
  
  // Remove active state from all tabs
  document.querySelectorAll('[id^="tab-"]').forEach(tab => {
    tab.classList.remove('bg-blue-600', 'text-white');
    tab.classList.add('bg-white', 'text-slate-500');
  });
  
  // Show selected tab content
  const selectedRows = document.querySelectorAll(`[id^="content-${tabId}-"]`);
  selectedRows.forEach(row => {
    row.style.display = 'table-row';
  });
  
  // Add active state to selected tab
  const activeTab = document.getElementById('tab-' + tabId);
  activeTab.classList.remove('bg-white', 'text-slate-500');
  activeTab.classList.add('bg-blue-600', 'text-white');
  }

  function toggleAllRows(masterCheckbox) {
    const isChecked = masterCheckbox.checked;
    const visibleRows = document.querySelectorAll('.tab-content[style*="table-row"] input[type="checkbox"]');
    
    visibleRows.forEach(checkbox => {
      checkbox.checked = isChecked;
      const rowId = checkbox.id.replace('row-', '');
      updateRowStatus(rowId, isChecked);
    });
  }

  function updateRowStatus(rowId, isChecked) {
    const row = document.querySelector(`#row-${rowId}`).closest('tr');
    
    if (isChecked) {
      row.classList.add('bg-blue-50', 'border-blue-200');
      row.classList.remove('bg-white');
    } else {
      row.classList.remove('bg-blue-50', 'border-blue-200');
      row.classList.add('bg-white');
    }
  }

 // Initialize all checkboxes
  document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
      const rowId = checkbox.id.replace('row-', '');
      updateRowStatus(rowId, checkbox.checked);
    });
  });

  function openThread(taskKey, title) {
    active = { taskKey, title };
    if (!threads[taskKey]) threads[taskKey] = [];

    // Hide all comment sections (your existing logic)
    document.querySelectorAll('.comment-section').forEach(section => {
      section.classList.add('hidden');
      section.classList.remove('block');
    });

  const elements = getElementsForTask(taskKey);
  if (elements.sectionEl) {
    elements.sectionEl.classList.remove('hidden');
    elements.sectionEl.classList.add('block');
  }
  if (elements.titleEl) elements.titleEl.textContent = title || 'General';

  // >>> NEW: shrink engagement panel when comment opens
  const panel = document.getElementById('engagement-panel');
  if (panel) {
    panel.classList.add('max-h-24','overflow-hidden','opacity-60','blur-[1px]');
  }

  renderMessages(taskKey);
  } 

</script> -->

<script>
  (function () {
  // ---------- data from PHP ----------
  let threads = @json($threads);
  let active  = @json($active);   // { taskKey, title }

  // ---------- DOM helpers ----------
  const wrapper   = document.getElementById('comment-wrapper');   // right panel container
  const panel     = document.getElementById('engagement-panel');  // left content
  const root      = document.getElementById('commentthread');     // included comment-thread root
  const titleEl   = document.getElementById('commentthread-title') || document.getElementById('commentthread-title'); // fallback
  const listId    = root?.dataset.list;
  const inputId   = root?.dataset.input;
  const sendId    = root?.dataset.send;
  const listEl    = listId ? document.getElementById(listId) : null;
  const inputEl   = inputId ? document.getElementById(inputId) : null;
  const sendBtn   = sendId ? document.getElementById(sendId) : null;

  let commentOpen = false;

  // ---------- bubble HTML ----------
  function escapeHtml(s){
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;')
                    .replace(/>/g,'&gt;').replace(/"/g,'&quot;')
                    .replace(/'/g,'&#039;');
  }
  function msgBubble(c){
    const right  = c.side === 'right';
    const bubble = right
      ? 'clip-path:polygon(8px 0,100% 0,100% 100%,0 100%,0 14px)'
      : 'clip-path:polygon(0 0,calc(100% - 8px) 0,100% 14px,100% 100%,0 100%)';
    const bg     = right ? 'bg-green-100' : 'bg-slate-100';
    return `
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
  }
  function renderSharedThread(taskKey){
    if (!listEl) return;
    const list = threads[taskKey] || [];
    listEl.innerHTML = list.map(msgBubble).join('');
    listEl.scrollTop = listEl.scrollHeight;
  }
  function setThreadTitle(text){
    const header = document.querySelector('#commentthread [id$="-title"]');
    if (header) header.textContent = text || 'Comments';
  }

  // ---------- open/close ----------
  function openThread(taskKey, title){
    // toggle close if clicking same task when open
    if (commentOpen && active.taskKey === taskKey) {
      closeThread();
      return;
    }
    // open or switch to another task
    active = { taskKey, title: title || 'General' };
    if (!threads[taskKey]) threads[taskKey] = [];

    // expand panel
    wrapper.classList.remove('w-0');
    wrapper.classList.add('w-[300px]');
    // optional subtle dim on left while open (remove if you don't like)
    panel?.classList.add('brightness-95');

    setThreadTitle(active.title);
    renderSharedThread(taskKey);
    commentOpen = true;
  }

  window.closeThread = function(){
    wrapper.classList.remove('w-[300px]');
    wrapper.classList.add('w-0');
    panel?.classList.remove('brightness-95');
    commentOpen = false;
  };

  // listen to your action buttons
  document.addEventListener('click', function (e) {
    const t = e.target.closest('[data-open-thread]');
    if (!t) return;
    const key   = t.getAttribute('data-task-key') || 'default';
    const title = t.getAttribute('data-title')    || 'General';
    openThread(key, title);
  });

  // allow programmatic open if you fire this event elsewhere
  document.addEventListener('open-thread', function (e) {
    const { taskKey, title } = e.detail || {};
    openThread(taskKey || 'default', title || 'General');
  });

  // when user sends a message from the included component, persist it into threads[active.taskKey]
  root?.addEventListener('commentthread:send', (ev) => {
    const text = (ev.detail?.text || '').trim();
    const you  = ev.detail?.youName || 'You';
    if (!text) return;
    const d = new Date();
    const pad = n => String(n).padStart(2,'0');
    const time = `${pad(d.getDate())}/${pad(d.getMonth()+1)}/${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
    if (!threads[active.taskKey]) threads[active.taskKey] = [];
    threads[active.taskKey].push({ id: Date.now(), from: you, time, body: text, side: 'right' });
    renderSharedThread(active.taskKey);
  });

  // ---------- your existing TAB + checkbox logic (unchanged) ----------
  window.switchTab = function(tabId) {
    document.querySelectorAll('.tab-content').forEach(content => { content.style.display = 'none'; });
    document.querySelectorAll('[id^="tab-"]').forEach(tab => {
      tab.classList.remove('bg-blue-600','text-white');
      tab.classList.add('bg-white','text-slate-500');
    });
    document.querySelectorAll(`[id^="content-${tabId}-"]`).forEach(row => { row.style.display = 'table-row'; });
    const activeTab = document.getElementById('tab-' + tabId);
    activeTab.classList.remove('bg-white','text-slate-500');
    activeTab.classList.add('bg-blue-600','text-white');
  };

  window.toggleAllRows = function(masterCheckbox) {
    const isChecked = masterCheckbox.checked;
    const visibleRows = document.querySelectorAll('.tab-content[style*="table-row"] input[type="checkbox"]');
    visibleRows.forEach(checkbox => {
      checkbox.checked = isChecked;
      const rowId = checkbox.id.replace('row-', '');
      updateRowStatus(rowId, isChecked);
    });
  };

  window.updateRowStatus = function(rowId, isChecked) {
    const row = document.querySelector(`#row-${rowId}`)?.closest('tr');
    if (!row) return;
    if (isChecked) {
      row.classList.add('bg-blue-50','border-blue-200');
      row.classList.remove('bg-white');
    } else {
      row.classList.remove('bg-blue-50','border-blue-200');
      row.classList.add('bg-white');
    }
  };

  document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
      const rowId = checkbox.id.replace('row-', '');
      updateRowStatus(rowId, checkbox.checked);
    });
  });

  // optional: start with General (collapsed by default, so no open)
  active = active || { taskKey: 'default', title: 'General' };
  })();
</script>
