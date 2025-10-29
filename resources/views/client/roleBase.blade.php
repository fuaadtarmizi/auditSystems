@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/adminLayout')
@section('title', 'Admin')
@section('content')

@php
  /* ---------- DATA: ROLES / CATEGORIES / MATRIX ---------- */
  $roles = $roles ?? [
    ['key'=>'admin','label'=>'Administrator','head'=>'bg-blue-50 text-blue-600'],
    ['key'=>'audit_manager','label'=>'Audit Manager','head'=>'bg-amber-50 text-amber-600'],
    ['key'=>'junior','label'=>'Team Auditor','head'=>'bg-lime-50 text-lime-600'],
    ['key'=>'client','label'=>'Client User','head'=>'bg-slate-50 text-slate-500'],
    ['key'=>'qr','label'=>'Outsider','head'=>'bg-slate-50 text-slate-500'],
   
  ];

  $categories = $categories ?? [
    'administrative' => [
      ['key'=>'access_admin','name'=>'Access Admin','desc'=>'Access administration panel'],
      ['key'=>'user_perm','name'=>'User & Permissions Management','desc'=>'User & Permissions Management'],
      ['key'=>'group_config','name'=>'Group Configuration','desc'=>'Assign team members to engagements'],
      ['key'=>'billing_hist','name'=>'Billing History','desc'=>'Billing History'],
    ],
    'client_mgmt' => [
      ['key'=>'client_view','name'=>'Client Management','desc'=>'View, search, and manage client profiles'],
    ],
    'audit_ops' => [
      ['key'=>'assign_jobs','name'=>'Assign Jobs','desc'=>'Assign tasks to team members'],
      ['key'=>'approve_docs','name'=>'Approve Docs','desc'=>'Approve engagement documents'],
    ],
    
  ];

  $matrix = $matrix ?? [
    'admin'         => ['access_admin'=>true,'user_perm'=>true,'group_config'=>true,'billing_hist'=>true,'fs_view'=>true],
    'audit_partner' => ['user_perm'=>true,'group_config'=>true,'fs_view'=>true],
    'audit_manager' => ['assign_jobs'=>true,'approve_docs'=>true,'fs_view'=>true],
    'senior'        => [],
    'junior'        => [],
    'client'        => [],
    'qr'            => [],
    'it'            => [],
  ];

  /* ---------- DATA: USERS (demo) ---------- */
  $users = $users ?? [
    ['name'=>'Administrator','email'=>'admin@example.com','title'=>'System Administrator','perm'=>'ADMINISTRATOR','group'=>'All','emp'=>'-','status'=>'ACTIVE'],
    ['name'=>'Partner','email'=>'partner@example.com','title'=>'Audit partner I','perm'=>'AUDIT PARTNER','group'=>'Default,','emp'=>'Yes','status'=>'ACTIVE'],
    ['name'=>'Manager','email'=>'manager@example.com','title'=>'Audit manager I','perm'=>'AUDIT MANAGER','group'=>'Default,','emp'=>'Yes','status'=>'ACTIVE'],
    ['name'=>'Senior','email'=>'senior@example.com','title'=>'Audit senior I','perm'=>'SENIOR AUDITOR','group'=>'Default,','emp'=>'Yes','status'=>'ACTIVE'],
    ['name'=>'Junior','email'=>'junior@example.com','title'=>'Audit assistant I','perm'=>'JUNIOR AUDITOR','group'=>'Default,','emp'=>'Yes','status'=>'ACTIVE'],
    ['name'=>'Outsider','email'=>'outsider@example.com','title'=>'Sub-contractor','perm'=>'CLIENT USER','group'=>'Default,','emp'=>'Yes','status'=>'ACTIVE'],
  ];
@endphp

