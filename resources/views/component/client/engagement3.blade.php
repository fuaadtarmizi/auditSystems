@php
  // Seed data (replace with your real data if you have it)
  $sections = [
    [
      'id' => 'tax', 'title' => 'Tax',
      'items' => [
        ['firm_index' => 1, 'name' => 'Tax Returns',    'desc' => 'Tax must be pdf before submit', 'upload_by' => ''],
        ['firm_index' => 2, 'name' => 'Tax Documents',  'desc' => 'Tax must be pdf before submit', 'upload_by' => ''],
      ],
    ],
    [
      'id' => 'audit', 'title' => 'Audit',
      'items' => [
        ['firm_index' => 1, 'name' => 'Audit Report', 'desc' => 'Submit audit report (PDF)', 'upload_by' => ''],
      ],
    ],
    [
      'id' => 'account', 'title' => 'Account',
      'items' => [
        ['firm_index' => 1, 'name' => 'All Staff List', 'desc' => 'Export latest staff list', 'upload_by' => ''],
      ],
    ],
    [
      'id' => 'secretary', 'title' => 'Secretary',
      'items' => [
        ['firm_index' => 1, 'name' => 'Meeting Minutes', 'desc' => 'Upload meeting minutes', 'upload_by' => ''],
      ],
    ],
  ];
@endphp

<div class="flex gap-4 pt-5">
  {{-- Main Engagement Content --}}
  <div class="flex-1 ">

    {{-- Tabs --}}
    <div class="flex items-center justify-end px-4">
      <button id="add-engagement-btn" type="button" class="inline-flex items-center gap-2 rounded-md px-4 py-2 text-sm font-medium text-white bg-[#0E3253] hover:bg-[#0B263E] shadow">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
        Add New Engagement
      </button>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-lg  overflow-hidden">
      {{-- Tabs --}}
      <div class="relative flex bg-[#F5F5F5]">
        @foreach ($sections as $i => $section)
          <button
            id="tab-{{ $section['id'] }}" onclick="switchTab('{{ $section['id'] }}')"
            class="inline-flex items-center  px-6 py-2 text-sm font-medium {{ $i === 0 ? 'bg-[#0E3253] text-gray-300' : 'bg-white text-[#0E3253] hover:text-slate-900' }}">
            {{ $section['title'] }}
          </button>
        @endforeach
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class=" border-y text-gray-600">
            <tr>
              <th class="px-4 py-4 text-left w-12">No</th>
              <th class="px-4 py-2 text-left w-[28rem]">Engagement Task</th>
              <th class="px-4 py-2 text-left">Files</th>
              <th class="px-4 py-2 text-left">Status</th>
              <th class="px-4 py-2 text-left">Upload By</th>
              <th class="px-4 py-2 text-left">Approved By</th>
              <th class="px-4 py-2 text-left w-28">Actions</th>
            </tr>
          </thead>
        
          
          <tbody id="engagement-tbody" class="divide-y divide-slate-100">
            @foreach ($sections as $sIndex => $section)
              @foreach ($section['items'] as $idx => $item)
                <tr class="tab-content hover:bg-slate-50"
                    data-section="{{ $section['id'] }}"
                    style="display: {{ $sIndex === 0 ? 'table-row' : 'none' }}">

                  {{-- No (filled by JS renumber) --}}
                  <td class="px-4 py-3">
                    <span class="text-slate-800 font-medium">0</span>
                  </td>

                  {{-- Task --}}
                  <td class="px-4 py-3">
                    <div class="grid">
                      <span class="text-slate-800 font-medium">{{ $item['name'] }}</span>
                      <span class="text-slate-500">{{ $item['desc'] }}</span>
                    </div>
                  </td>

                  {{-- Files (dummy upload box) --}}
                  <td class="px-4 py-3">
                    <div class="dz border-2 border-dashed border-slate-300 rounded-md px-2.5 py-2
                                text-[11px] text-slate-600 w-40 text-center cursor-pointer select-none
                                hover:border-cyan-400" data-dz>
                      <input type="file" class="hidden" data-dz-input multiple>
                      <span class="block">Drop files or click</span>
                    </div>

                    <!-- small list of selected files (no upload to server, just UI) -->
                    <ul class="mt-2 space-y-1 text-xs text-slate-600" data-dz-list></ul>
                  </td>

                  {{-- Status --}}
                  <td class="px-4 py-3">
                    <select class="rounded-full border border-slate-300 px-3 py-1.5">
                      <option value="">Status</option>
                      <option>Need to check</option>
                      <!-- <option>Approved</option>
                      <option>Reject</option> -->
                    </select>
                  </td>

                  {{-- Upload By --}}
                  <td class="px-4 py-3">
                    <input type="text" class="border border-slate-300 rounded-md px-3 py-1.5" value="{{ $item['upload_by'] }}" placeholder="Upload By">
                  </td>

                  {{-- Approved By --}}
                  <td class="px-4 py-3">
                    <input type="text" class="border border-slate-300 rounded-md px-3 py-1.5" placeholder="Approved By">
                  </td>

                  {{-- Actions --}}
                  <td class="px-4 py-3">
                    <div class="flex gap-2">
                      <button type="button" class=" p-1 text-gray-600 hover:text-blue-600 transition-colors"
                        data-open-thread
                        data-task-key="{{ $section['id'] }}_{{ $idx }}"
                        data-title="{{ $section['title'] }} • {{ $item['name'] }}">
                        <i class="fa-solid fa-comment"></i>
                      </button>
                      <button type="button" class="text-slate-600 hover:text-blue-600" title="View">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                          <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                        </svg>
                      </button>
                      <button type="button" data-delete-row class="text-slate-600 hover:text-red-600" title="Delete">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                      </button>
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
  
  {{-- RIGHT: Sliding comment panel (collapsed by default) --}}
  <aside id="comment-wrapper"
       class="w-0 overflow-hidden transition-[width] duration-300 border-l bg-white">
    {{-- mount a single shared comment thread --}}
    @include('component.client.comment-thread', [
      'rootId'   => 'commentthread',               // fixed ID so JS can target it
      'title'    => 'General Comments',            // initial title
      'comments' => []                             // initial messages
    ])
  </aside>
