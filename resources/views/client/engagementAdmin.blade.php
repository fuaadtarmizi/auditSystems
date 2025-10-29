@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Client Dashboard')

@section('content')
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

{{-- grid --}}

  <div class='w-full flex gap-2'>
    <div class='w-full border shadow-sm'>
      @includeIf('component.client.infoCompany')
    </div>
    <div class='w-full bg-white rounded-md border shadow-sm'></div>
  </div>


<div class="flex gap-4 pt-5">
  <div class="flex-1 space-y-4">
    {{-- Tabs --}}
    <div class="flex gap-2">
      @foreach ($sections as $i => $section)
        <button
          id="tab-{{ $section['id'] }}"
          onclick="switchTab('{{ $section['id'] }}')"
          class="inline-flex items-center gap-2 rounded-md px-4 py-2 text-sm font-medium shadow
                 {{ $i === 0 ? 'bg-cyan-600 text-white' : 'bg-white text-slate-600 hover:text-slate-900' }}">
          {{ $section['title'] }}
        </button>
      @endforeach
    </div>

    {{-- Card --}}
    <div class="bg-white shadow rounded-lg border border-slate-200 overflow-hidden">
      <div class="flex items-center justify-end space-x-4 px-4 py-3">
        <div class="text-sm font-medium text-slate-700"></div>
        <button id="all-reminder-btn" type="button"
          class="inline-flex items-center gap-2 rounded-md px-4 py-2 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 shadow">
          <i class="fa-solid fa-clock"></i>
          Send Reminder
        </button>
        <button id="add-engagement-btn" type="button" class="inline-flex items-center gap-2 rounded-md px-4 py-2 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 shadow">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
          Add New Engagement
        </button>
        
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-cyan-700 text-white">
            <tr>
              <th class="px-4 py-2 text-left w-12"></th>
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
                  data-key="{{ $section['id'] }}:{{ $idx }}"
                  style="display: {{ $sIndex === 0 ? 'table-row' : 'none' }}">

                  {{-- Drag Handle --}}
                  <td class="px-4 py-3">
                    <div class="drag-handle cursor-move flex items-center justify-center w-8 h-8 text-gray-400 hover:text-gray-600" title="Drag to reorder">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 6h8v2H8zm0 4h8v2H8zm0 4h8v2H8z"/>
                      </svg>
                    </div>
                  </td>

                  {{-- Task --}}
                  <td class="px-4 py-3">
                    <div class="grid">
                      <span class="text-slate-800 font-medium">{{ $item['name'] }}</span>
                      <span class="text-slate-500">{{ $item['desc'] }}</span>
                    </div>
                  </td>

                  {{-- Files ( upload box) --}}
                  <td class="px-4 py-3">
                    <div class="dz border-1 border-dashed  border-slate-300 rounded-md px-2.5 py-2 text-sm text-slate-600 w-40 text-center cursor-pointer select-none
                                hover:border-cyan-400" data-dz>
                      <input type="file" class="hidden" data-dz-input multiple>
                      <span class="block">File field</span>
                    </div>

                    <!-- small list of selected files (no upload to server, just UI) -->
                    <ul class="mt-2 space-y-1 text-xs text-slate-600" data-dz-list></ul>
                  </td>

                  {{-- Status --}}
                  <td class="px-4 py-3">
                    <select class="rounded-full border border-slate-300 px-3 py-1.5">
                      <option value="">Status</option>
                      <option>Approved</option>
                      <option>Reject</option>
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
                      <button type="button" data-reminder
                        class="p-1 text-slate-600 rounded-full transition-colors"
                        title="Reminder">
                        <i class="fa-solid fa-circle-check text-md"></i>
                      </button>
                      <button type="button" class=" p-1 text-gray-600 hover:text-blue-600 transition-colors"
                        data-open-thread
                        data-task-key="{{ $section['id'] }}_{{ $idx }}"
                        data-title="{{ $section['title'] }} • {{ $item['name'] }}">
                        <i class="fa-solid fa-comment"></i>
                      </button>
                      <button type="button" data-delete-row class="text-slate-600 hover:text-red-600" title="Delete">
                        <i class="fa-solid fa-trash text-lg"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              @endforeach
            @endforeach
          </tbody>
        </table>
      </div>

      {{-- Inline Form for Adding New Engagement --}}
      <div id="engagement-form-container" class="hidden bg-cyan-50 border-t border-cyan-200 px-4 py-4">
        <form id="engagement-inline-form" class="grid gap-4" autocomplete="off">
          <div class="flex">
            <!-- <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Auditor by</label>
              <input id="engagement-auditor-inline" type="text" class="w-full rounded-md border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500"
                     placeholder="e.g. John Tan">
            </div> -->

            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Task Name</label>
              <input id="engagement-name-inline" type="text" required
                     class="w-full rounded-md border border-slate-300 px-3 py-2
                            focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500"
                     placeholder="e.g. Tax Documents">
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
              <select class="w-full rounded-md border border-slate-300 px-3 py-2
                             focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
                <option value="">Select Status</option>
                <option>Need to check</option>
                <option>Approved</option>
                <option>Reject</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea id="engagement-desc-inline" rows="2"
                      class="w-full rounded-md border border-slate-300 px-3 py-2
                             focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500"
                      placeholder="Short description (optional)"></textarea>
          </div>

          <div class="flex justify-end gap-2 pt-2">
            <button type="button" id="engagement-cancel-inline"
                    class="rounded-md px-4 py-2 text-slate-700 hover:bg-slate-100 border border-slate-300">
              Cancel
            </button>
            <button type="submit"
                    class="rounded-md px-4 py-2 font-medium text-white bg-cyan-600 hover:bg-cyan-700">
              Add Engagement
            </button>
          </div>
        </form>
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


