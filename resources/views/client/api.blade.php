@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/adminLayout')
@section('title', 'Admin')

@section('content')
<div class="min-h-screen  text-slate-100">
  <div class="w-full mx-auto px-6 py-10">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-semibold tracking-tight">API Keys</h1>
        <p class="text-slate-400 mt-1">Connect to powerful AI models from any app, anywhere.</p>
      </div>
      <button id="btnOpenNew" class="rounded-md shadow-md bg-cyan-600 hover:bg-cyan-500 text-white px-4 py-2 text-sm font-medium transition">
        Create Key
      </button>
    </div>

    <!-- Card -->
    <div class="mt-6 rounded-xl border bg-gray-100 border-gray/10">
      <div id="emptyState" class="py-20 text-center hidden">
        <div class="mx-auto h-10 w-10 rounded-lg bg-white/10 grid place-items-center">
          <svg class="h-5 w-5 opacity-80" viewBox="0 0 24 24" fill="none">
            <path d="M12 2L3 7v10l9 5 9-5V7l-9-5Z" stroke="currentColor" stroke-width="1.5"/>
            <path d="M12 11v6" stroke="currentColor" stroke-width="1.5" />
            <circle cx="12" cy="8" r="1" fill="currentColor"/>
          </svg>
        </div>
        <h3 class="mt-4 text-lg font-medium">No Keys Created</h3>
        <p class="text-slate-400 mt-1">Create a new API key to get started.</p>
        <button class="mt-6 text-white rounded-md bg-cyan-600 hover:bg-cyan-500 px-4 py-2 text-sm font-medium transition"
          id="btnOpenNew_empty">
          Create Key
        </button>
      </div>

      <div id="listWrap" class="divide-y divide-white/10">
        <!-- rows injected here -->
      </div>
    </div>
  </div>

  <!-- NEW KEY MODAL -->
  <div id="modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/60"></div>

    <div class="relative mx-auto mt-24 w-[560px] max-w-[92vw] rounded-xl border border-white/10 bg-slate-100 shadow-xl">
      <!-- step 1 -->
      <div id="step1" class="p-6 ">
        <h2 class="text-2xl text-slate-600 font-semibold">New API Key</h2>
        <p class="text-slate-700 mt-1">Enter a unique name for your API key to differentiate it from other API keys.</p>

        <label class="block mt-5 text-sm text-slate-600">Key name</label>
        <input id="keyName" type="text"
               class="mt-2 w-full rounded-md bg-white/5 border border-white/10 px-3 py-2 text-slate-700 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-white/20"
               placeholder="Acme's Test Key" />

        <div class="mt-6 flex items-center justify-end gap-3">
          <button class="px-4 py-2 text-sm rounded-md border border-gray-100 text-slate-700 "
                  data-close>Cancel</button>
          <button id="btnCreate" class="px-4 py-2 text-sm rounded-md bg-cyan-600 text-white font-medium hover:bg-cyan-500">
            Create Key
          </button>
        </div>
      </div>

      <!-- step 2 -->
      <div id="step2" class="p-6 hidden">
        <h2 class="text-2xl font-semibold">Save Your Key</h2>
        <p class="text-slate-600 mt-1">
          Save this key securely—<span class="italic">it won't be shown again</span>.
          Keep it safe, as anyone with access can make requests on your behalf.
        </p>

        <div class="mt-6 flex items-center gap-3 rounded-lg bg-white/5 border border-white/10 px-3 py-3">
          <span class="text-xs px-2 py-1 rounded bg-white/10 border border-white/10 text-slate-700">AI_GATEWAY_API_KEY</span>
          <div class="flex-1 overflow-x-auto">
            <code id="generatedKey" class="text-sm text-black"></code>
          </div>
          <button id="btnCopy" class="shrink-0 rounded-md bg-cyan-600 px-2.5 py-1.5 border border-gray-100 text-black text-sm">
            Copy
          </button>
        </div>

        <div class="mt-6 flex items-center justify-end">
          <button class="px-4 py-2 text-sm rounded-md bg-white text-black font-medium hover:bg-zinc-200" id="btnDone">
            Done
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- tiny menu template --}}
<template id="rowTemplate">
  <div class="px-5 py-4 flex items-center justify-between">
    <div class="min-w-0">
      <div class="flex items-center gap-2">
        <div class="font-medium truncate text-slate-600" data-name></div>
        <span class="ml-1 text-black inline-flex text-[11px] px-1.5 py-0.5 rounded bg-white/10 border border-white/10" data-suffix></span>
      </div>
      <div class="mt-1 text-sm text-slate-500" data-meta></div>
    </div>

    <div class="flex items-center gap-3">
      <span class="inline-flex items-center gap-1 text-xs text-slate-400">
        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400 shadow-[0_0_8px_2px] shadow-emerald-400/30"></span>
        Active
      </span>

      <div class="relative">
        <button class="rounded-md border border-gray-100 px-2 py-1 text-sm text-slate-700" data-menu-btn>⋯</button>
        <div class="absolute right-0 mt-1 hidden min-w-[160px] rounded-md border border-white/10 bg-red-300 shadow-lg" data-menu>
          <button class="w-full text-left px-3 py-2 text-sm bg-red-300" data-delete>Delete</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
