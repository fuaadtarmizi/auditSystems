@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Client Dashboard')

@section('content')
<div class="min-h-screen bg-slate-50 py-8">
  <div class="w-full mx-auto px-6">
    <h1 class="text-3xl font-semibold text-slate-900">Notifications</h1>
    <p class="mt-2 text-slate-600">
      Manage your personal notification settings for your team.
    </p>

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
      <!-- Inbox -->
      <div class="w-full px-6 py-5 flex items-center justify-between ">
        <div class="flex items-start gap-4 min-w-0">
          <span class="h-10 w-10 grid place-items-center rounded-full border border-slate-200 bg-slate-50 text-slate-700">
            <!-- inbox icon -->
            <svg viewBox="0 0 24 24" class="h-5 w-5"><path fill="currentColor" d="M19 3H5a2 2 0 0 0-2 2v14h18V5a2 2 0 0 0-2-2m0 12h-4a3 3 0 0 1-6 0H5V5h14z"/></svg>
          </span>
          <div class="min-w-0">
            <div class="text-slate-900 font-medium">Inbox</div>
            <div class="text-slate-600">Receive notifications in the dashboard.</div>
          </div>
        </div>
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
        <NotificationSwitch id="notif-inbox" />
      </div>

      <div class="h-px bg-slate-200"></div>

      <!-- Email -->
      <div class="px-6 py-5 flex items-start justify-between ">
        <div class="flex items-start gap-4 min-w-0">
          <span class="h-10 w-10 grid place-items-center rounded-full border border-slate-200 bg-slate-50 text-slate-700">
            <!-- email icon -->
            <svg viewBox="0 0 24 24" class="h-5 w-5"><path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12h20V6a2 2 0 0 0-2-2m0 4l-8 5L4 8V6l8 5l8-5z"/></svg>
          </span>
          <div class="min-w-0">
            <div class="text-slate-900 font-medium">Email</div>
            <div class="text-slate-600 truncate">fuaadtarmizi@gmail.com</div>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <button class=''>
            <svg width="25" height="25" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.07095 0.650238C6.67391 0.650238 6.32977 0.925096 6.24198 1.31231L6.0039 2.36247C5.6249 2.47269 5.26335 2.62363 4.92436 2.81013L4.01335 2.23585C3.67748 2.02413 3.23978 2.07312 2.95903 2.35386L2.35294 2.95996C2.0722 3.2407 2.0232 3.6784 2.23493 4.01427L2.80942 4.92561C2.62307 5.2645 2.47227 5.62594 2.36216 6.00481L1.31209 6.24287C0.924883 6.33065 0.650024 6.6748 0.650024 7.07183V7.92897C0.650024 8.32601 0.924883 8.67015 1.31209 8.75794L2.36228 8.99603C2.47246 9.375 2.62335 9.73652 2.80979 10.0755L2.2354 10.9867C2.02367 11.3225 2.07267 11.7602 2.35341 12.041L2.95951 12.6471C3.24025 12.9278 3.67795 12.9768 4.01382 12.7651L4.92506 12.1907C5.26384 12.377 5.62516 12.5278 6.0039 12.6379L6.24198 13.6881C6.32977 14.0753 6.67391 14.3502 7.07095 14.3502H7.92809C8.32512 14.3502 8.66927 14.0753 8.75705 13.6881L8.99505 12.6383C9.37411 12.5282 9.73573 12.3773 10.0748 12.1909L10.986 12.7653C11.3218 12.977 11.7595 12.928 12.0403 12.6473L12.6464 12.0412C12.9271 11.7604 12.9761 11.3227 12.7644 10.9869L12.1902 10.076C12.3768 9.73688 12.5278 9.37515 12.638 8.99596L13.6879 8.75794C14.0751 8.67015 14.35 8.32601 14.35 7.92897V7.07183C14.35 6.6748 14.0751 6.33065 13.6879 6.24287L12.6381 6.00488C12.528 5.62578 12.3771 5.26414 12.1906 4.92507L12.7648 4.01407C12.9766 3.6782 12.9276 3.2405 12.6468 2.95975L12.0407 2.35366C11.76 2.07292 11.3223 2.02392 10.9864 2.23565L10.0755 2.80989C9.73622 2.62328 9.37437 2.47229 8.99505 2.36209L8.75705 1.31231C8.66927 0.925096 8.32512 0.650238 7.92809 0.650238H7.07095ZM4.92053 3.81251C5.44724 3.44339 6.05665 3.18424 6.71543 3.06839L7.07095 1.50024H7.92809L8.28355 3.06816C8.94267 3.18387 9.5524 3.44302 10.0794 3.81224L11.4397 2.9547L12.0458 3.56079L11.1882 4.92117C11.5573 5.44798 11.8164 6.0575 11.9321 6.71638L13.5 7.07183V7.92897L11.932 8.28444C11.8162 8.94342 11.557 9.55301 11.1878 10.0798L12.0453 11.4402L11.4392 12.0462L10.0787 11.1886C9.55192 11.5576 8.94241 11.8166 8.28355 11.9323L7.92809 13.5002H7.07095L6.71543 11.932C6.0569 11.8162 5.44772 11.5572 4.92116 11.1883L3.56055 12.046L2.95445 11.4399L3.81213 10.0794C3.4431 9.55266 3.18403 8.94326 3.06825 8.2845L1.50002 7.92897V7.07183L3.06818 6.71632C3.18388 6.05765 3.44283 5.44833 3.81171 4.92165L2.95398 3.561L3.56008 2.95491L4.92053 3.81251ZM9.02496 7.50008C9.02496 8.34226 8.34223 9.02499 7.50005 9.02499C6.65786 9.02499 5.97513 8.34226 5.97513 7.50008C5.97513 6.65789 6.65786 5.97516 7.50005 5.97516C8.34223 5.97516 9.02496 6.65789 9.02496 7.50008ZM9.92496 7.50008C9.92496 8.83932 8.83929 9.92499 7.50005 9.92499C6.1608 9.92499 5.07513 8.83932 5.07513 7.50008C5.07513 6.16084 6.1608 5.07516 7.50005 5.07516C8.83929 5.07516 9.92496 6.16084 9.92496 7.50008Z" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
          <button>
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
          <NotificationSwitch id="notif-email" />
        </div>
      </div>

      <div class="h-px bg-slate-200"></div>

      <!-- Phone -->
      <div class="px-6 py-5 flex items-start justify-between">
        <div class="flex items-start gap-4 min-w-0">
          <span class="h-10 w-10 grid place-items-center rounded-full border border-slate-200 bg-slate-50 text-slate-700">
            <!-- phone icon -->
            <svg viewBox="0 0 24 24" class="h-5 w-5"><path fill="currentColor" d="M20 15.5c-1.3 0-2.6-.2-3.8-.6a1 1 0 0 0-1 .2l-2 2a15 15 0 0 1-6.7-6.7l2-2a1 1 0 0 0 .2-1C8.7 6.6 8.5 5.3 8.5 4A1 1 0 0 0 7.5 3h-4A1 1 0 0 0 2.5 4A17.5 17.5 0 0 0 20 21.5a1 1 0 0 0 1-1v-4a1 1 0 0 0-1-1"/></svg>
          </span>
          <div class="min-w-0">
            <div class="text-slate-900 font-medium">Phone</div>
            <div class="text-slate-600">
              <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-xs text-slate-600 select-none mr-2">🇲🇾</span>
              +60143496015
            </div>
          </div>
        </div>

      
        <div class="flex items-center gap-3">
          <button class=''>
            <svg width="25" height="25" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.07095 0.650238C6.67391 0.650238 6.32977 0.925096 6.24198 1.31231L6.0039 2.36247C5.6249 2.47269 5.26335 2.62363 4.92436 2.81013L4.01335 2.23585C3.67748 2.02413 3.23978 2.07312 2.95903 2.35386L2.35294 2.95996C2.0722 3.2407 2.0232 3.6784 2.23493 4.01427L2.80942 4.92561C2.62307 5.2645 2.47227 5.62594 2.36216 6.00481L1.31209 6.24287C0.924883 6.33065 0.650024 6.6748 0.650024 7.07183V7.92897C0.650024 8.32601 0.924883 8.67015 1.31209 8.75794L2.36228 8.99603C2.47246 9.375 2.62335 9.73652 2.80979 10.0755L2.2354 10.9867C2.02367 11.3225 2.07267 11.7602 2.35341 12.041L2.95951 12.6471C3.24025 12.9278 3.67795 12.9768 4.01382 12.7651L4.92506 12.1907C5.26384 12.377 5.62516 12.5278 6.0039 12.6379L6.24198 13.6881C6.32977 14.0753 6.67391 14.3502 7.07095 14.3502H7.92809C8.32512 14.3502 8.66927 14.0753 8.75705 13.6881L8.99505 12.6383C9.37411 12.5282 9.73573 12.3773 10.0748 12.1909L10.986 12.7653C11.3218 12.977 11.7595 12.928 12.0403 12.6473L12.6464 12.0412C12.9271 11.7604 12.9761 11.3227 12.7644 10.9869L12.1902 10.076C12.3768 9.73688 12.5278 9.37515 12.638 8.99596L13.6879 8.75794C14.0751 8.67015 14.35 8.32601 14.35 7.92897V7.07183C14.35 6.6748 14.0751 6.33065 13.6879 6.24287L12.6381 6.00488C12.528 5.62578 12.3771 5.26414 12.1906 4.92507L12.7648 4.01407C12.9766 3.6782 12.9276 3.2405 12.6468 2.95975L12.0407 2.35366C11.76 2.07292 11.3223 2.02392 10.9864 2.23565L10.0755 2.80989C9.73622 2.62328 9.37437 2.47229 8.99505 2.36209L8.75705 1.31231C8.66927 0.925096 8.32512 0.650238 7.92809 0.650238H7.07095ZM4.92053 3.81251C5.44724 3.44339 6.05665 3.18424 6.71543 3.06839L7.07095 1.50024H7.92809L8.28355 3.06816C8.94267 3.18387 9.5524 3.44302 10.0794 3.81224L11.4397 2.9547L12.0458 3.56079L11.1882 4.92117C11.5573 5.44798 11.8164 6.0575 11.9321 6.71638L13.5 7.07183V7.92897L11.932 8.28444C11.8162 8.94342 11.557 9.55301 11.1878 10.0798L12.0453 11.4402L11.4392 12.0462L10.0787 11.1886C9.55192 11.5576 8.94241 11.8166 8.28355 11.9323L7.92809 13.5002H7.07095L6.71543 11.932C6.0569 11.8162 5.44772 11.5572 4.92116 11.1883L3.56055 12.046L2.95445 11.4399L3.81213 10.0794C3.4431 9.55266 3.18403 8.94326 3.06825 8.2845L1.50002 7.92897V7.07183L3.06818 6.71632C3.18388 6.05765 3.44283 5.44833 3.81171 4.92165L2.95398 3.561L3.56008 2.95491L4.92053 3.81251ZM9.02496 7.50008C9.02496 8.34226 8.34223 9.02499 7.50005 9.02499C6.65786 9.02499 5.97513 8.34226 5.97513 7.50008C5.97513 6.65789 6.65786 5.97516 7.50005 5.97516C8.34223 5.97516 9.02496 6.65789 9.02496 7.50008ZM9.92496 7.50008C9.92496 8.83932 8.83929 9.92499 7.50005 9.92499C6.1608 9.92499 5.07513 8.83932 5.07513 7.50008C5.07513 6.16084 6.1608 5.07516 7.50005 5.07516C8.83929 5.07516 9.92496 6.16084 9.92496 7.50008Z" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
          <button>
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
    </div>
  </div>