<script>
(() => {
  // --------- DOM refs ---------
  const tbody  = document.getElementById('engagement-tbody');
  const addBtn = document.getElementById('add-engagement-btn');

  // Tabs & initial tab
  let currentTabId = @json($sections[0]['id']);

  // Inline form refs
  const formContainer = document.getElementById('engagement-form-container');
  const inlineForm    = document.getElementById('engagement-inline-form');
  const cancelInline  = document.getElementById('engagement-cancel-inline');
  // const fldAudInline  = document.getElementById('engagement-auditor-inline');
  const fldNameInline = document.getElementById('engagement-name-inline');
  const fldDescInline = document.getElementById('engagement-desc-inline');

  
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
      btn.classList.remove('bg-cyan-600','text-white');
      btn.classList.add('bg-white','text-slate-600');
    });
    const btn = document.getElementById('tab-' + tabId);
    if (btn){
      btn.classList.remove('bg-white','text-slate-600');
      btn.classList.add('bg-cyan-600','text-white');
    }
  }

  // --------- inline form controls ---------
  function showInlineForm(){
    inlineForm.reset();
    formContainer.classList.remove('hidden');
    setTimeout(() => fldNameInline.focus(), 50);
  }
  function hideInlineForm(){
    formContainer.classList.add('hidden');
  }
  cancelInline?.addEventListener('click', hideInlineForm);
  addBtn?.addEventListener('click', showInlineForm);

  // --------- build row HTML ---------
  function buildRowHTML(tabId, taskName, taskDesc, auditor){
    const rowId = Date.now(); // unique-ish
    const key = `${tabId}:${rowId}`;

    return `
      <tr class="tab-content hover:bg-slate-50"
          data-section="${tabId}"
          data-key="${key}"
          style="${tabId === currentTabId ? 'display: table-row' : 'display: none'}">

        <!-- Drag handle cell -->
        <td class="px-4 py-3">
          <div class="drag-handle cursor-move flex items-center justify-center w-8 h-8 text-gray-400 hover:text-gray-600" title="Drag to reorder">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M8 6h8v2H8zm0 4h8v2H8zm0 4h8v2H8z"/>
            </svg>
          </div>
        </td>

        <td class="px-4 py-3">
          <div class="grid">
            <span class="text-slate-800 font-medium">${escapeHtml(taskName)}</span>
            <span class="text-slate-500">${escapeHtml(taskDesc || '')}</span>
          </div>
        </td>

        <td class="px-4 py-3">
          <div class="dz border-1 border-dashed  border-slate-300 rounded-md px-2.5 py-2 text-sm text-slate-600 w-40 text-center cursor-pointer select-none hover:border-cyan-400" data-dz>
            <input type="file" class="hidden" data-dz-input multiple>
            <span class="block">File field</span>
          </div>
          <ul class="mt-2 space-y-1 text-xs text-slate-600" data-dz-list></ul>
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
            <button type="button" data-reminder class="p-1 text-slate-600 rounded-full transition-colors" title="Reminder">
              <i class="fa-solid fa-circle-check text-md"></i>
            </button>
            <button type="button" class="p-1 text-gray-600 hover:text-blue-600 transition-colors"
              data-open-thread data-task-key="${tabId}_${rowId}" data-title="${escapeHtml(taskName)}">
              <i class="fa-solid fa-comment"></i>
            </button>
            <button type="button" data-delete-row class="text-slate-600 hover:text-red-600" title="Delete">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
              </svg>
            </button>
          </div>
        </td>
      </tr>
    `;
  }

