@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/adminLayout')
@section('title', 'Admin')

@section('content')
@php

  // Seed data (replace with your real data if you have it)
  $sections = [
    [
      'id' => 'tax', 'title' => 'Tax',
      'items' => [
        ['firm_index' => 1, 'name' => 'Zus Coffee'],
        ['firm_index' => 2, 'name' => 'KFC'],
        ['firm_index' => 1, 'name' => 'Mr.Co'],
        ['firm_index' => 1, 'name' => 'Mr.DIY'],
        ['firm_index' => 1, 'name' => 'Company A'],
      ],
    ],
    
  ];
@endphp

<div class="p-4 space-y-4">
  <div>
    <div class='grid grid-cols-1 lg:grid-cols-3 gap-2 '>
      <div class='w-full col-span-2'>
        @includeIf('component.client.welcome')
      </div>
      <div class='bg-red-300 '>
        @includeIf('component.client.payment')
      </div>
    </div>
  </div>
  <div class='pt-8 '>
    @includeIf('component.client.companyEngagement')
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
      btn.classList.remove('bg-cyan-600','text-white');
      btn.classList.add('bg-white','text-slate-600');
    });
    const btn = document.getElementById('tab-' + tabId);
    if (btn){
      btn.classList.remove('bg-white','text-slate-600');
      btn.classList.add('bg-cyan-600','text-white');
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

  // Init: apply numbers for first tab
  switchTab(currentTabId);
})();
</script>

<style>
  #menu-list .engagement-block { display: none !important; }
</style>


@endsection