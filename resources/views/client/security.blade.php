@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Settings / Global configuration settings')


@section('content')
<div class="min-h-screen bg-slate-50 py-8">
  <div class="w-full mx-auto px-6">
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
      <!-- Header -->
      <div class="p-6">
        <h2 class="text-2xl font-semibold text-slate-900">Two-Factor Authentication Enforcement</h2>
        <p class="mt-2 text-slate-700">
          Require two-factor authentication (2FA) for members of your team. Team members who do not
          have 2FA will not be able access your team, but will remain a member. Visit the
          <a href="#" class="text-blue-600 hover:underline">team members page</a> to view the 2FA status of each member.
        </p>
        <div class="mt-5 flex items-center gap-3">
          <label class="relative inline-flex items-center cursor-pointer">
            <input id="enforce2fa" type="checkbox" class="peer sr-only" />
            <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors duration-200 peer-checked:bg-blue-600"></span>
            <span class="pointer-events-none absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow transition-transform duration-200 peer-checked:translate-x-5"></span>
          </label>
          <span id="enforce2faLabel" class="text-slate-500">Disabled</span>
        </div>
      </div>

      <div class="h-px bg-slate-200"></div>

      <!-- Info box -->
      <div class="px-6 py-5">
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-slate-700">
          <div class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full border border-slate-300 text-slate-500">
              i
            </span>
            <p class="text-sm leading-6">
              To prevent workflow disruptions, configure two-factor authentication on all user-managed
              accounts prior to enforcement. Any CI/CD pipeline tokens associated with users who do not
              have two-factor authentication enabled will cease to work.
            </p>
          </div>
        </div>
      </div>

      <div class="h-px bg-slate-200"></div>

      <!-- Footer -->
      <div class="px-6 py-4 flex items-center justify-between">
        <a href="#" class="text-slate-700 hover:text-slate-900 text-sm inline-flex items-center gap-1">
          Learn more about Two-Factor Authentication enforcement
          <span aria-hidden="true">↗</span>
        </a>

        <button id="saveBtn"
                class="rounded-md bg-slate-900 text-white px-4 py-2 text-sm font-medium hover:bg-black disabled:opacity-40 disabled:cursor-not-allowed">
          Save
        </button>
      </div>
    </div>

  </div>
</div>

<script>
(() => {
  const KEY = 'ui:enforce2fa';
  const input = document.getElementById('enforce2fa');
  const label = document.getElementById('enforce2faLabel');
  const save  = document.getElementById('saveBtn');

  // restore
  const saved = localStorage.getItem(KEY);
  if (saved !== null) input.checked = saved === '1';
  label.textContent = input.checked ? 'Enabled' : 'Disabled';

  // mark dirty on change
  input.addEventListener('change', () => {
    label.textContent = input.checked ? 'Enabled' : 'Disabled';
    save.disabled = false;
  });

  // pretend save
  save.addEventListener('click', () => {
    localStorage.setItem(KEY, input.checked ? '1' : '0');
    save.disabled = true;

    // tiny confirmation flash
    save.textContent = 'Saved';
    setTimeout(() => (save.textContent = 'Save'), 900);
  });

  // initial state
  save.disabled = true;
})();
</script>

@endsection