// --- All Set Reminder ---
  const allRemBtn = document.getElementById('all-reminder-btn');
  const REM_ON  = ['bg-green-600','text-white'];
  const REM_OFF = ['text-slate-600'];

  function setReminderEl(el, on) {
    el.classList.toggle('bg-green-600', on);
    el.classList.toggle('text-white', on);
    el.classList.toggle('text-slate-600', !on);
  }

  allRemBtn?.addEventListener('click', () => {
    tbody.querySelectorAll('[data-reminder]').forEach(el => setReminderEl(el, true));
  });

  // Optional: click individual tick to toggle on/off
  tbody.addEventListener('click', (e) => {
    const rem = e.target.closest('[data-reminder]');
    if (!rem) return;
    const isOn = rem.classList.contains('bg-green-600');
    setReminderEl(rem, !isOn);
  });

// inline form when popup
  // --------- add via inline form ---------
  inlineForm?.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = fldNameInline.value.trim();
    if (!name) { fldNameInline.focus(); return; }

    // const html = buildRowHTML(currentTabId, name, fldDescInline.value.trim(), fldAudInline.value.trim());
    tbody.insertAdjacentHTML('beforeend', html);
    renumber(currentTabId);
    // Initialize dropzones for the new row
    window.__initDropzones(tbody.lastElementChild);
    hideInlineForm();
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


// ====== Comment Panel System ======  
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