(() => {
  const modal    = document.getElementById('modal');
  const step1    = document.getElementById('step1');
  const step2    = document.getElementById('step2');
  const keyName  = document.getElementById('keyName');
  const btnOpen1 = document.getElementById('btnOpenNew');
  const btnOpen2 = document.getElementById('btnOpenNew_empty');
  const btnCreate= document.getElementById('btnCreate');
  const btnDone  = document.getElementById('btnDone');
  const btnCopy  = document.getElementById('btnCopy');
  const genOut   = document.getElementById('generatedKey');
  const listWrap = document.getElementById('listWrap');
  const empty    = document.getElementById('emptyState');

  // --- storage helpers ---
  const STORAGE_KEY = 'demo.api.keys.v1';
  const loadKeys = () => JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
  const saveKeys = arr => localStorage.setItem(STORAGE_KEY, JSON.stringify(arr));

  // --- render list ---
  function render() {
    const data = loadKeys();
    listWrap.innerHTML = '';
    if (!data.length) {
      empty.classList.remove('hidden');
      return;
    }
    empty.classList.add('hidden');

    data.forEach(k => {
      const tpl = document.getElementById('rowTemplate').content.cloneNode(true);
      tpl.querySelector('[data-name]').textContent = k.name;
      tpl.querySelector('[data-suffix]').textContent = '…' + k.token.slice(-6);
      tpl.querySelector('[data-meta]').textContent =
        `Last used ${timeAgo(k.lastUsedAt)} • Created ${timeAgo(k.createdAt)}`;

      const menuBtn = tpl.querySelector('[data-menu-btn]');
      const menu    = tpl.querySelector('[data-menu]');
      const delBtn  = tpl.querySelector('[data-delete]');

      menuBtn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
      });
      document.addEventListener('click', (e) => {
        if (!menu.contains(e.target) && e.target !== menuBtn) menu.classList.add('hidden');
      });

      delBtn.addEventListener('click', () => {
        const arr = loadKeys().filter(x => x.id !== k.id);
        saveKeys(arr);
        render();
      });

      listWrap.appendChild(tpl);
    });
  }

  // --- open/close modal ---
  const openModal = () => {
    keyName.value = '';
    genOut.textContent = '';
    step1.classList.remove('hidden'); step2.classList.add('hidden');
    modal.classList.remove('hidden');
    setTimeout(() => keyName.focus(), 50);
  };
  const closeModal = () => { modal.classList.add('hidden'); };

  document.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', closeModal));
  btnOpen1?.addEventListener('click', openModal);
  btnOpen2?.addEventListener('click', openModal);

  // --- create key flow ---
  let pendingKey = null;

  btnCreate.addEventListener('click', () => {
    const name = keyName.value.trim() || 'Untitled Key';
    pendingKey = {
      id: cryptoRandom(12),
      name,
      token: generateDummyKey(),
      createdAt: Date.now(),
      lastUsedAt: Date.now()
    };
    genOut.textContent = pendingKey.token;
    step1.classList.add('hidden'); step2.classList.remove('hidden');
  });

  btnCopy.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(genOut.textContent);
      btnCopy.textContent = 'Copied';
      setTimeout(() => (btnCopy.textContent = 'Copy'), 1200);
    } catch {}
  });

  btnDone.addEventListener('click', () => {
    if (!pendingKey) return;
    const arr = loadKeys();
    arr.unshift(pendingKey);
    saveKeys(arr);
    pendingKey = null;
    closeModal();
    render();
  });

  // --- utils ---
  function generateDummyKey() {
    // vck_ + 48 chars A-Z a-z 0-9
    const alpha = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    let body = '';
    const bytes = crypto.getRandomValues(new Uint8Array(48));
    bytes.forEach(b => body += alpha[b % alpha.length]);
    return 'vck_' + body;
    // Example: vck_0X6pg29VvqJnPCX9bIEvzeWiMTprrrZgQoG72lY...
  }

  function cryptoRandom(len){
    const alpha = 'abcdefghijklmnopqrstuvwxyz0123456789';
    let s=''; const bytes = crypto.getRandomValues(new Uint8Array(len));
    bytes.forEach(b => s += alpha[b % alpha.length]);
    return s;
  }

  function timeAgo(ts) {
    const s = Math.floor((Date.now() - ts) / 1000);
    if (s < 60) return 'less than a minute ago';
    const m = Math.floor(s/60); if (m < 60) return m + ' minute' + (m>1?'s':'') + ' ago';
    const h = Math.floor(m/60); if (h < 24) return h + ' hour' + (h>1?'s':'') + ' ago';
    const d = Math.floor(h/24); return d + ' day' + (d>1?'s':'') + ' ago';
  }

  // init
  render();
})();
</script>
@endsection
