@php
  // --- role palette (badges + labels) ---
  $members = [
    ['id'=>'P','name'=>'Partner','bg'=>'bg-rose-50','text'=>'text-rose-500'],
    ['id'=>'M','name'=>'Manager','bg'=>'bg-amber-50','text'=>'text-amber-500'],
    ['id'=>'S','name'=>'Senior','bg'=>'bg-sky-50','text'=>'text-sky-500'],
    ['id'=>'J','name'=>'Junior','bg'=>'bg-lime-50','text'=>'text-lime-600'],
    ['id'=>'A','name'=>'Admin','bg'=>'bg-slate-100','text'=>'text-slate-500'],
  ];

  // seed examples (add more to see paging)
  $sections = [[
    'title'=>'Tax',
    'items'=>[
      ['firm_index'=>1,'companyName'=>'Zus Coffee','team'=>['A','M','J'],'reminder'=>true],
      ['firm_index'=>2,'companyName'=>'KFC Sdn Bhd','team'=>['P'],'reminder'=>true],
      ['firm_index'=>3,'companyName'=>'HP Sdn Bhd','team'=>['P','M'],'reminder'=>true],
      ['firm_index'=>4,'companyName'=>'Black Sdn Bhd','team'=>['P','M'],'reminder'=>true],
      ['firm_index'=>5,'companyName'=>'Berjaya Holding','team'=>['M'],'reminder'=>true],
      ['firm_index'=>5,'companyName'=>'Megah Holding','team'=>['M'],'reminder'=>true],
    ],
  ]];
@endphp

<div class="w-full flex justify-end space-x-2">
  <div>
    <h>Search: </h>
    <input class='px-2 border rounded-md p-1'/>
  </div>
  <button id="add-engagement-btn" type="button"
          class="bg-cyan-700 inline-flex items-center gap-2 rounded-md px-4 py-1 text-sm font-medium text-white hover:bg-cyan-700 shadow">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
    Create Company
  </button>
  
  
</div>

<div class="bg-white shadow rounded-lg border border-slate-200 overflow-hidden mt-3">
  <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-cyan-700 text-white">
        <tr>
          <th class="px-4 py-2 text-left">Company Name</th>
          <th class="px-4 py-2 text-left">Group</th>
          <th class="px-4 py-2 text-center">Set Reminder</th>
          <th class="px-4 py-2 text-left w-48">Actions</th>
        </tr>
      </thead>
      <tbody id="engagement-tbody" class="divide-y divide-slate-100">
        @foreach ($sections as $section)
          @foreach ($section['items'] as $item)
            <tr class="hover:bg-slate-50" data-id="{{ $item['firm_index'] }}">
              <td class="px-4 py-3"><span class="text-slate-800 font-medium">{{ $item['companyName'] }}</span></td>
              <td class="px-4 py-3">
                <div class="flex -space-x-2">
                  @foreach(($item['team'] ?? []) as $id)
                    @php $m = collect($members)->firstWhere('id',$id); @endphp
                    @if($m)
                      <div class="inline-flex items-center justify-center w-8 h-8 rounded-full {{ $m['bg'] }} {{ $m['text'] }} text-xs font-semibold ring-2 ring-white">{{ $m['id'] }}</div>
                    @endif
                  @endforeach
                </div>
              </td>
              <td class="px-4 py-3 text-center">
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" class="peer sr-only reminder-toggle" {{ !empty($item['reminder']) ? 'checked' : '' }}>
                  <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors duration-200 peer-checked:bg-blue-600"></span>
                  <span class="pointer-events-none absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow transition-transform duration-200 peer-checked:translate-x-5"></span>
                </label>
              </td>
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <a href="{{ route('engagementAdmin') }}" class="flex items-center gap-1 bg-cyan-700 p-1 px-2 rounded-full text-white">
                    <span>Enter</span>
                  </a>
                  <button type="button" data-delete-row class="text-slate-600 hover:text-red-600" title="Delete">
                    <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5 0a1 1 0 00-1 1v6a1 1 0 102 0V9a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                  </button>
                </div>
              </td>
            </tr>
          @endforeach
        @endforeach
      </tbody>
    </table>
  </div>

  <!-- Pagination footer -->
  <div id="company-pagination" class="flex items-center justify-between px-4 py-2 border-t"></div>