// ====== DRAG AND DROP LOGIC ======
  
  (() => {
  // ---------- Persist order per tab ----------
  const ORDER_KEY = 'engagement.order.v1';
  const loadOrder = () => JSON.parse(localStorage.getItem(ORDER_KEY) || '{}');
  const saveOrder = (m) => localStorage.setItem(ORDER_KEY, JSON.stringify(m));

  function getOrder(tabId){
    const m = loadOrder();
    return Array.isArray(m[tabId]) ? m[tabId] : [];
  }
  function setOrder(tabId, arr){
    const m = loadOrder();
    m[tabId] = arr;
    saveOrder(m);
  }

  // ---------- Apply saved order on load/switch ----------
  const tbody = document.getElementById('engagement-tbody');

  function rowsFor(tabId){
    return Array.from(tbody.querySelectorAll(`tr.tab-content[data-section="${tabId}"]`));
  }

  function applySavedOrder(tabId){
    const order = getOrder(tabId);
    if (!order.length) return;

    const map = new Map(rowsFor(tabId).map(r => [r.dataset.key, r]));
    order.forEach(k => { if (map.has(k)) tbody.appendChild(map.get(k)); });
    // append any new rows not yet in saved order
    rowsFor(tabId).forEach(r => {
      if (!order.includes(r.dataset.key)) tbody.appendChild(r);
    });
  }

  // ---------- Drag via handle (event delegation) ----------
  let dragging = null;        // <tr>
  let dragTabId = null;

  // Enable drag only when the handle is pressed
  tbody.addEventListener('mousedown', (e) => {
    const handle = e.target.closest('.drag-handle');
    if (!handle) return;
    const tr = handle.closest('tr.tab-content');
    if (!tr) return;
    tr.setAttribute('draggable', 'true');
    tr._dragByHandle = true;
  });

  // Prevent accidental drags when not using handle
  tbody.addEventListener('dragstart', (e) => {
  const tr = e.target.closest('tr.tab-content');
  if (!tr || !tr._dragByHandle) { e.preventDefault(); return; }

  dragging = tr;
  dragTabId = tr.dataset.section;

  // NEW: lift the row
  tr.classList.add('dragging');

  document.body.classList.add('is-row-dragging');

  // nicer ghost...
  const img = document.createElement('div');
  img.style.cssText = 'padding:6px 10px;background:#0ea5e9;color:white;border-radius:6px;font:12px/1 system-ui';
  img.textContent = 'Move task';
  document.body.appendChild(img);
  e.dataTransfer.setDragImage(img, 0, 0);
  setTimeout(() => img.remove(), 0);
  });

  tbody.addEventListener('dragend', () => {
  if (dragging) {
    dragging.removeAttribute('draggable');
    dragging._dragByHandle = false;

    // NEW: remove lift
    dragging.classList.remove('dragging');
  }
  dragging = null;
  dragTabId = null;
  document.body.classList.remove('is-row-dragging');

  // cleanup highlights
  tbody.querySelectorAll('.drag-over-top,.drag-over-bottom')
       .forEach(r => r.classList.remove('drag-over-top','drag-over-bottom'));
  });

  // Highlight drop position and allow drop only within same tab + visible rows
  tbody.addEventListener('dragover', (e) => {
  if (!dragging) return;
  const over = e.target.closest('tr.tab-content');
  if (!over || over === dragging) return;
  if (over.dataset.section !== dragTabId) return;
  if (over.style.display === 'none') return;

  e.preventDefault();

  // remove old highlights
  tbody.querySelectorAll('.drag-over-top,.drag-over-bottom')
       .forEach(r => r.classList.remove('drag-over-top','drag-over-bottom'));

  const rect = over.getBoundingClientRect();
  const before = (e.clientY < rect.top + rect.height / 2);
  over.classList.add(before ? 'drag-over-top' : 'drag-over-bottom'); // <-- adds the translateY nudge
  });

  tbody.addEventListener('drop', (e) => {
    if (!dragging) return;
    const target = e.target.closest('tr.tab-content');
    if (!target || target === dragging) return;
    if (target.dataset.section !== dragTabId) return;

    const rect = target.getBoundingClientRect();
    const before = (e.clientY < rect.top + rect.height / 2);

    if (before) {
      tbody.insertBefore(dragging, target);
    } else {
      tbody.insertBefore(dragging, target.nextSibling);
    }

    // persist new order for this tab
    const order = rowsFor(dragTabId).map(r => r.dataset.key);
    setOrder(dragTabId, order);

    // cleanup highlights
    tbody.querySelectorAll('.drag-over-top,.drag-over-bottom').forEach(r => r.classList.remove('drag-over-top','drag-over-bottom'));
  });

  // Apply order when page loads and whenever tab switches
  document.addEventListener('DOMContentLoaded', () => {
    // initial tab is set in your script: currentTabId
    applySavedOrder(currentTabId);
  });

  const _switchTab = window.switchTab;
  window.switchTab = function(tabId){
    _switchTab(tabId);
    // ensure DOM follows saved order for that tab
    applySavedOrder(tabId);
  };
})();
})();
</script>

<style>
  /* When "company look" (engagement-only) is ON, hide these actions */
  body.engagement-only #adminSite,
  body.engagement-only #all-reminder-btn,
  body.engagement-only #add-engagement-btn {
    display: none !important;
  }
  
/* cursor + safety */
  .drag-handle { cursor: grab; }
  tr[draggable="true"] .drag-handle { cursor: grabbing; }
  .is-row-dragging .dz { pointer-events: none; }

  /* smooth movement for every row */
  #engagement-tbody tr {
    transition: transform 120ms ease, background-color 120ms ease, box-shadow 120ms ease;
    will-change: transform;
  }

  /* the row you're dragging is lifted slightly */
  #engagement-tbody tr.dragging {
    background: #fff;
    box-shadow: 0 10px 24px rgba(2, 132, 199, 0.25);
    transform: scale(1.01);
    z-index: 1;
    position: relative;
    opacity: .98;
  }

  /* the target row nudges to show the slot */
  .drag-over-top {
    border-top: 2px solid #0ea5e9 !important;
    background-color: #f0f9ff;
    transform: translateY(-6px);
  }
  .drag-over-bottom {
    border-bottom: 2px solid #0ea5e9 !important;
    background-color: #f0f9ff;
    transform: translateY(6px);
  }

    .drag-handle { cursor: grab; }
    tr[draggable="true"] .drag-handle { cursor: grabbing; }

    /* While dragging rows, stop the file dropzones from catching events */
    .is-row-dragging .dz { pointer-events: none; }

    /* Drop indicators (you already had these; keep or tweak) */
    .drag-over-top    { border-top:    2px solid #0ea5e9 !important; background-color:#f0f9ff; }
    .drag-over-bottom { border-bottom: 2px solid #0ea5e9 !important; background-color:#f0f9ff; }
</style>
@endsection