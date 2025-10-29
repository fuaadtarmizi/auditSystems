{{-- payment option --}}
<div>
  <div class='bg-white p-4 shadow rounded-sm'>
    <div class=' space-y-3'>
      <div class=''>
        <h class='text-lg font-bold'>Credit</h>
      </div>
      <div class='space-y-2'>
        <div class='grid p-2 space-y-1 rounded-sm flex'>
          <div>
            <h class='uppercase'>Referral Code:</h>
          </div>
          <div class='flex space-x-3'>
            <input class='w-full border border-slate-200 p-1 rounded-md'/>
            <button id="copy-btn" class=' p-1 border-1 border-[#00B0FF] rounded-md hover:text-white transition-colors duration-200'><i class="text-[#00B0FF] fa-solid fa-copy text-xl"></i></button>
          </div>
        </div>
        <div class=''>
          <div class='pt-4 flex w-full justify-between items-center '>
            <div class='grid'>
              <h class='text-lg'>Balance</h>
              <div class='text-2xl '><span class='text-sm pr-1'>RM</span>200</div>
            </div>
            <div class=''>
              <div class='h-full items-center border border-[#00B0FF] grid p-1 rounded w-[150px]'>
                <h class='text-2xl text-center'><i class="fa-solid fa-plus text-sm pr-1"></i>20</h>
                <h class='text-sm text-center '>Free Engagement</h>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class='pt-6 flex space-x-6 justify-between'>
        <button id='add-payment' type='button' class='bg-[#00B0FF] space-x-3 flex items-center text-white p-1 px-6 rounded-sm text-md'>
          <i class="fa-solid fa-plus"></i><span>Add money</span>
        </button>
        <button id='add-payment' type='button' class='border-1 rounded-sm border-[#00B0FF] space-x-3 flex items-center text-[#00B0FF] p-1 px-6 rounded-sm text-md'>
          <i class="fa-solid text-[#00B0FF] text-md fa-clock"></i>
          <span class=''>Transaction History</span>
        </button>
        
       
       
       
      </div>
      
      
    </div>
    
  </div>
</div>

{{-- Modal: Add Engagement --}}
<div id="payment-modal" class="fixed inset-0 z-50 hidden">
  <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
  <div class="relative mx-auto w-[min(500px,95vw)] mt-24 rounded-xl bg-white shadow-2xl ring-1 ring-black/5">
    <div class="flex items-center justify-between px-5 py-4 border-b">
      <h3 class="text-base font-semibold text-slate-800">Purchase Cerdit</h3>
      <button type="button" id="payment-close" class="p-2 rounded-md bg-gray-300 hover:bg-red-600" aria-label="Close">
        <svg width="18" height="18" viewBox="0 0 24 24" class="text-white">
          <path fill="currentColor" d="M18.3 5.71L12 12.01l-6.3-6.3L4.3 7.11l6.3 6.3l-6.3 6.3l1.4 1.4l6.3-6.3l6.29 6.3l1.41-1.41l-6.3-6.3l6.3-6.29z"/>
        </svg>
      </button>
    </div>
    

    <form id="payment-form" class="p-5 grid " autocomplete="off">
      
      <div x-data="" class=" w-full rounded-md pt-4 ">
        <div class="mt-1 flex bg-gray-100 px-2 py-2 rounded-sm">
          <span class='w-[170px] flex items-center text-gray-500'>Referral Code :</span>
          <input type="text" class="w-full rounded-md border px-4 py-2 text-sm focus:border-blue-400 focus:ring-blue-100"/>
        </div>

        {{-- Custom amount --}}
        <div class="pt-4">
          <label class="text-xs font-medium text-slate-500">Credits</label>
          <div class="mt-1 flex">
            <span class="inline-flex items-center px-3 border rounded-l bg-slate-50 text-slate-600 text-sm">RM</span>
            <input id="credit" type="number" min="0" step="1" value="0" class="w-full border py-2 text-sm rounded-r"
                  oninput="
                    const n = parseInt(this.value || 0, 10) || 0;
                    const txt = `RM ${n}`;
                    document.querySelectorAll('[data-amount-live]').forEach(el => el.textContent = txt);">
        </div>

        {{-- Total --}}
        <div class="mt-4 grid items-center justify-between border-t pt-3">
          <span class="text-sm font-medium text-slate-700">Total to Pay</span>
          <span class="text-sm text-amber-700 " aria-live="polite" data-amount-live>
            RM 
          </span>
        </div>

        {{-- Actions --}}
        <div class="mt-4 flex gap-3">
          <button type="button" id="payment-cancel" class="flex-1 py-2 rounded-md border text-slate-700 hover:bg-slate-50">Cancel</button>
          <button type="button" :disabled="amount<=0" class="flex-1 py-2 rounded-md bg-blue-600 text-white font-medium enabled:hover:bg-blue-700 disabled:opacity-50">
            Checkout
          </button>
        </div>
      </div>
      <!-- <div class='bg-red-300'>
        <span>info</span>
      </div> -->
    </form>
  </div>
</div>
<script>
  const addBtn = document.getElementById('add-payment');


  // Modal refs
  const modal   = document.getElementById('payment-modal');
  const form    = document.getElementById('payment-form');
  const closeX  = document.getElementById('payment-close');
  const cancelB = document.getElementById('payment-cancel');
  const fldAud  = document.getElementById('payment-auditor');
  const fldName = document.getElementById('payment-name');
  const fldDesc = document.getElementById('payment-desc');

  // --------- modal controls ---------
function showModal(){
    form.reset();
    modal.classList.remove('hidden');
    setTimeout(() => fldName.focus(), 50);
  }
  function hideModal(){
    modal.classList.add('hidden');
  }
  modal.addEventListener('click', e => { if (e.target === modal) hideModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) hideModal(); });
  closeX.addEventListener('click', hideModal);
  cancelB.addEventListener('click', hideModal);
  addBtn?.addEventListener('click', showModal);

  // Copy button functionality
  const copyBtn = document.getElementById('copy-btn');
  if (copyBtn) {
    copyBtn.addEventListener('click', function() {
      // Add clicked state
      this.classList.add('bg-[#00B0FF]', 'text-white');
      this.classList.remove('hover:bg-[#00B0FF]', 'hover:text-white');
      
      // Get the referral code input value
      const referralInput = this.parentElement.querySelector('input');
      if (referralInput) {
        // Copy to clipboard
        navigator.clipboard.writeText(referralInput.value).then(() => {
          // Optional: Show a brief success message
          const icon = this.querySelector('i');
          const originalClass = icon.className;
          icon.className = 'text-white fa-solid fa-check text-xl';
          
          // Reset after 2 seconds
          setTimeout(() => {
            icon.className = originalClass;
            this.classList.remove('bg-[#00B0FF]', 'text-white');
            this.classList.add('hover:bg-[#00B0FF]', 'hover:text-white');
          }, 2000);
        });
      }
    });
  }
</script>