<div class="p-5">
  {{-- Top Tabs: User / Permission --}}
  <div class="flex gap-3 mb-4">
    <button data-root-tab="users"
            class="root-tab px-4 py-1.5 rounded-md bg-blue-600 text-white text-sm shadow-sm">
      User Management
    </button>
    <button data-root-tab="permissions"
            class="root-tab px-4 py-1.5 rounded-md bg-white text-slate-700 ring-1 ring-slate-200 text-sm shadow-sm">
      Permission Management
    </button>
  </div>

  {{-- ========== PANEL: USER MANAGEMENT ========== --}}
  <section data-root-panel="users" class="">
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-black/5 p-5">
      {{-- Optional info card --}}
      <div class="mb-5">
        <div class="flex items-center gap-3 rounded-xl ring-1 ring-black/5 bg-white p-4">
          <div class="text-blue-600 text-2xl">📌</div>
          <div>
            <div class="font-semibold text-slate-800">Group Profile Setting</div>
            <div class="text-slate-500 text-sm">Modify group profile for performing work</div>
          </div>
          <button class="ml-auto inline-flex items-center justify-center rounded-md ring-1 ring-slate-200 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"><path d="M12 15v-3m0-3h.01M4 6h16M4 18h16M4 12h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
          </button>
        </div>
      </div>

      <h2 class="text-xl font-semibold text-slate-800 mb-3">Users</h2>
      <div class="overflow-x-auto">
        <table class="min-w-[1000px] w-full text-sm border-separate border-spacing-0">
          <thead>
            <tr class="bg-blue-600 text-white">
              <th class="px-4 py-3 text-left">FULL NAME</th>
              <th class="px-4 py-3 text-left">EMAIL</th>
              <th class="px-4 py-3 text-left">JOB TITLE</th>
              <th class="px-4 py-3 text-left">PERMISSION</th>
              <th class="px-4 py-3 text-left">GROUP PROFILE</th>
              <th class="px-4 py-3 text-left">EMPLOYEE STATUS</th>
              <th class="px-4 py-3 text-left">ACCOUNT STATUS</th>
              <th class="px-4 py-3 text-left">ACTIONS</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($users as $u)
              <tr class="even:bg-slate-50/60">
                <td class="px-4 py-3">{{ $u['name'] }}</td>
                <td class="px-4 py-3">{{ $u['email'] }}</td>
                <td class="px-4 py-3">{{ $u['title'] }}</td>
                <td class="px-4 py-3">
                  <span class="text-xs font-semibold tracking-wide ring-1 ring-slate-200 rounded px-2 py-1 bg-slate-100">
                    {{ $u['perm'] }}
                  </span>
                </td>
                <td class="px-4 py-3">{{ $u['group'] }}</td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center gap-1 text-green-700 bg-green-50 ring-1 ring-green-100 rounded-full px-2 py-0.5 text-xs">
                    {{ $u['emp'] }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center gap-1 text-green-700 bg-green-50 ring-1 ring-green-100 rounded-full px-2 py-0.5 text-xs">
                    {{ $u['status'] }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <button class="rounded-md ring-1 ring-slate-200 px-2 py-1 text-xs text-slate-700 hover:bg-slate-50">Settings</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </section>

  {{-- ========== PANEL: PERMISSION MANAGEMENT ========== --}}
  <section data-root-panel="permissions" class="hidden">
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-black/5 p-5">
      <h2 class="text-xl font-semibold text-slate-800">Role and Permission Management</h2>

      {{-- Sub-category pills (Administrative / Client / Audit Ops / FS) --}}
      <div class="mt-4 flex flex-wrap gap-2">
        <button data-tab="administrative"
                class="sub-tab px-3 py-1.5 rounded-md text-sm font-medium bg-blue-600 text-white shadow">
          Administrative
        </button>
        <button data-tab="audit_ops"
                class="sub-tab px-3 py-1.5 rounded-md text-sm font-medium bg-white text-slate-700 ring-1 ring-slate-200">
          Audit Operations
        </button>
        <button data-tab="client_mgmt"
                class="sub-tab px-3 py-1.5 rounded-md text-sm font-medium bg-white text-slate-700 ring-1 ring-slate-200">
          Client Management
        </button>
        
        
      </div>

      {{-- Permission matrix --}}
      <div class="mt-4 overflow-x-auto">
        <table class="min-w-[1100px] w-full text-sm border-separate border-spacing-0">
          <thead>
            <tr>
              <th class="sticky left-0 bg-white z-10 text-left px-4 py-3 border-b font-medium text-slate-500 w-[320px]"></th>
              @foreach (($roles ?? []) as $r)
                <th class="px-4 py-3 border-b text-xs tracking-wider font-semibold text-center {{ $r['head'] }}">
                  {{ strtoupper($r['label']) }}
                </th>
              @endforeach
            </tr>
          </thead>

          @foreach (($categories ?? []) as $catKey => $rows)
            <tbody data-panel="{{ $catKey }}" class="{{ $loop->first ? '' : 'hidden' }}">
              @foreach ($rows as $row)
                <tr class="even:bg-slate-50/50">
                  <td class="sticky left-0 bg-white z-10 border-b px-4 py-4 align-top">
                    <div class="font-semibold text-slate-800">{{ $row['name'] }}</div>
                    <div class="text-xs text-slate-500 mt-0.5">{{ $row['desc'] }}</div>
                  </td>

                  @foreach ($roles as $r)
                    @php $checked = !empty($matrix[$r['key']][$row['key']]); @endphp
                    <td class="border-b px-4 py-3 text-center">
                      <label class="relative inline-flex items-center cursor-pointer select-none">
                        <input type="checkbox" class="peer sr-only" {{ $checked ? 'checked' : '' }}>
                        <span class="h-6 w-11 rounded-full bg-slate-300 transition-colors peer-checked:bg-blue-600"></span>
                        <span class="pointer-events-none absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5"></span>
                      </label>
                    </td>
                  @endforeach
                </tr>
              @endforeach
            </tbody>
          @endforeach
        </table>
      </div>
    </div>
  </section>
</div>

{{-- ===== JS: Root tabs + Sub-tabs with localStorage ===== --}}
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Root tabs: users / permissions
    const rootBtns   = Array.from(document.querySelectorAll('.root-tab'));
    const rootPanels = Array.from(document.querySelectorAll('[data-root-panel]'));
    const setRootActive = (key) => {
      rootBtns.forEach(b => {
        const active = b.dataset.rootTab === key;
        b.classList.toggle('bg-blue-600', active);
        b.classList.toggle('text-white', active);
        b.classList.toggle('ring-1', !active);
        b.classList.toggle('ring-slate-200', !active);
        b.classList.toggle('bg-white', !active);
        b.classList.toggle('text-slate-700', !active);
      });
      rootPanels.forEach(p => p.classList.toggle('hidden', p.dataset.rootPanel !== key));
      localStorage.setItem('admin.root', key);
    };

    const savedRoot = localStorage.getItem('admin.root') || 'users';
    setRootActive(savedRoot);
    rootBtns.forEach(b => b.addEventListener('click', () => setRootActive(b.dataset.rootTab)));

    // Sub-tabs (inside Permission Management)
    const subBtns = Array.from(document.querySelectorAll('.sub-tab'));
    const subPanels = Array.from(document.querySelectorAll('[data-panel]'));
    const setSubActive = (key) => {
      subBtns.forEach(b => {
        const active = b.dataset.tab === key;
        b.classList.toggle('bg-blue-600', active);
        b.classList.toggle('text-white', active);
        b.classList.toggle('ring-1', !active);
        b.classList.toggle('ring-slate-200', !active);
        b.classList.toggle('bg-white', !active);
        b.classList.toggle('text-slate-700', !active);
      });
      subPanels.forEach(p => p.classList.toggle('hidden', p.dataset.panel !== key));
      localStorage.setItem('admin.permTab', key);
    };

    const savedSub = localStorage.getItem('admin.permTab') || 'administrative';
    setSubActive(savedSub);
    subBtns.forEach(b => b.addEventListener('click', () => setSubActive(b.dataset.tab)));
  });
</script>
@endsection
