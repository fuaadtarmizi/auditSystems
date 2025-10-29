

<div x-data="engagementTabs()" x-init="init()" class="">

  {{-- TAB STRIP --}}
  <div class="flex gap-2 ">
    <template x-for="tab in tabs" :key="tab.key">
    <button
      type="button"
      class="px-8 py-1 rounded-md font-semibold text-sm shadow-sm transition outline-none focus:ring text-white"
      :class="active === tab.key
                ? 'bg-cyan-400 ring-2 ring-black/10'
                : 'bg-cyan-600'"
      @click="setActive(tab.key)"
      x-text="tab.label"
      :aria-selected="active === tab.key"
      role="tab">
    </button>
    </template>
  </div>


  


  



  <div x-data="{ open:false }" class="relative">
    <div  class=" flex justify-end px-4 pb-1">
      <button @click="open = !open" class="px-4 py-1 text-sm text-white rounded-md shadow bg-cyan-600">
        Create Reminder
      </button>
      <div>
        <div class="dt-search">
          <label for="dt-search-0" class='text-[11px]'></label>
          <input type="search" class="dt-input border rounded-md text-sm py-1 px-2 w-[200px]" id="dt-search-0" placeholder="Search Task" aria-controls="section-index-table">
        </div>
      </div>
    </div>
    
    <div x-cloak class="absolute right-0 top-0 w-[540px] rounded-lg shadow-md border border-slate-100 duration-200 bg-white"
        :style="`transform:translateX(${open ? 0 : 100}%);`">
      <button @click="open=false" class="absolute bg-red-600 text-white top-2 right-2 w-6 h-6 grid place-items-center rounded hover:bg-red-400" aria-label="Close">✕</button>
      <div class="p-4 space-y-4 0">
        <!-- sender by who -->
        <div class="py-3">
          <label class="mr-2 text-md">Sender by:</label>
          <select class="border rounded px-3 py-1 text-sm">
            <option>Choose</option>
            <option>Mr.A</option>
            <option>Mr.B</option>
          </select>
        </div>
        <!-- message -->
        <div>
          <div class=''>
            <label for="body" class="block text-md text-slate-600">Message:</label>
            <textarea id="body" name="body" rows="4" placeholder="Write your message…"
            class=" w-full bg-gray-100 border-slate-300  py-1 text-md resize-y"></textarea>
            
          </div>
        </div>
        <!-- chanel to blast -->
        <div class='flex'>
          <div class='pr-5'>
            <h class='text-lg'>Chanel:</h>
          </div>
          <div class='grid space-y-1 px-2 text-center'>
            <i class="text-[25px] text-black fa-brands fa-whatsapp"></i>
              <div x-data="{ on:false }" class="inline-block">
                <div @click="on = !on" class="relative w-10 h-5 rounded-full cursor-pointer transition"
                    :class="on ? 'bg-green-500' : 'bg-gray-300'">
                  <span class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition"
                    :style="`transform: translateX(${on ? '1.25rem' : '0'})`"></span>
                </div>
              </div>
          </div>
          <div class='grid space-y-1 px-2 text-center'>
            <i class="text-[25px] text-black fa-regular fa-envelope"></i>
            <div x-data="{ on:false }" class="inline-block">
              <div @click="on = !on" class="relative w-10 h-5 rounded-full cursor-pointer transition"
                  :class="on ? 'bg-green-500' : 'bg-gray-300'">
                <span class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition"
                  :style="`transform: translateX(${on ? '1.25rem' : '0'})`"></span>
              </div>
            </div>
          </div>
        </div>
        <!-- which title -->
        <div>
          <h class='text-lg'>Engagement:</h>
          <div class='flex space-x-3'>
            <div>
              <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer">
                <span class="w-28 p-2 text-center rounded-md text-sm font-medium border transition bg-slate-300 text-slate-700 border-slate-100 peer-checked:bg-green-500 peer-checked:text-white peer-checked:border-green-500">
                  Tax
                </span>
              </label>
            </div>
            <div>
              <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer">
                <span class="w-28 p-2 text-center rounded-md text-sm font-medium border transition bg-slate-300 text-slate-700 border-slate-100 peer-checked:bg-green-500 peer-checked:text-white peer-checked:border-green-500">
                  Audit
                </span>
              </label>
            </div>
            <div>
              <label class=" inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer">
                <span class="w-28 p-2 text-center rounded-md text-sm font-medium border transition bg-slate-300 text-slate-700 border-slate-100 peer-checked:bg-green-500 peer-checked:text-white peer-checked:border-green-500">
                  Account
                </span>
              </label>
            </div>
            <div>
              <label class=" inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer">
                <span class="w-28 text-center p-2 rounded-md text-sm font-medium border transition bg-slate-300 text-slate-700 border-slate-100 peer-checked:bg-green-500 peer-checked:text-white peer-checked:border-green-500">
                  Secretary
                </span>
              </label>
            </div>
          </div>
        </div>
        <!-- sending option -->
        <div x-data="{
              sendNow:true, open:false, date:'', info:'',
              fmt(d){ return new Date(d).toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'}) }
            }" class="pt-10">

          <div class="flex gap-3">
            <!-- Send now -->
            <button
              @click="sendNow=true; open=false; date=''; info='All pending have been sent';"
              class="w-28 p-2 rounded-md text-sm font-medium border transition"
              :class="sendNow ? 'bg-slate-200 text-slate-700 border-slate-100'
                              : 'bg-blue-600 text-white border-blue-600'">
              send now
            </button>

            <!-- Set schedule -->
            <div class="relative">
              <button
                @click="sendNow=false; open=!open; if(!date) info='';"
                class="w-28 p-2 rounded-md text-sm font-medium border transition"
                :class="(open || date) ? 'bg-blue-600 text-white border-blue-600'
                                      : 'bg-slate-200 text-slate-700 border-slate-100'">
                <span x-text="date ? fmt(date) : 'set schedule'"></span>
              </button>

              <!-- Date picker -->
              <div x-cloak x-show="open" @click.outside="open=false"
                  class="absolute right-0 mt-2 bg-white border rounded shadow p-2 z-10">
                <input type="date" x-model="date"
                      @change="open=false; info = date ? `will send by: ${fmt(date)}` : '';"
                      class="border rounded px-2 py-1 text-sm"/>
              </div>
            </div>
          </div>

          <!-- Info message -->
          <div x-cloak x-show="info"
              class="mt-3 inline-block text-sm text-blue-800 bg-blue-50 border border-blue-200 rounded px-2 py-1">
            <span x-text="info"></span>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- PANEL (red area) --}}
  <div class=" min-h-[380px] w-full" role="tabpanel">

    {{-- ===== TAX ===== --}}
    <template x-if="active === 'tax'">
      <div class="bg-white">
        <div class="overflow-x-auto  border border-gray-200">
          <table class="min-w-full text-sm">
            <tbody class="[&>tr:nth-child(even)]:bg-slate-50">
              <template x-for="(row, idx) in data.tax" :key="'tax-'+idx">
                <tr x-data="rowItem()" class="border-t border-gray-200">
                  <td class="px-4 py-4 align-top">
                    <div class="font-semibold text-gray-800" x-text="row.title"></div>
                    <div class="text-[12px] text-gray-500" x-text="row.hint"></div>
                  </td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>
      </div>
    </template>

    {{-- ===== AUDIT / ACCOUNT / SECRETARY (reuse same table structure) ===== --}}
    <template x-if="active === 'audit'">
      <div class="bg-white rounded-xl">
        <div x-html="renderTable('audit')"></div>
      </div>
    </template>

    <template x-if="active === 'account'">
      <div class="bg-white rounded-xl">
        
        <div x-html="renderTable('account')"></div>
      </div>
    </template>

    <template x-if="active === 'secretary'">
      <div class="bg-white rounded-xl">
        <div x-html="renderTable('secretary')"></div>
      </div>
    </template>

  </div>