</div>

{{-- Modal: Create Company (multi-select dropdown) --}}
<div id="company-modal" class="fixed inset-0 z-50 hidden">
  <div class="absolute inset-0 bg-black/40" data-close></div>
  <div class="absolute inset-6 grid place-items-center p-4">
    <div class="w-3/4 bg-white rounded-xl shadow-xl border overflow-hidden">
      <div class="  px-5  flex items-center justify-between">
        <h3 class="font-semibold text-slate-600">CREATE COMPANY</h3>
        <button class="w-8 h-8 grid place-items-center rounded hover:bg-red-600 text-white bg-red-200" data-close type="button">✕</button>
      </div>

      <div class="p-4 space-y-2">
        <div class="flex items-center justify-end">
          <button id="add-row-btn" type="button" class="bg-cyan-600 text-white px-3 py-1 rounded-md hover:bg-cyan-700 inline-flex items-center gap-2">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
            Add Row
          </button>
        </div>

        <div class="overflow-x-auto border rounded-md">
          <table class="w-full text-sm">
            <thead>
              <tr class="bg-cyan-700 text-white">
                <th class="px-4 py-2 text-left">Company Name</th>
                <th class="px-4 py-2 text-center w-[250px]">Group</th>
                <th class="px-4 py-2 text-left w-[200px]">Number SSM</th>
                <th class="px-4 py-2 text-left w-[280px]">Year End</th>
                <th class="px-4 py-2 text-center w-24">Action</th>
              </tr>
            </thead>
            <tbody id="company-rows"></tbody>
          </table>
        </div>

        <div class="flex justify-end gap-2 pt-1">
          <button class="px-4 py-1 rounded-md border bg-white hover:bg-slate-50" data-close type="button">Cancel</button>
          <button id="create-companies-btn" type="button" class="bg-cyan-600 text-white px-4 py-1 rounded-md hover:bg-cyan-700 inline-flex items-center gap-2">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.2l-3.5-3.5 1.4-1.4L9 13.4l7.1-7.1 1.4 1.4z"/></svg>
            Create Companies
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(() => {
  // ====== BASIC REFS ======
  const addBtn  = document.getElementById('add-engagement-btn');
  const modal   = document.getElementById('company-modal');
  const addRowBtn = document.getElementById('add-row-btn');
  const createBtn = document.getElementById('create-companies-btn');
  const companyRows = document.getElementById('company-rows');
  const tbody   = document.getElementById('engagement-tbody');
  const pagerEl = document.getElementById('company-pagination');
  const enterUrl = @json(route('engagementAdmin'));

  // palette for badges
  const MEMBERS = {
    P:{name:'Partner',  bg:'bg-rose-50',  text:'text-rose-500'},
    M:{name:'Manager',  bg:'bg-amber-50', text:'text-amber-500'},
    S:{name:'Senior',   bg:'bg-sky-50',   text:'text-sky-500'},
    J:{name:'Junior',   bg:'bg-lime-50',  text:'text-lime-600'},
    A:{name:'Admin',    bg:'bg-slate-100',text:'text-slate-500'},
  };
  const badge = id => {
    const m = MEMBERS[id]; if (!m) return '';
    return `<div class="inline-flex items-center justify-center w-8 h-8 rounded-full ${m.bg} ${m.text} text-xs font-semibold ring-2 ring-white">${id}</div>`;
  };

  // ====== MODAL OPEN/CLOSE ======
  function openModal(){
    modal.classList.remove('hidden');
    if (!companyRows.children.length) addCompanyRow(); // first row
  }
  function closeModal(){
    modal.classList.add('hidden');
    companyRows.innerHTML = '';
  }
  addBtn.addEventListener('click', openModal);
  modal.addEventListener('click', e => { if (e.target.hasAttribute('data-close')) closeModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  // ====== MULTI-SELECT (dropdown-look with checkboxes) ======
  function initMultiSelect(scope){
    const ms = scope.querySelector('.ms'); if (!ms) return;
    const btn = ms.querySelector('.ms-btn');
    const label = ms.querySelector('.ms-label');
    const menu = ms.querySelector('.ms-menu');
    const value = ms.querySelector('.ms-value');
    const checks = Array.from(ms.querySelectorAll('.ms-opt input[type=checkbox]'));

    function selected(){ return checks.filter(c=>c.checked).map(c=>c.value); }
    function render(){
      const ids = selected();
      value.value = JSON.stringify(ids);
      label.textContent = ids.length ? ids.map(id => MEMBERS[id]?.name || id).join(', ') : 'Select Team Member';
    }
    btn.addEventListener('click', (e)=>{ e.stopPropagation(); menu.classList.toggle('hidden'); });
    document.addEventListener('click', (e)=>{ if(!ms.contains(e.target)) menu.classList.add('hidden'); });
    checks.forEach(c=>c.addEventListener('change', render));
    render();
  }

  // ====== ADD ROW IN MODAL ======
  function addCompanyRow(){
    const row = document.createElement('tr');
    row.innerHTML = `
      <td class="px-2 py-2 w-full">
        <input type="text" class="w-full border rounded-md px-3 py-1 text-sm focus:border-cyan-400 focus:ring-cyan-100" placeholder="Company Name" required>
      </td>
      <td class="px-2 py-2">
        <div class="ms ">
          <button type="button" class="ms-btn w-[180px] flex items-center justify-between border rounded-md px-3 py-1 text-sm bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-cyan-400">
            <span class="ms-label text-slate-600">Select Team Member</span>
            <svg class="w-4 h-4 text-slate-500" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"/></svg>
          </button>
          <div class="ms-menu absolute z-50 mt-1 w-[180px] bg-white border rounded-md shadow hidden">
            <div class="px-3 py-2 text-[12px] text-slate-500 border-b">Select Team Member</div>
            ${Object.entries(MEMBERS).map(([id,m]) => `
              <label class="ms-opt flex items-center gap-2 px-3 py-2 cursor-pointer hover:bg-slate-50">
                <input type="checkbox" value="${id}" class="peer">
                <span class="peer-checked:text-blue-700">${m.name}</span>
              </label>
            `).join('')}
          </div>
          <input type="hidden" class="ms-value" value="[]">
         
        </div>
      </td>
      <td class="px-2 py-2 ">
        <input type="number" class=" border rounded-md px-3 py-1 text-sm focus:border-cyan-400 focus:ring-cyan-100" placeholder="Number SSM">
      </td>
      <td class="px-2 py-2 ">
        <input type="date" class=" border rounded-md px-3 py-1 text-sm focus:border-cyan-400 focus:ring-cyan-100" placeholder="Select Year End">
      </td>
      
      <td class="px-2 py-2 text-center ">
        <button type="button" class="delete-row-btn text-red-600 hover:text-red-800" title="Delete Row">
          <svg class="w-5 h-5 inline-block" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5 0a1 1 0 00-1 1v6a1 1 0 102 0V9a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        </button>
      </td>
    `;
    companyRows.appendChild(row);
    initMultiSelect(row);
  }
  addRowBtn.addEventListener('click', addCompanyRow);

  companyRows.addEventListener('click', e => {
    const btn = e.target.closest('.delete-row-btn'); if (!btn) return;
    btn.closest('tr')?.remove();
  });

  // ====== PAGINATION (4 per page) ======
  const PAGE_SIZE = 4;
  let currentPage = 1;

  function rows() {
    return Array.from(tbody.querySelectorAll('tr'));
  }
  function pageCount() {
    const n = rows().length;
    return Math.max(1, Math.ceil(n / PAGE_SIZE));
  }
  function applyPage() {
    const list = rows();
    const pages = pageCount();
    currentPage = Math.min(Math.max(1, currentPage), pages);

    const startIdx = (currentPage - 1) * PAGE_SIZE;
    const endIdx   = startIdx + PAGE_SIZE;
    list.forEach((tr, i) => tr.style.display = (i >= startIdx && i < endIdx) ? '' : 'none');

    // footer
    const total = list.length;
    const start = total ? startIdx + 1 : 0;
    const end   = Math.min(total, endIdx);

    const nums = Array.from({ length: pages }, (_, i) => {
      const p = i + 1, active = p === currentPage;
      return `<button data-page="${p}" class="w-6 h-6 rounded ${active ? 'bg-cyan-600 text-white' : 'border hover:bg-slate-50'}">${p}</button>`;
    }).join('');

    pagerEl.innerHTML = `
      <div class="text-sm text-slate-600">Showing ${start}–${end} of ${total}</div>
      <div class="flex items-center gap-1">
        <button data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}
                class="px-2 rounded border ${currentPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-50'}">Prev</button>
        ${nums}
        <button data-page="${currentPage + 1}" ${currentPage === pages ? 'disabled' : ''}
                class="px-2 rounded border ${currentPage === pages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-50'}">Next</button>
      </div>`;
  }
  pagerEl.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-page]');
    if (!btn || btn.disabled) return;
    const p = parseInt(btn.dataset.page, 10);
    if (!isNaN(p)) { currentPage = p; applyPage(); }
  });

  // ====== CREATE COMPANIES -> append to main table, go to last page ======
  function createCompanies(){
    const rowsModal = Array.from(companyRows.querySelectorAll('tr'));
    const toAdd = [];
    rowsModal.forEach(row => {
      const name = row.querySelector('input[type=text]')?.value.trim();
      const ids  = JSON.parse(row.querySelector('.ms-value')?.value || '[]');
      const yearEnd = row.querySelector('input[type=date]')?.value;
      if (name && ids.length) toAdd.push({ name, team: ids, yearEnd });
    });
    if (!toAdd.length){ alert('Add at least one company and select team members.'); return; }

    toAdd.forEach(c => {
      const tr = document.createElement('tr');
      tr.className = 'hover:bg-slate-50';
      tr.innerHTML = `
        <td class="px-4 py-3"><span class="text-slate-800 font-medium">${c.name}</span></td>
        <td class="px-4 py-3"><div class="flex -space-x-2">${c.team.map(badge).join('')}</div></td>
        <td class="px-4 py-3 text-center">
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" class="peer sr-only reminder-toggle" checked>
            <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors duration-200 peer-checked:bg-blue-600"></span>
            <span class="pointer-events-none absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow transition-transform duration-200 peer-checked:translate-x-5"></span>
          </label>
        </td>
        <td class="px-4 py-3">
          <div class="flex items-center gap-3">
            <a href="${enterUrl}" class="flex items-center gap-1 bg-cyan-700 p-1 px-2 rounded-full text-white"><span>Enter</span></a>
            <button type="button" data-delete-row class="text-slate-600 hover:text-red-600" title="Delete">
              <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5 0a1 1 0 00-1 1v6a1 1 0 102 0V9a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            </button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });

    // go to last page so the newly added rows are visible
    currentPage = pageCount();
    applyPage();
    closeModal();
  }
  createBtn.addEventListener('click', createCompanies);

  // delete from main table (then reflow pages)
  tbody.addEventListener('click', e => {
    const del = e.target.closest('[data-delete-row]');
    if (!del) return;
    del.closest('tr')?.remove();
    applyPage();
  });

  // init
  applyPage();
})();
</script>