</div>

{{-- Modal: Add Engagement --}}
<div id="engagement-modal" class="fixed inset-0 z-50 hidden">
  <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
  <div class="relative mx-auto w-[min(600px,95vw)] mt-24 rounded-xl bg-white shadow-2xl ring-1 ring-black/5">
    <div class="flex items-center justify-between px-5 py-4 border-b">
      <h3 class="text-base font-semibold text-slate-800">Add New Engagement</h3>
      <button type="button" id="engagement-close" class="p-2 rounded-md hover:bg-slate-100" aria-label="Close">
        <svg width="18" height="18" viewBox="0 0 24 24" class="text-slate-600">
          <path fill="currentColor" d="M18.3 5.71L12 12.01l-6.3-6.3L4.3 7.11l6.3 6.3l-6.3 6.3l1.4 1.4l6.3-6.3l6.29 6.3l1.41-1.41l-6.3-6.3l6.3-6.29z"/>
        </svg>
      </button>
    </div>

    <form id="engagement-form" class="p-5 grid gap-4" autocomplete="off">
      <div>
        <label class="block text-sm font-medium text-slate-700">Auditor by</label>
        <input id="engagement-auditor" type="text"
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2
                      focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500"
               placeholder="e.g. John Tan">
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700">Name task</label>
        <input id="engagement-name" type="text" required
               class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2
                      focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500"
               placeholder="e.g. Tax Documents">
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700">Description</label>
        <textarea id="engagement-desc" rows="3"
                  class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2
                         focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500"
                  placeholder="Short description (optional)"></textarea>
      </div>

      <div class="flex justify-end gap-2 pt-2">
        <button type="button" id="engagement-cancel"
                class="rounded-md px-4 py-2 text-slate-700 hover:bg-slate-100">
          Cancel
        </button>
        <button type="submit"
                class="rounded-md px-4 py-2 font-medium text-white bg-cyan-600 hover:bg-cyan-700">
          Add
        </button>
      </div>
    </form>
  </div>
</div>