</div>

{{-- Alpine.js (include once; remove if already in your layout) --}}
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
  // Small templating helper so we don't repeat the whole table markup for each tab.
  // It generates the same table skeleton and binds with Alpine via x-data="rowItem()" per row.
  function engagementTabs() {
    return {
      // UI tabs
      tabs: [
        { key: 'tax',       label: 'Tax',       },
        { key: 'audit',     label: 'Audit',     },
        { key: 'account',   label: 'Account',   },
        { key: 'secretary', label: 'Secretary',  },
      ],
      active: 'tax',

      // Sample data per tab
      data: {
        tax: [
          { title: 'Tax Returns',      hint: 'Tax must be pdf before submit' },
          { title: 'Tax Documents',    hint: 'Tax must be pdf before submit' },
          { title: 'Tax Calculations', hint: 'Tax must be pdf before submit' },
          { title: 'Tax Company',      hint: 'Tax must be pdf before submit' },
          { title: 'Tax 2023',         hint: 'Tax must be pdf before submit' },
        ],
        audit: [
          { title: 'Audit Plan',       hint: 'Upload finalized PDF' },
          { title: 'Lead Schedules',   hint: 'PDF only' },
          { title: 'Working Papers',   hint: 'PDF only' },
        ],
        account: [
          { title: 'GL Export',        hint: 'CSV or PDF' },
          { title: 'Bank Reconciliation', hint: 'PDF only' },
        ],
        secretary: [
          { title: 'Form 24/44',       hint: 'PDF only' },
          { title: 'Board Minutes',    hint: 'PDF only' },
        ],
      },

      // State persistence
      init() {
        const fromHash = window.location.hash.replace('#', '');
        const fromStore = localStorage.getItem('tabs.active');
        if (this.tabs.some(t => t.key === fromHash)) this.active = fromHash;
        else if (this.tabs.some(t => t.key === fromStore)) this.active = fromStore;
        this.syncHash();
      },
      setActive(key) { if (this.active !== key) {
        this.active = key; localStorage.setItem('tabs.active', key); this.syncHash();
      }},
      syncHash() { history.replaceState(null, '', `#${this.active}`); },

      // Render clone of the Tax table for other tabs
      renderTable(section) {
        const rows = this.data[section] || [];
        // Build rows (uses same x-data="rowItem()" behavior)
        const rowHtml = rows.map((r, i) => `
          <tr x-data="rowItem()" class="border-t border-gray-200">
            <td class="px-4 py-4 align-top">
              <div class="font-semibold text-gray-800">${r.title}</div>
              <div class="text-[12px] text-gray-500">${r.hint}</div>
            </td>
          </tr>
        `).join('');

        return `
          <div class="overflow-x-auto border border-gray-200">
            <table class="min-w-full text-sm">
              <tbody class='[&>tr:nth-child(even)]:bg-slate-50'>
                ${rowHtml}
              </tbody>
            </table>
          </div>
        `;
      },

     
    }
  }

 
</script>
