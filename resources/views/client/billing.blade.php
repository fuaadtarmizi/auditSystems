@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Settings / Global configuration settings')

@section('content')
<div class="w-full h-screen mx-auto p-6">
  <div class=''>
  <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between p-6">
      <h2 class="text-2xl font-semibold text-slate-900">Pro Plan</h2>

      <div class="flex items-center gap-3">
        <span class="text-sm text-slate-500">September 4, 2025 – October 4, 2025</span>
        <div class="flex gap-2">
          <button class="btn-soft">Invoices</button>
          <button class="btn-soft">Usage</button>
        </div>
      </div>
    </div>
    {{-- Body --}}
    <div class="px-6 pb-6 space-y-3">
      {{-- Usage total --}}
      <div class="rounded-xl border border-slate-200 bg-white">
        <div class="flex items-center gap-3 p-4">
          <span class="icon-pill">
            {{-- coin icon --}}
            <svg viewBox="0 0 24 24" class="h-5 w-5 text-slate-700"><path fill="currentColor" d="M12 2C7.03 2 3 4.24 3 7s4.03 5 9 5s9-2.24 9-5s-4.03-5-9-5m0 8c-4.42 0-8-1.79-8-4s3.58-4 8-4s8 1.79 8 4s-3.58 4-8 4m0 2c-4.97 0-9 2.24-9 5v2h2v-2c0-1.78 3.58-3 7-3s7 1.22 7 3v2h2v-2c0-2.76-4.03-5-9-5Z"/></svg>
          </span>
          <div class="text-slate-900 font-medium">$0.00</div>
        </div>
      </div>

      {{-- Upcoming invoice --}}
      <div class="rounded-xl border border-slate-200 bg-white">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between p-4">
          <div class="flex items-center gap-3">
            <span class="icon-pill">
              {{-- doc icon --}}
              <svg viewBox="0 0 24 24" class="h-5 w-5 text-slate-700"><path fill="currentColor" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Zm0 2.5L18.5 9H14ZM8 13h8v2H8Zm0 4h6v2H8Z"/></svg>
            </span>
            <div>
              <div class="text-slate-700">Upcoming Invoice</div>
              <div class="text-slate-900 font-medium">$20.00</div>
            </div>
          </div>

          <div class="text-sm text-slate-500 md:order-none order-3">
            Including seats, add-ons, and on-demand usage
          </div>

          <div>
            <button class="btn-soft">View Upcoming Invoice</button>
          </div>
        </div>
      </div>

      {{-- Promo band with rings --}}
      <div class="relative overflow-hidden rounded-xl border border-slate-200 bg-gradient-to-b from-sky-50 to-white">
        <div class="rings pointer-events-none absolute inset-0 opacity-70"></div>

        <div class="px-6 py-12 text-center relative">
          <h3 class="text-lg text-slate-900 font-medium">
            Switch to the new
            <span class="inline-flex items-center rounded-full bg-blue-600 px-2 py-0.5 text-white text-xs font-semibold mx-1">Pro</span>
            plan today
          </h3>
          <p class="mt-2 text-slate-600">
            Get early access to a credit-based usage model, additional add-ons, and free viewer seats.
          </p>
          <a href="#" class="mt-2 inline-block text-sm text-blue-600 hover:underline">
            Learn more about the new pricing model
            <svg class="inline h-3 w-3 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="m19 12l-7 7v-4H5v-6h7V5z"/></svg>
          </a>

          <div class="mt-6">
            <button class="btn-cta">Review &amp; Switch</button>
          </div>
        </div>
      </div>

    </div>
    <div class="border-t border-slate-200 px-6 py-4 flex items-center justify-between">
      <button class="btn-soft">Downgrade</button>

      <div class="flex items-center gap-3">
        <span class="text-slate-500">Custom needs?</span>
        <button class="btn-soft">Contact Sales</button>
      </div>
    </div>
  </div>
  
  <div class='w-full py-20 '>
  <div class="rounded-2xl border border-slate-200 shadow-sm bg-white">
    {{-- Header --}}
    <div class="p-6">
      <h2 class="text-2xl font-semibold text-slate-900">Payment Method</h2>
      <p class="mt-2 text-slate-600">
        Payments for domains, add-ons, and other usage are made using the default card.
      </p>
    </div>
    <div class="h-px bg-slate-200"></div>
    <div id="cardList" class="p-6 space-y-4">
      </div>
      <div class="h-px bg-slate-200"></div>
      <div class="px-6 py-4 flex items-center justify-between">
        <p class="text-slate-500 text-sm">At most, three credit cards can be added.</p>
        <button id="btnAddCard"
                class="inline-flex items-center rounded-md bg-slate-900 text-white px-4 py-2 text-sm font-medium hover:bg-black disabled:opacity-40 disabled:cursor-not-allowed">
          Add Card
        </button>
      </div>
      </div>
    </div>
    <div id="modal" class="fixed inset-0 z-50 hidden">
      <div class="absolute inset-0 bg-black/60"></div>
      <div class="relative mx-auto mt-24 w-[560px] max-w-[92vw] rounded-xl border border-slate-200 bg-white shadow-xl">
        <div class="p-6">
          <h3 class="text-xl font-semibold text-slate-900">Add Card</h3>
          <p class="text-slate-600 text-sm mt-1">Demo only — values aren’t sent anywhere.</p>

          <form id="formAdd" class="mt-6 space-y-4" onsubmit="return false;">
            <div>
              <label class="text-sm text-slate-700">Cardholder name</label>
              <input id="f_name" type="text" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-200">
            </div>
            <div>
              <label class="text-sm text-slate-700">Card number</label>
              <input id="f_number" inputmode="numeric" autocomplete="off"
                    placeholder="4242 4242 4242 4242"
                    class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 tracking-widest focus:outline-none focus:ring-2 focus:ring-slate-200">
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="text-sm text-slate-700">Expiry (MM/YY)</label>
                <input id="f_exp" placeholder="05/29"
                      class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-200">
              </div>
              <div>
                <label class="text-sm text-slate-700">CVC</label>
                <input id="f_cvc" inputmode="numeric" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-200">
              </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
              <button type="button" data-close
                      class="px-4 py-2 text-sm rounded-md border border-slate-200 text-slate-700 hover:bg-slate-50">
                Cancel
              </button>
              <button id="btnSaveCard" type="submit"
                      class="px-4 py-2 text-sm rounded-md bg-slate-900 text-white font-medium hover:bg-black">
                Add Card
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
</div>
<template id="rowTpl">
  <div class="rounded-xl border border-slate-200">
    <div class="p-4 flex items-center justify-between">
      <div class="flex items-center gap-3 min-w-0">
        <div class="h-8 w-8 grid place-items-center rounded-md bg-blue-600 text-white text-sm font-semibold shrink-0" data-brand-pill>V</div>
        <div class="min-w-0">
          <div class="flex items-center gap-2">
            <span class="truncate text-slate-900" data-title>Visa prepaid •••• 1000</span>
            <span data-badge class="hidden text-[11px] leading-none bg-blue-100 text-blue-700 px-2 py-1 rounded-full font-medium">Default</span>
          </div>
        </div>
      </div>
      <div class="flex items-center gap-3">
        <div class="text-slate-600 text-sm" data-valid>Valid until 5/2029</div>

        <div class="relative">
          <button class="rounded-md border border-slate-200 px-2 py-1 text-sm hover:bg-slate-50" data-menu-btn>⋯</button>
          <div class="absolute right-0 mt-1 hidden min-w-[160px] rounded-md border border-slate-200 bg-white shadow-lg" data-menu>
            <button class="w-full text-left px-3 py-2 text-sm hover:bg-slate-50" data-make-default>Make default</button>
            <button class="w-full text-left px-3 py-2 text-sm text-rose-600 hover:bg-rose-50" data-remove>Remove</button>
          </div>
        </div>
      </div>