<script>
(() => {
  // --------- DOM refs ---------
  const tbody  = document.getElementById('engagement-tbody');
  const addBtn = document.getElementById('add-engagement-btn');

  // Tabs & initial tab
  let currentTabId = @json($sections[0]['id']);

  // Modal refs
  const modal   = document.getElementById('engagement-modal');
  const form    = document.getElementById('engagement-form');
  const closeX  = document.getElementById('engagement-close');
  const cancelB = document.getElementById('engagement-cancel');
  const fldAud  = document.getElementById('engagement-auditor');
  const fldName = document.getElementById('engagement-name');
  const fldDesc = document.getElementById('engagement-desc');

  
/* ===== Drag & Drop dropzone logic ===== */
(function () {
  function escapeHtml(s){
    return String(s)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;')
      .replace(/'/g,'&#039;');
  }

  function initAllDropzones(scope) {
    (scope || document).querySelectorAll('[data-dz]').forEach(initDropzone);
  }

  function initDropzone(wrapper) {
    if (wrapper._dzInit) return;   // avoid double-binding
    wrapper._dzInit = true;

    const input = wrapper.querySelector('[data-dz-input]');
    // list is placed next to the wrapper (same cell)
    const list  = wrapper.parentElement.querySelector('[data-dz-list]');
    const state = { files: [] };

    // click to browse
    wrapper.addEventListener('click', () => input?.click());

    // drag visuals
    ['dragenter','dragover'].forEach(ev => {
      wrapper.addEventListener(ev, e => {
        e.preventDefault();
        e.stopPropagation();
        wrapper.classList.add('ring-2','ring-cyan-400','bg-cyan-50');
      });
    });
    ['dragleave','drop'].forEach(ev => {
      wrapper.addEventListener(ev, e => {
        e.preventDefault();
        e.stopPropagation();
        wrapper.classList.remove('ring-2','ring-cyan-400','bg-cyan-50');
      });
    });

    // drop files
    wrapper.addEventListener('drop', e => {
      handleFiles(e.dataTransfer?.files || []);
    });

    // browse files
    input?.addEventListener('change', e => {
      handleFiles(e.target.files || []);
      input.value = ''; // allow re-selecting same file
    });

    function handleFiles(files) {
      Array.from(files).forEach(file => {
        // you can add validation here (type/size)
        state.files.push(file);
      });
      renderList();
    }

    function renderList() {
      if (!list) return;
      list.innerHTML = state.files.map((f, i) => `
        <li class="flex items-center justify-between gap-2 rounded border px-2 py-1 bg-slate-50">
          <span class="truncate max-w-[12rem]">${escapeHtml(f.name)}</span>
          <button type="button" class="text-red-600 hover:underline" data-dz-remove="${i}">Remove</button>
        </li>
      `).join('');
    }

    list?.addEventListener('click', e => {
      const btn = e.target.closest('[data-dz-remove]');
      if (!btn) return;
      const idx = +btn.getAttribute('data-dz-remove');
      state.files.splice(idx, 1);
      renderList();
    });
  }

  // expose so you can call it after adding new rows dynamically
  window.__initDropzones = initAllDropzones;

  // init existing rows on load
  document.addEventListener('DOMContentLoaded', () => initAllDropzones());
})();

  function escapeHtml(s){
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;')
                    .replace(/>/g,'&gt;').replace(/"/g,'&quot;')
                    .replace(/'/g,'&#039;');
  }
  function rowsFor(tabId){
    return Array.from(tbody.querySelectorAll(`tr[data-section="${tabId}"]`));
  }
  function renumber(tabId){
    rowsFor(tabId).forEach((tr, i) => {
      const noCell = tr.querySelector('td:first-child span');
      if (noCell) noCell.textContent = String(i + 1);
    });
  }
  function showRows(tabId){
    // hide all
    tbody.querySelectorAll('tr.tab-content').forEach(tr => tr.style.display = 'none');
    // show selected
    rowsFor(tabId).forEach(tr => tr.style.display = 'table-row');
  }
  function setActiveTab(tabId){
    document.querySelectorAll('[id^="tab-"]').forEach(btn => {
      btn.classList.remove('bg-cyan-100','text-white');
      btn.classList.add('bg-white','text-slate-600');
    });
    const btn = document.getElementById('tab-' + tabId);
    if (btn){
      btn.classList.remove('bg-white','text-slate-600');
      btn.classList.add('bg-[#0E3253]','text-white');
    }
  }

  // --------- modal controls ---------
  function showModal(){
    form.reset();
    modal.classList.remove('hidden');
    setTimeout(() => fldName.focus(), 50);
  }
  function hideModal(){
    modal.classList.add('hidden');
  }
  modal.addEventListener('click', e => { if (e.target === modal) hideModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) hideModal(); });
  closeX.addEventListener('click', hideModal);
  cancelB.addEventListener('click', hideModal);
  addBtn?.addEventListener('click', showModal);

  // --------- build row HTML ---------
  function buildRowHTML(tabId, taskName, taskDesc, auditor){
    const rowId = Date.now(); // simple unique id

    return `
      <tr class="tab-content hover:bg-slate-50"
          data-section="${tabId}"
          style="${tabId === currentTabId ? 'display: table-row' : 'display: none'}">

        <td class="px-4 py-3"><span class="text-slate-800 font-medium">0</span></td>
        <td class="px-4 py-3">
          <div class="grid">
            <span class="text-slate-800 font-medium">${escapeHtml(taskName)}</span>
            <span class="text-slate-500">${escapeHtml(taskDesc || '')}</span>
          </div>
        </td>

        <td class="px-4 py-3">
          <div class="border-2 border-dashed border-slate-300 rounded-md px-2.5 py-2 text-[11px] text-slate-600 w-28 text-center">
            Upload File
          </div>
        </td>
        <td class="px-4 py-3">
          <select class="rounded-full border border-slate-300 px-3 py-1.5">
            <option value="">Status</option>
            <option>Need to check</option>
            <option>Approved</option>
            <option>Reject</option>
          </select>
        </td>

        <td class="px-4 py-3">
          <input type="text" class="border border-slate-300 rounded-md px-3 py-1.5"
                 value="${escapeHtml(auditor || '')}" placeholder="Upload By">
        </td>
        <td class="px-4 py-3">
          <input type="text" class="border border-slate-300 rounded-md px-3 py-1.5" placeholder="Approved By">
        </td>

        <td class="px-4 py-3">
          <div class="flex gap-2">
            <button type="button" class="p-1 text-gray-600 hover:text-blue-600 transition-colors"
              data-open-thread
              data-task-key="${tabId}_${rowId}"
              data-title="${escapeHtml(taskName)}">
              <i class="fa-solid fa-comment"></i>
            </button>
            <button type="button" class="text-slate-600 hover:text-blue-600" title="View">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
              </svg>
            </button>
            <button type="button" data-delete-row class=" text-slate-600 hover:text-red-600" title="Delete">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
              </svg>
            </button>
          </div>
        </td>
      </tr>
    `;
  }

  // --------- add via modal ---------
  form?.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = fldName.value.trim();
    if (!name) { fldName.focus(); return; }

    const html = buildRowHTML(currentTabId, name, fldDesc.value.trim(), fldAud.value.trim());
    tbody.insertAdjacentHTML('beforeend', html);
    renumber(currentTabId);
    hideModal();
  });

  // --------- delete row (delegation) ---------
  tbody?.addEventListener('click', (e) => {
    const del = e.target.closest('[data-delete-row]');
    if (!del) return;
    const tr = del.closest('tr');
    if (!tr) return;
    const tabId = tr.getAttribute('data-section') || currentTabId;
    if (confirm('Delete this engagement task?')) {
      tr.remove();
      renumber(tabId);
    }
  });

  // --------- tab switching (global) ---------
  window.switchTab = function(tabId){
    currentTabId = tabId;
    setActiveTab(tabId);
    showRows(tabId);
    renumber(tabId);
  };

  // --------- Comment Panel System ---------
  
  // Comment panel functionality
  const commentWrapper = document.getElementById('comment-wrapper');
  const commentThread = document.getElementById('commentthread');
  const commentTitle = document.getElementById('commentthread-title');
  
  // Comment storage for different tasks
  const commentStorage = {};
  let currentTaskKey = null;
  
  // Open comment panel for a specific task
  function openCommentPanel(taskKey, title) {
    if (!commentWrapper || !commentTitle) return;
    
    // Store current task key
    currentTaskKey = taskKey;
    
    // Update title
    commentTitle.textContent = title || 'Comments';
    
    // Load comments for this task
    loadCommentsForTask(taskKey);
    
    // Show panel with animation
    commentWrapper.style.width = '400px';
    
    // Focus on input after animation
    setTimeout(() => {
      const input = document.getElementById('commentthread-input');
      if (input) input.focus();
    }, 300);
  }
  
  // Close comment panel
  function closeCommentPanel() {
    if (!commentWrapper) return;
    commentWrapper.style.width = '0';
  }
  
  // Load comments for a specific task
  function loadCommentsForTask(taskKey) {
    if (!commentThread) return;
    
    // Initialize storage for this task if not exists
    if (!commentStorage[taskKey]) {
      commentStorage[taskKey] = [];
    }
    
    // Update the comment thread with stored comments
    commentThread.dataset.comments = JSON.stringify(commentStorage[taskKey]);
    
    // Trigger re-render if the comment thread script is loaded
    if (window.commentThreadRender) {
      window.commentThreadRender();
    }
  }
  
  // Save comment for a specific task
  function saveCommentForTask(taskKey, comment) {
    if (!commentStorage[taskKey]) {
      commentStorage[taskKey] = [];
    }
    commentStorage[taskKey].push(comment);
  }
  
  // Global function to close thread (called by comment-thread component)
  window.closeThread = closeCommentPanel;
  
  // Event delegation for comment buttons
  document.addEventListener('click', (e) => {
    // Comment button click
    if (e.target.closest('[data-open-thread]')) {
      const btn = e.target.closest('[data-open-thread]');
      const taskKey = btn.getAttribute('data-task-key');
      const title = btn.getAttribute('data-title');
      
      if (taskKey) {
        openCommentPanel(taskKey, title);
      }
    }
  });
  
  // Listen for comment sent events from the comment thread
  document.addEventListener('commentthread:send', (e) => {
    // Use the current task key
    if (currentTaskKey) {
      saveCommentForTask(currentTaskKey, e.detail);
    }
  });

  // Init: apply numbers for first tab
  switchTab(currentTabId);
})();
</script>
