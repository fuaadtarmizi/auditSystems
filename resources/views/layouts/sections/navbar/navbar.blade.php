@php
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Route;
    $containerNav = $configData['contentLayout'] === 'wide' ? 'container-xxl' : 'container-fluid';
    $navbarDetached = $navbarDetached ?? '';
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


<nav class="flex hidden w-full h-11 shadow-sm navbar navbar-expand-xl items-center bg-white"
    id="layout-navbar">
    <div class='w-full flex items-center'>
        <div class='flex w-full justify-start items-center pl-2 space-x-2'>
            <div class='bg-gray-200 rounded-full w-8 h-8 flex justify-center items-center'>
                <button id="navbar-sidebar-toggle" class="w-5 h-5 bg-blue-600 rounded-full outline-0 bg">
                    <i class="bx bx-chevron-right text-white"></i>
                </button>
            </div>
            <a href="{{ route('engagementAdmin') }}">
                <i class="text-[28px] bx bxs-home text-slate-500"></i>
            </a>
            {{-- toggel on/off --}}
            <div class="px-4 py-3">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input id="engagementOnlyToggle" type="checkbox" class="peer sr-only">
                    <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors duration-200 peer-checked:bg-blue-600"></span>
                    <span class="pointer-events-none absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow
                                transition-transform duration-200 peer-checked:translate-x-5"></span>
                    <span class="ml-3 text-sm font-medium text-blue-600 hidden peer-checked:inline-block bg-blue-100 rounded-sm  px-2">
                    company look
                    </span>
                </label>
            </div>
        </div>

        <div class=' w-full flex justify-center items-center space-x-2'>
            <h3 class='text-[sm] font-normal text-white'>Custech Company</h3>
            <div class='px-1 bg-[d7e7f6] rounded-sm'>
                <span class="p-1 text-[13px] text-[#0A327F] ">2025-09-01</span>
            </div>
        </div>

        <div class='flex gap-4 items-center w-full justify-end'>
            <a href="{{ route('auditAdmin') }}">
                <i class="fa-solid fa-user-gear text-slate-500 text-[20px] hover:text-blue-500 cursor-pointer"></i>
            </a>
            <div class="relative inline-block">
                <input id="user-menu" type="checkbox" class="sr-only peer" />
                <label for="user-menu" class="block cursor-pointer">
                    <div class="relative w-7 h-7 rounded-full bg-blue-100 text-blue-700 grid place-items-center font-semibold">
                    A
                    <span class="absolute -bottom-0.5 -right-0.5 w-2 h-2 rounded-full bg-green-500 ring-2 ring-white"></span>
                    </div>
                </label>
                <label for="user-menu" class="hidden peer-checked:block fixed inset-0"></label>
                <div class="hidden peer-checked:block absolute right-0 mt-2 w-64 bg-white border border-slate-200 rounded-md shadow z-50">
                    <div class='flex p-2 gap-4 items-center'>
                        <div>
                            <div class="relative w-8 h-8 rounded-full bg-blue-100 text-blue-700 grid place-items-center font-semibold">
                            A
                            <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-green-500 ring-2 ring-white"></span>
                            </div>
                        </div>
                        <div class='grid'>
                            <h>Mr.A</h>
                            <h>admin@company.com</h>
                        </div>
                    </div>
                    <a href="{{ route('profile') }}" class="block px-3 py-2 text-sm hover:bg-slate-50">My Profile</a>
                    <form method="POST"  class="m-0">
                    <button type="submit" class="block w-full text-left px-3 py-2 text-sm hover:bg-slate-50">
                        Logout
                    </button>
                    </form>
                </div>
            </div>
            <div class="relative inline-block">
                <input id="user-bell" type="checkbox" class="sr-only peer" />
                <label for="user-bell" class="block cursor-pointer">
                    <i class="fa-solid fa-bell text-slate-500 text-[20px] hover:text-blue-500 cursor-pointer"></i>
                </label>
                <label for="user-bell" class="hidden peer-checked:block fixed inset-0"></label>
                <div class="hidden peer-checked:block absolute right-0 mt-2 w-64 bg-white border border-slate-200 rounded-md shadow z-50">
                   @includeIf('component.client.bellAlert')
                </div>
            </div>
            <a href="{{ route('dashboard') }}">
                <i class="fa-solid fa-right-from-bracket text-slate-500 text-[20px] hover:text-red-500 cursor-pointer"></i>    
            <a>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('engagementOnlyToggle'); // navbar toggle
  const KEY = 'ui.engagementOnly';

  function apply(on) {
    document.body.classList.toggle('engagement-only', on);
  }

  const saved = localStorage.getItem(KEY) === '1';
  if (toggle) toggle.checked = saved;
  apply(saved);

  toggle?.addEventListener('change', e => {
    const on = e.target.checked;
    apply(on);
    localStorage.setItem(KEY, on ? '1' : '0');
  });
});
</script>
