@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Client Dashboard')

@section('content')
  <div class="min-h-screen bg-slate-50 py-8">
    <div class="w-full mx-auto px-6">
      <h1 class="text-3xl font-semibold text-slate-900">Trigger Settings</h1>
      <p class="mt-2 text-slate-600">
        Setup and edit reminder settings and preferences.
      </p>

      <div class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <!-- Receiver Tab -->
        <div class="p-6 bg-white rounded-lg shadow-md">
          <!-- Title -->
          <h2 class="text-lg font-bold mb-2">Receivers’ Settings</h2>
          <p class="text-md font-semibold mb-2 flex items-center pt-2">Set Receiver Profile</p>

          <!-- Table -->
          <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg">
              <thead class="bg-gray-100">
                <tr>
                  <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Name</th>
                  <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Role</th>
                  <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Channel</th>
                  <th class="px-4 py-2 text-center text-sm font-medium text-gray-600">Set as Default</th>
                  <th class="px-4 py-2 text-center text-sm font-medium text-gray-600">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <tr>
                  <td class="px-4 py-2">Ali Imran</td>
                  <td class="px-4 py-2">Tax Manager</td>
                  <td class="px-4 py-2 flex flex-col space-y-1">
                    <span class="flex items-center space-x-2">
                      <div>
                        <i class="text-[25px] text-black fa-regular fa-envelope"></i>
                      </div>
                      <span>alimran@company.com</span>
                    </span>
                    <span class="flex items-center space-x-2">
                      <div>
                        <i class="text-[25px] text-black fa-brands fa-whatsapp"></i>
                      </div>
                      <span>012-345 6789</span>
                    </span>
                  </td>
                  <td class="px-4 py-2 text-center">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input type="checkbox" class="sr-only peer" />
                      <span class="h-6 w-11 rounded-full bg-gray-300 peer-checked:bg-blue-600 transition-colors"></span>
                      <span
                        class="absolute left-1 top-1 h-4 w-4 bg-white rounded-full shadow peer-checked:translate-x-5 transition-transform"></span>
                    </label>
                  </td>
                  <td class="px-4 py-2 text-center space-x-2">
                    <button class="text-blue-500 hover:text-blue-700">
                      <i class="fas fa-edit"></i>
                    </button>
                    <button class="text-red-500 hover:text-red-700">
                      <i class="fas fa-trash"></i>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Add Receiver Profile Section -->
          <div x-data="{ showForm: false, ccFields: [] }" class="mt-6">

            <!-- Add Receiver Profile Header -->
            <h3 class="text-md font-semibold mb-2 flex items-center pt-2 text-gray-500">
              Add Receiver Profile
              <span class="ml-2 text-gray-400 cursor-pointer" @click="showForm = !showForm">
                <i class="fas fa-circle-plus"></i>
              </span>
            </h3>

            <!-- Receiver Form (hidden until clicked) -->
            <div x-show="showForm" class="space-y-4 border rounded-md p-4 bg-gray-50">

              <!-- Name -->
              <div>
                <label class="block text-sm font-medium text-slate-700">Name</label>
                <input type="text" placeholder="Name"
                  class="mt-1 w-full block rounded-md border border-slate-300 px-3 py-2 focus:ring focus:ring-blue-200">
              </div>

              <!-- Role -->
              <div>
                <label class="block text-sm font-medium text-slate-700">Role</label>
                <input type="text" placeholder="Role"
                  class="mt-1 w-full block rounded-md border border-slate-300 px-3 py-2 focus:ring focus:ring-blue-200">
              </div>

              <!-- Email + WhatsApp side by side -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-slate-700">Email</label>
                  <input type="email" placeholder="Email Address"
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:ring focus:ring-blue-200">
                </div>
                <div>
                  <label class="block text-sm font-medium text-slate-700">WhatsApp</label>
                  <input type="text" placeholder="WhatsApp No."
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:ring focus:ring-blue-200">
                </div>
              </div>

              <div x-data="{ ccFields: [] }" class="space-y-2">
                <!-- CC button -->
                <button type="button" @click="if(ccFields.length < 3) ccFields.push('')" :disabled="ccFields.length >= 3"
                  class="text-blue-600 text-sm flex items-center gap-1 hover:underline disabled:text-gray-400 disabled:cursor-not-allowed">
                  <i class="fa-solid fa-circle-plus"></i> Add CC
                </button>

                <!-- Dynamic CC inputs -->
                <template x-for="(cc, index) in ccFields" :key="index">
                  <div class="flex items-center gap-2 mt-2">
                    <input type="email" x-model="ccFields[index]" placeholder="CC Email"
                      class="block w-50 rounded-md border border-slate-300 px-3 py-2 focus:ring focus:ring-blue-200">

                    <!-- Remove button -->
                    <button type="button" @click="ccFields.splice(index, 1)" class="text-red-500 hover:text-red-700">
                      <i class="fa-solid fa-circle-xmark"></i>
                    </button>
                  </div>
                </template>
              </div>

              <!-- Set as Default toggle -->
              <div class="flex items-center justify-between gap-3">
                <!-- Left side: label + toggle -->
                <div class="flex items-center gap-3">
                  <label class="text-sm font-medium text-slate-700">Set as Default</label>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" />
                    <span class="h-6 w-11 rounded-full bg-gray-300 peer-checked:bg-blue-600 transition-colors"></span>
                    <span
                      class="absolute left-1 top-1 h-4 w-4 bg-white rounded-full shadow peer-checked:translate-x-5 transition-transform"></span>
                  </label>
                </div>

                <!-- Right side: Apply button -->
                <button type="button"
                  class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                  Apply
                </button>
              </div>
            </div>
          </div>
        </div>

      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm"
          x-data="{ channels: { telegram: false, sms: false, push: false, slack: false } }">
          <!-- Header -->
          <div class="p-6 bg-white rounded-lg shadow-md">
            <h2 class="text-lg font-bold mb-2">Channels’ Settings</h2>
            <p class="text-md font-semibold mb-4 flex items-center pt-2">Set Channel Platform</p>

            <!-- Channels List -->
            <div class="space-y-4">
              <!-- Telegram -->
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <i class="fa-regular fa-envelope text-[25px] text-red-500"></i>
                  <span class="text-slate-700 font-medium">Email</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" x-model="channels.telegram" class="sr-only peer" />
                  <span class="h-6 w-11 rounded-full bg-gray-300 peer-checked:bg-blue-600 transition-colors"></span>
                  <span
                    class="absolute left-1 top-1 h-4 w-4 bg-white rounded-full shadow peer-checked:translate-x-5 transition-transform"></span>
                </label>
              </div>

              <!-- SMS -->
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <i class="fa-brands fa-whatsapp text-[30px] text-green-500"></i>
                  <span class="text-slate-700 font-medium">WhatsApp</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" x-model="channels.sms" class="sr-only peer" />
                  <span class="h-6 w-11 rounded-full bg-gray-300 peer-checked:bg-blue-600 transition-colors"></span>
                  <span
                    class="absolute left-1 top-1 h-4 w-4 bg-white rounded-full shadow peer-checked:translate-x-5 transition-transform"></span>
                </label>
              </div>

              <!-- Push Notification -->
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <i class="fa-brands fa-telegram text-[25px] text-blue-500"></i>
                  <span class="text-slate-700 font-medium">Telegram</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" x-model="channels.push" class="sr-only peer" />
                  <span class="h-6 w-11 rounded-full bg-gray-300 peer-checked:bg-blue-600 transition-colors"></span>
                  <span
                    class="absolute left-1 top-1 h-4 w-4 bg-white rounded-full shadow peer-checked:translate-x-5 transition-transform"></span>
                </label>
              </div>
              <!-- Slack -->
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <i class="fa-solid fa-sms text-[22px] text-green-500"></i>
                  <span class="text-slate-700 font-medium">SMS</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" x-model="channels.slack" class="sr-only peer" />
                  <span class="h-6 w-11 rounded-full bg-gray-300 peer-checked:bg-blue-600 transition-colors"></span>
                  <span
                    class="absolute left-1 top-1 h-4 w-4 bg-white rounded-full shadow peer-checked:translate-x-5 transition-transform"></span>
                </label>
              </div>
            </div>

            <!-- Apply button -->
            <div class="mt-6 flex justify-end">
              <button type="button"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                Save Channels
              </button>
            </div>
          </div>
        </div>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm"
          x-data="{ channels: { telegram: false, sms: false, push: false, slack: false } }">
          <!-- Header -->
          <div class="p-6 rounded-lg">
            <h2 class="text-lg font-bold mb-2">Reminder Settings</h2>
            <p class="text-md font-semibold mb-4 flex items-center pt-2">Set Automatic Reminder</p>
            <div x-data="spinPicker()" class="flex items-center gap-3">
            <label class="text-sm font-semibold text-slate-700">Auto reminder without set:</label>
              <div class="inline-flex items-stretch rounded-lg border bg-white shadow-sm">
                <div tabindex="0"
                    @keydown.up.prevent="inc" @keydown.down.prevent="dec"
                    class="relative w-16 h-9 grid place-items-center border-x">
                  <div x-ref="list" @scroll.debounce.50ms="onScroll"
                      class="absolute inset-0 overflow-y-auto no-scrollbar snap-y snap-mandatory text-center">
                    @for($i=1; $i<=100; $i++)
                      <div class="h-9 grid place-items-center snap-center select-none"
                          :class="val === {{ $i }} ? 'text-blue-600 font-semibold' : 'text-slate-700'">
                        {{ $i }}
                      </div>
                    @endfor
                  </div>
                </div>
              </div>
            <input type="hidden" name="auto_reminder" :value="val">
          </div>
          </div>
          
        </div>
      </div>
    </div>
  </div>

  {{-- behavior: mount switches + save state to localStorage --}}
  <script>
    function toggleSection(id) {
      const section = document.getElementById(id);
      section.classList.toggle('hidden');
    }

  </script>

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

@endsection