</div>

{{-- --- reusable toggle (SR-only input + styled track/knob) --- --}}
@push('components')
  <template id="switch-template">
    <label class="relative inline-flex cursor-pointer select-none">
      <input type="checkbox" class="peer sr-only">
      <span class="h-6 w-11 rounded-full bg-slate-300 peer-checked:bg-blue-600 transition-colors"></span>
      <span class="pointer-events-none absolute top-1 left-1 h-4 w-4 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5"></span>
    </label>
  </template>
@endpush

{{-- tiny styles for settings gear --}}
<style>
  .settings-btn{ @apply rounded-md border border-slate-200 p-2 text-slate-600 hover:bg-slate-50; }
</style>

{{-- behavior: mount switches + save state to localStorage --}}
<script>
(function(){
  const SWITCH_TPL = document.getElementById('switch-template').content;
  // hydrate <NotificationSwitch id="..."/>
  document.querySelectorAll('NotificationSwitch').forEach(host => {
    const id = host.getAttribute('id') || `sw-${Math.random().toString(36).slice(2)}`;
    const node = SWITCH_TPL.cloneNode(true);
    const input = node.querySelector('input');
    input.id = id;
    // restore saved state
    const saved = localStorage.getItem('notif:' + id);
    if (saved !== null) input.checked = saved === '1';
    input.addEventListener('change', () => {
      localStorage.setItem('notif:' + id, input.checked ? '1' : '0');
    });
    host.replaceWith(node);
  });

  // (Optional) open settings mock
  document.querySelectorAll('.settings-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      alert('Open settings for: ' + btn.dataset.open);
    });
  });
})();
</script>
@endsection