</template>
</div>
</div>



















 
    

<script>
(() => {
  const STORAGE = 'demo.payment.cards.v1';
  const MAX_CARDS = 3;

  const listEl   = document.getElementById('cardList');
  const btnAdd   = document.getElementById('btnAddCard');
  const modal    = document.getElementById('modal');
  const form     = document.getElementById('formAdd');
  const nameEl   = document.getElementById('f_name');
  const numberEl = document.getElementById('f_number');
  const expEl    = document.getElementById('f_exp');
  const cvcEl    = document.getElementById('f_cvc');

  // storage helpers
  const load = () => JSON.parse(localStorage.getItem(STORAGE) || '[]');
  const save = (v) => localStorage.setItem(STORAGE, JSON.stringify(v));

  // Seed one sample card if none exist
  if (load().length === 0) {
    save([{
      id: uid(),
      brand: 'visa',
      label: 'Visa prepaid',
      last4: '1000',
      expMonth: 5,
      expYear: 2029,
      isDefault: true,
      createdAt: Date.now()
    }]);
  }

  function uid(len = 10) {
    const a = 'abcdefghijklmnopqrstuvwxyz0123456789'; let s='';
    crypto.getRandomValues(new Uint8Array(len)).forEach(b => s += a[b%a.length]);
    return s;
  }

  function brandFrom(number) {
    const n = (number || '').replace(/\D/g,'');
    if (/^4/.test(n))  return 'visa';
    if (/^5[1-5]/.test(n)) return 'mastercard';
    if (/^3[47]/.test(n)) return 'amex';
    if (/^6/.test(n)) return 'discover';
    return 'card';
  }

  function brandPillText(brand){
    return {visa:'V', mastercard:'M', amex:'A', discover:'D', card:'C'}[brand] || 'C';
  }

  function maskLast4(number) {
    const n = (number || '').replace(/\D/g,'');
    return n.slice(-4) || '0000';
  }

  function parseExp(v) {
    const m = v.match(/^\s*(\d{1,2})\s*\/\s*(\d{2,4})\s*$/);
    if (!m) return null;
    let mm = parseInt(m[1],10);
    let yy = parseInt(m[2],10);
    if (yy < 100) yy = 2000 + yy;
    if (mm < 1 || mm > 12) return null;
    return {m:mm, y:yy};
  }

  function render() {
    const cards = load();
    listEl.innerHTML = '';

    // Limit
    if (cards.length >= MAX_CARDS) btnAdd.setAttribute('disabled','true');
    else btnAdd.removeAttribute('disabled');

    cards.forEach(card => {
      const node  = document.getElementById('rowTpl').content.cloneNode(true);
      const pill  = node.querySelector('[data-brand-pill]');
      const title = node.querySelector('[data-title]');
      const valid = node.querySelector('[data-valid]');
      const badge = node.querySelector('[data-badge]');
      const btn   = node.querySelector('[data-menu-btn]');
      const menu  = node.querySelector('[data-menu]');
      const mkDef = node.querySelector('[data-make-default]');
      const rm    = node.querySelector('[data-remove]');

      pill.textContent = brandPillText(card.brand);
      title.textContent = `${card.label} •••• ${card.last4}`;
      valid.textContent = `Valid until ${card.expMonth}/${card.expYear}`;
      if (card.isDefault) {
        badge.classList.remove('hidden');
        mkDef.classList.add('hidden');
      }

      btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
      });
      document.addEventListener('click', (e) => {
        if (!menu.contains(e.target) && e.target !== btn) menu.classList.add('hidden');
      });

      mkDef.addEventListener('click', () => {
        const arr = load().map(c => ({...c, isDefault: c.id === card.id}));
        save(arr); render();
      });

      rm.addEventListener('click', () => {
        let arr = load().filter(c => c.id !== card.id);
        // if default removed, make first one default
        if (!arr.some(c => c.isDefault) && arr.length) arr[0].isDefault = true;
        save(arr); render();
      });

      listEl.appendChild(node);
    });
  }

  // Modal open/close
  const openModal = () => {
    modal.classList.remove('hidden');
    nameEl.value=''; numberEl.value=''; expEl.value=''; cvcEl.value='';
    setTimeout(() => nameEl.focus(), 30);
  };
  const closeModal = () => modal.classList.add('hidden');

  btnAdd.addEventListener('click', openModal);
  document.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', closeModal));
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  // Add card (demo)
  form.addEventListener('submit', () => {
    const name = nameEl.value.trim() || 'Card';
    const number = numberEl.value.trim();
    const exp = parseExp(expEl.value);
    if (!exp) { expEl.focus(); return; }

    const brand = brandFrom(number);
    const last4 = maskLast4(number);

    const arr = load();
    if (arr.length >= MAX_CARDS) return;

    arr.push({
      id: uid(),
      brand,
      label: name,
      last4,
      expMonth: exp.m,
      expYear: exp.y,
      isDefault: arr.length === 0, // first card default
      createdAt: Date.now()
    });
    save(arr);
    closeModal();
    render();
  });

  render();
})();
</script>





































{{-- tiny utilities for the card --}}
<style>
  .btn-soft{
    @apply rounded-md border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50;
  }
  .btn-cta{
    @apply rounded-full bg-slate-900 text-white px-5 py-2.5 text-sm font-medium hover:bg-black;
  }
  .icon-pill{
    @apply grid h-9 w-9 place-items-center rounded-full border border-slate-200 bg-slate-50;
  }

  /* soft “rings” background */
  .rings{
    background:
      radial-gradient(800px 800px at 50% 80%, rgba(59,130,246,0.08), transparent 60%),
      radial-gradient(500px 500px at 50% 70%, rgba(59,130,246,0.06), transparent 55%),
      radial-gradient(300px 300px at 50% 60%, rgba(59,130,246,0.05), transparent 50%);
  }
</style>

@endsection
