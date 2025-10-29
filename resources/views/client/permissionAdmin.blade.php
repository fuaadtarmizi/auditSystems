@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/adminLayout')

@section('title', 'Client Dashboard')

@section('content')
<div class="min-h-screen bg-slate-50 py-8">
  <div class="w-full mx-auto px-6">
    <h1 class="text-3xl font-semibold text-slate-900">Permission</h1>
    <p class="mt-2 text-slate-600">
      Grant or restrict access to files and tools.
    </p>

    <!-- container -->
    <div class="mt-6 rounded-lg overflow-hidden border border-slate-300 shadow-sm">
      @php
        $items = [
          [
            'title' => 'File Access Granted',
            'subtitle' => 'Approve your PNC document to proceed with submission.',
            'href' => '#',
            'icon' => '<i class="fa-solid fa-file text-[25px] text-slate-600"></i>',
          ],
          [
            'title' => 'E Sign Access Granted',
            'subtitle' => 'Manage e-sign permissions for document signing.',
            'href' => '#',
            'icon' => '<i class="fa-solid fa-signature text-[25px] text-purple-600"></i>',
          ],
          [
            'title' => 'Word Access Granted',
            'subtitle' => 'Manage Word file permissions for the team.',
            'href' => '#',
            'icon' => '<i class="fa-brands fa-wordpress text-[25px] text-blue-600"></i>',
          ],
          [
            'title' => 'Excel Access Granted',
            'subtitle' => 'Manage Excel file permissions for the team.',
            'href' => '#',
            'icon' => '<i class="fa-solid fa-table text-[25px] text-green-600"></i>',
          ],
          [
            'title' => 'PDF Access Granted',
            'subtitle' => 'Manage PDF permissions by granting or restricting access.',
            'href' => '#',
            'icon' => '<i class="fa-solid fa-file-pdf text-[25px] text-red-600"></i>',
          ],
        ];
      @endphp

      @foreach($items as $idx => $item)
  <details class="group border-b border-slate-200 last:border-0">
    {{-- Row header --}}
    <summary class="flex cursor-pointer items-center justify-between bg-white p-4 list-none">
      <div class="flex items-center gap-4">
        <div class="w-8 h-8 flex items-center justify-center">
          {!! $item['icon'] !!}
        </div>
        <div>
          <div class="text-slate-700 font-medium">{{ $item['title'] }}</div>
          <div class="text-sm text-slate-700">{{ $item['subtitle'] }}</div>
        </div>
      </div>

      {{-- chevron --}}
      <svg xmlns="http://www.w3.org/2000/svg"
           class="h-5 w-5 text-slate-700 transition-transform duration-200 group-open:rotate-90"
           viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd"
              d="M7.21 4.21a.75.75 0 011.06 0L13.29 9.5a.75.75 0 010 1.06l-5.02 5.29a.75.75 0 11-1.1-1.02L11.6 10 7.21 5.23a.75.75 0 010-1.02z"
              clip-rule="evenodd" />
      </svg>
    </summary>

    {{-- Dropdown content: API key form --}}
    <div class="bg-white border-t border-slate-200 px-4 py-4">
      <form method="POST" action="#" class="space-y-3">
        @csrf
        <input type="hidden" name="provider" value="{{ $item['title'] }}">

        <label class="block text-sm font-medium text-slate-700 mb-1">
          API Key for <span class="font-semibold">{{ $item['title'] }}</span>
        </label>

        <div class="relative max-w-xl">
          {{-- password-type by default; user can toggle/ copy --}}
          <input
            id="api-key-{{ $idx }}"
            name="api_key"
            type="password"
            placeholder="Paste your API key…"
            autocomplete="off"
            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 pr-28 text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-400"
          />

          <div class="absolute right-1 top-1.5 flex gap-1">
            <button type="button"
                    class="rounded-md px-2 py-1 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100"
                    data-toggle-eye
                    data-target="api-key-{{ $idx }}">
              Show
            </button>
            <button type="button"
                    class="rounded-md px-2 py-1 text-xs border border-slate-300 text-slate-700 hover:bg-slate-100"
                    data-copy
                    data-target="api-key-{{ $idx }}">
              Copy
            </button>
          </div>
        </div>

        <div class="flex items-center gap-2 pt-1">
          <button type="submit"
                  class="inline-flex items-center rounded-md bg-sky-600 px-3 py-2 text-sm font-medium text-white hover:bg-sky-700">
            Save Key
          </button>
          <button type="button"
                  class="inline-flex items-center rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                  onclick="this.closest('details').open=false">
            Cancel
          </button>
          <button type="button"
                  class="ml-auto inline-flex items-center rounded-md border border-red-300 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                  onclick="document.getElementById('api-key-{{ $idx }}').value=''">
            Clear
          </button>
        </div>
      </form>
    </div>
  </details>
@endforeach

    </div>
  </div>
</div>
@endsection