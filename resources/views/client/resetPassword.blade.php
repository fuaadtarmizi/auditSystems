@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Settings / Global configuration settings')
@section('content')
<div class="min-h-screen bg-slate-50 py-8">
  <div class="max-w-6xl mx-auto px-6">
    <div class="rounded-lg border border-slate-200 bg-white">
      <div class="p-6 sm:p-8">
        <h1 class="text-2xl font-semibold text-slate-800">Change Your Password</h1>

        <form id="pwForm" class="mt-8 space-y-6" onsubmit="return false;">
          {{-- Row --}}
          <div class="grid grid-cols-12 items-center gap-4">
            <label for="current_password" class="col-span-12 sm:col-span-3 text-slate-800">
              Current Password:
            </label>
            <div class="col-span-12 sm:col-span-6">
              <div class="relative">
                <input id="current_password" type="password" autocomplete="current-password"
                       class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 pr-10 text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-300">
                <button type="button" data-toggle="#current_password"
                        class="absolute inset-y-0 right-2 my-auto h-6 w-6 text-slate-500 hover:text-slate-700"
                        aria-label="Show/Hide current password">
                  <!-- eye -->
                  <svg viewBox="0 0 24 24" class="h-5 w-5 pointer-events-none"><path fill="currentColor" d="M12 5C5 5 2 12 2 12s3 7 10 7 10-7 10-7-3-7-10-7Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z"/></svg>
                </button>
              </div>
              <p id="err_current" class="mt-1 text-sm text-rose-600 hidden">Please enter your current password.</p>
            </div>
          </div>

          {{-- Row --}}
          <div class="grid grid-cols-12 items-center gap-4">
            <label for="new_password" class="col-span-12 sm:col-span-3 text-slate-800">
              New Password:
            </label>
            <div class="col-span-12 sm:col-span-6">
              <div class="relative">
                <input id="new_password" type="password" autocomplete="new-password"
                       class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 pr-10 text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-300">
                <button type="button" data-toggle="#new_password"
                        class="absolute inset-y-0 right-2 my-auto h-6 w-6 text-slate-500 hover:text-slate-700"
                        aria-label="Show/Hide new password">
                  <svg viewBox="0 0 24 24" class="h-5 w-5 pointer-events-none"><path fill="currentColor" d="M12 5C5 5 2 12 2 12s3 7 10 7 10-7 10-7-3-7-10-7Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z"/></svg>
                </button>
              </div>
              <p id="err_new" class="mt-1 text-sm text-rose-600 hidden">
                Minimum 8 characters, include letters & numbers.
              </p>
            </div>
          </div>

          {{-- Row --}}
          <div class="grid grid-cols-12 items-center gap-4">
            <label for="confirm_password" class="col-span-12 sm:col-span-3 text-slate-800">
              Confirm New Password:
            </label>
            <div class="col-span-12 sm:col-span-6">
              <div class="relative">
                <input id="confirm_password" type="password" autocomplete="new-password"
                       class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 pr-10 text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-300">
                <button type="button" data-toggle="#confirm_password"
                        class="absolute inset-y-0 right-2 my-auto h-6 w-6 text-slate-500 hover:text-slate-700"
                        aria-label="Show/Hide confirm password">
                  <svg viewBox="0 0 24 24" class="h-5 w-5 pointer-events-none"><path fill="currentColor" d="M12 5C5 5 2 12 2 12s3 7 10 7 10-7 10-7-3-7-10-7Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z"/></svg>
                </button>
              </div>
              <p id="err_confirm" class="mt-1 text-sm text-rose-600 hidden">Passwords do not match.</p>
            </div>
          </div>

          {{-- Actions --}}
          <div class="grid grid-cols-12">
            <div class="col-span-12 sm:col-span-3"></div>
            <div class="col-span-12 sm:col-span-6">
              <button id="btnSave" type="submit"
                      class="inline-flex items-center gap-2 rounded-md bg-[#09ab92] px-5 py-2 text-white font-medium shadow-sm hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed">
                Save
              </button>
              <span id="savedMsg" class="ml-3 text-sm text-emerald-600 hidden">Password updated (demo).</span>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

{{-- tiny JS for show/hide + simple validation --}}
<script>
  // Toggle visibility
  document.querySelectorAll('[data-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = document.querySelector(btn.getAttribute('data-toggle'));
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      // Optional: swap icon (left as same eye to keep it minimal)
    });
  });

  const $ = (id) => document.getElementById(id);

  const current = $('current_password');
  const next    = $('new_password');
  const confirm = $('confirm_password');
  const saveBtn = $('btnSave');
  const saved   = $('savedMsg');

  function validNew(pw) {
    // 8+ chars, letters & numbers
    return /^(?=.*[A-Za-z])(?=.*\d).{8,}$/.test(pw);
  }

  function validate() {
    // show / hide messages
    $('err_current').classList.toggle('hidden', current.value.trim().length > 0);
    $('err_new').classList.toggle('hidden', validNew(next.value));
    $('err_confirm').classList.toggle('hidden', next.value === confirm.value && confirm.value.length > 0);

    // enable save
    saveBtn.disabled = !(
      current.value.trim().length > 0 &&
      validNew(next.value) &&
      next.value === confirm.value
    );
  }

  [current, next, confirm].forEach(el => el.addEventListener('input', validate));
  validate();

  // Demo submit
  document.getElementById('pwForm').addEventListener('submit', () => {
    validate();
    if (saveBtn.disabled) return;

    // Simulate success
    saved.classList.remove('hidden');
    setTimeout(() => saved.classList.add('hidden'), 1800);

    // Clear fields (optional)
    current.value = ''; next.value = ''; confirm.value = '';
    validate();
  });
</script>
@endsection
