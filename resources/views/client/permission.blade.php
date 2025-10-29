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

      @foreach($items as $item)
        <a href="{{ $item['href'] }}"
           class="flex items-center justify-between bg-white hover:bg-cyan-100 p-4 border-b border-slate-200 last:border-0">

          <!-- left side: icon + text -->
          <div class="flex items-center gap-4">
            <!-- icon -->
            <div class="w-8 h-8 flex items-center justify-center">
              {!! $item['icon'] !!}
            </div>

            <!-- title + subtitle -->
            <div>
              <div class="text-slate-900 font-medium">{{ $item['title'] }}</div>
              <div class="text-sm text-slate-700">{{ $item['subtitle'] }}</div>
            </div>
          </div>
         
          <div>
            <div class=' w-full flex justify-end'>
              <td class="px-6 py-4 whitespace-nowrap border">
                <div class="flex items-center justify-center">
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="peer sr-only" aria-label="toggle" />
                    <!-- Track -->
                    <span
                      class="h-6 w-11 rounded-full bg-gray-300 transition-colors duration-200
                            peer-checked:bg-blue-600
                            peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500 peer-focus-visible:ring-offset-2">
                    </span>
                    <!-- Knob -->
                    <span
                      class="pointer-events-none absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow
                            transition-transform duration-200 peer-checked:translate-x-5">
                    </span>
                  </label>
                </div>
              </td>
            </div>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</div>
@endsection