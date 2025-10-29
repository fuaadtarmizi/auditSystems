
@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Profile')
@section('content')

@php
  // Demo data – replace with your real $employee model
  $employee = (object)[
    'name' => 'Ahmad Fuad Tarmizi',
    'preferred' => 'Fuad',
    'role' => 'Auditor',
    'location' => 'Kuala Lumpur',
    'status' => 'Activated',
    'email' => 'fuaadtarmizi@gmail.com',
    'phone' => '0147585029',
    'department' => 'Finance',
    'reporting_to' => 'Mr.Kim',
    'tenure' => '1 month 5 days',
    'gender' => 'Male',
    'dob' => '1998-08-01',
    'nationality' => 'Malaysia',
    'permanent_resident' => 'No',
    'marital_status' => 'Single'
  ];
@endphp

<div class="h-screen  ">
  <h1 class="text-2xl font-semibold text-slate-900 mb-4">{{ strtok($employee->name, ' ') }}</h1>


  <div class='h-screen'>
    <div class=" ">
      <div class="flex gap-6 ">
        {{-- LEFT: Profile card --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm ">
          <div class="">
            <div class="flex items-center gap-4">
              <div class="h-16 w-16 rounded-full bg-slate-200"></div>
              <div class="min-w-0">
                <div class="text-slate-900 font-semibold leading-tight truncate">
                  {{ $employee->name }}
                </div>
                <div class="text-slate-600 text-sm truncate">{{ $employee->role }}</div>
                <div class="text-slate-600 text-sm truncate">{{ $employee->location }}</div>
              </div>
            </div>

            <div class="mt-3">
              <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-200">
                {{ $employee->status }}
              </span>
            </div>

            <div class="mt-4 text-slate-700 text-sm">
              Employee for <span class="font-medium">{{ $employee->tenure }}</span>
            </div>

            <div class="my-4 h-px bg-slate-200"></div>

            {{-- Contact --}}
            <div class="space-y-3 text-slate-700">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 0 0-2 2v12h20V6a2 2 0 0 0-2-2m0 4l-8 5L4 8V6l8 5l8-5Z"/></svg>
                  <a href="mailto:{{ $employee->email }}" class="truncate hover:underline">{{ $employee->email }}</a>
                </div>
                <button class="copy-btn text-cyan-600 hover:text-cyan-700" data-copy="{{ $employee->email }}" title="Copy email">
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M19 21H8a2 2 0 0 1-2-2V7h2v12h11v2M16 3a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/></svg>
                </button>
              </div>
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="currentColor"><path d="M20 15.5c-1.3 0-2.6-.2-3.8-.6a1 1 0 0 0-1 .2l-2 2a15 15 0 0 1-6.7-6.7l2-2a1 1 0 0 0 .2-1C8.7 6.6 8.5 5.3 8.5 4A1 1 0 0 0 7.5 3h-4A1 1 0 0 0 2.5 4A17.5 17.5 0 0 0 20 21.5a1 1 0 0 0 1-1v-4a1 1 0 0 0-1-1"/></svg>
                  <a href="tel:{{ $employee->phone }}" class="truncate hover:underline">{{ $employee->phone }}</a>
                </div>
                <button class="copy-btn text-cyan-600 hover:text-cyan-700" data-copy="{{ $employee->phone }}" title="Copy phone">
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M19 21H8a2 2 0 0 1-2-2V7h2v12h11v2M16 3a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/></svg>
                </button>
              </div>
            </div>

            <div class="my-4 h-px bg-slate-200"></div>

            {{-- Department --}}
            <div class="text-[13px] uppercase tracking-wide text-slate-500">Department</div>
            <div class="text-slate-800">{{ $employee->department }}</div>

            <div class="mt-4 text-[13px] uppercase tracking-wide text-slate-500">Reporting To</div>
            <div class="text-slate-800">{{ $employee->reporting_to }}
              <span class="text-xs text-slate-400">(since –)</span>
            </div>
          </div>
        </div>

        {{-- RIGHT: Tabs + content --}}
        <div class=" w-full h-full">
          <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            {{-- Tabs header --}}
            <div class="flex  flex-wrap gap-6 border-b border-slate-200 px-4 md:px-6">
              @php
              $tabs = ['GENERAL'];
              @endphp
              @foreach($tabs as $i => $tab)
                <button
                  class="tab-btn relative -mb-px py-4 text-sm font-semibold tracking-wide text-slate-600 data-[active=true]:text-cyan-600"
                  data-tab-target="tab-{{ strtolower($tab) }}"
                  data-active="{{ $i === 0 ? 'true' : 'false' }}">
                  {{ $tab }}
                  <span class="absolute bottom-0 left-0 h-0.5 w-full bg-cyan-600 opacity-0 transition-opacity data-[active=true]:opacity-100"></span>
                </button>
              @endforeach
            </div>

            {{-- Tab panels --}}
            <div class="p-4 md:p-6 b">
              {{-- GENERAL --}}
              <div class="tab-panel" id="tab-general">
                {{-- Email Address card --}}
                <div class="rounded-lg border border-slate-200">
                  <div class="px-4 py-3 text-slate-900 font-semibold">EMAIL ADDRESS</div>
                  <div class="border-t border-slate-200 px-4 py-5 grid grid-cols-12 gap-4">
                    <div class="col-span-12 md:col-span-3 text-slate-500">Email</div>
                    <div class="col-span-12 md:col-span-9 text-slate-800">{{ $employee->email }}</div>
                  </div>
                </div>

                {{-- Personal Info card --}}
                <div class="rounded-lg border border-slate-200 mt-6">
                  <div class="flex items-center justify-between px-4 py-3">
                    <div class="text-slate-900 font-semibold">PERSONAL INFO</div>
                    <button class="rounded-md border border-cyan-600 px-4 py-1.5 text-sm font-medium text-cyan-600 hover:bg-cyan-50">Edit</button>
                  </div>
                  <div class="border-t border-slate-200 px-4 py-5 grid grid-cols-12 gap-y-5 gap-x-6">
                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Official Full Name</div>
                      <div class="text-slate-800">{{ $employee->name }}</div>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Passport No.</div>
                      <div class="text-slate-800">-</div>
                    </div>

                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Preferred Name</div>
                      <div class="text-slate-800">{{ $employee->preferred }}</div>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">NRIC No.</div>
                      <div class="text-slate-800">-</div>
                    </div>

                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Phone Number</div>
                      <div class="text-slate-800">{{ $employee->phone }}</div>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Highest Qualification</div>
                      <div class="text-slate-800">-</div>
                    </div>

                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Gender</div>
                      <div class="text-slate-800">{{ $employee->gender }}</div>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Nationality</div>
                      <div class="text-slate-800">{{ $employee->nationality }}</div>
                    </div>

                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Date of Birth</div>
                      <div class="text-slate-800">{{ $employee->dob }}</div>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Permanent Resident</div>
                      <div class="text-slate-800">{{ $employee->permanent_resident }}</div>
                    </div>

                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Race</div>
                      <div class="text-slate-800">-</div>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Marital Status</div>
                      <div class="text-slate-800">{{ $employee->marital_status }}</div>
                    </div>

                    <div class="col-span-12 md:col-span-6">
                      <div class="text-slate-500">Religion</div>
                      <div class="text-slate-800">-</div>
                    </div>
                  </div>
                </div>
              </div>

              {{-- Placeholder panels for other tabs --}}
              @foreach(array_slice($tabs, 1) as $tab)
                <div class="tab-panel hidden" id="tab-{{ strtolower($tab) }}">
                  <div class="rounded-lg border border-slate-200 p-6 text-slate-600">
                    <div class="text-slate-900 font-semibold mb-2">{{ ucfirst(strtolower($tab)) }}</div>
                    <p>Content for {{ strtolower($tab) }} will go here.</p>
                  </div>
                </div>
              @endforeach

            </div>
          </div>
        </div>
      </div>
    </div>
</div>
</div>
{{-- Minimal behavior: tabs + copy buttons --}}
<script>
  // Tabs
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-tab-target');
      // header state
      document.querySelectorAll('.tab-btn').forEach(b => b.dataset.active = 'false');
      btn.dataset.active = 'true';
      // panels
      document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
      document.getElementById(id).classList.remove('hidden');
    });
  });

  // Copy to clipboard
  document.querySelectorAll('.copy-btn').forEach(el => {
    el.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(el.dataset.copy || '');
        el.classList.add('text-emerald-600');
        setTimeout(() => el.classList.remove('text-emerald-600'), 900);
      } catch (e) { console.warn('Copy failed', e); }
    });
  });
</script>


@endsection
