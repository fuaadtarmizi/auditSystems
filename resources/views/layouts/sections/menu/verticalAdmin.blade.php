@php
use Illuminate\Support\Facades\Route;
$configData = Helper::appClasses();

$tasks = $tasks ?? [
    '2021' => [
      'Tax' => ['completed' => 45, 'pending' => 3],
      'Audit' => ['completed' => 38, 'pending' => 7],
      'Account' => ['completed' => 52, 'pending' => 2],
      'Secretary' => ['completed' => 28, 'pending' => 5],
    ],
    '2022' => [
      'Tax' => ['completed' => 67, 'pending' => 4],
      'Audit' => ['completed' => 55, 'pending' => 6],
      'Account' => ['completed' => 71, 'pending' => 3],
      'Secretary' => ['completed' => 42, 'pending' => 8],
    ],
    '2023' => [
      'Tax' => ['completed' => 89, 'pending' => 2],
      'Audit' => ['completed' => 76, 'pending' => 5],
      'Account' => ['completed' => 94, 'pending' => 1],
      'Secretary' => ['completed' => 58, 'pending' => 4],
    ],
  ];
  $teamMembers = $teamMembers ?? [
    ['name' => 'John', 'avatar' => 'J'],
    ['name' => 'Sarah', 'avatar' => 'S'],
    ['name' => 'Mike', 'avatar' => 'M'],
    ['name' => 'Lisa', 'avatar' => 'L'],
  ];
@endphp
<div id="layout-menu" class="bg-[#0E3253] w-[340px] border-r border-gray-200 {{ isset($configData['menuCollapsed']) && $configData['menuCollapsed'] ? 'collapsed' : '' }}">

  <!-- AUDIT+ Header -->
  <div class=" px-4 py-8 flex items-center justify-between">
    <div class="flex items-center space-x-2">
      <div></div>
      <a href="{{ route('engagementAdmin') }}" class="flex items-center space-x-1">
          <span class="text-[20px] text-white font-bold">DOCUPLUS</span>
        </a>
    </div>
  </div>

  <div class="menu-inner-shadow"></div>

  <div class="py-4 overflow-x-hidden">
    <div id="menu-list" class="py-4"> 
      <!-- {{--  Dashboard --}}
      <button class="hover:border-r-2 border-cyan-600 text-sogeo flex items-center text-gray-300 text-lg gap-4 w-full pl-4 py-3 hover:bg-[#0B263E] duration-200 peer-checked:bg-[#00B0FF]">
        <i class="fa-solid fa-house"></i>
        <a class="hover:text-current" href="{{ route('auditAdmin') }}">Dashboard</a>
      </button> -->
      {{-- Reminders & Triggers --}}
      <div class="w-full">
        <input id="Toggle2" type="checkbox" class="peer hidden" />
        <label for="Toggle2" class="relative hover:border-r-2 border-cyan-600 text-sogeo flex items-center text-[#081f5c] text-lg gap-5 w-full pl-4 py-3 hover:bg-[#0B263E] duration-200 peer-checked:bg-[#00B0FF]">
        <i class="fa-solid fa-bell text-gray-300"></i><span class='text-gray-300'>Reminders & Triggers</span>
          <div class="absolute right-0 top-0 text-black h-full w-1 bg-cyan-600 opacity-0 transition-opacity duration-200 peer-checked:opacity-100"></div>
        </label>
        <div class="w-full bg-[#0B263E] overflow-hidden max-h-0 transition-[max-height] duration-300 peer-checked:max-h-72">
          <ul class="pl-6 py-2 text-slate-700">
            <!-- <li class="py-2 text-gray-300"><a class="hover:text-current" class="" href="{{ route('setReminder') }}">Set Reminder</a></li> -->
            <li class="py-2 text-gray-300"><a class="hover:text-current" class="text-decoration-none" href="{{ route('trigger') }}">Trigger Setting</a></li>
          </ul>
        </div>
      </div>
      {{-- Templates --}}
      <div class="w-full">
        <input id="Toggle3" type="checkbox" class="peer hidden" />
        <label for="Toggle3" class="relative hover:border-r-2 border-cyan-600 text-sogeo flex items-center text-[#081f5c] text-lg gap-4 w-full pl-4 py-3  hover:bg-[#0B263E] duration-200 peer-checked:bg-[#00B0FF]">
          <i class="fa-solid fa-file text-gray-300"></i><span class='text-gray-300'>Templates</span>
          <div class="absolute right-0 top-0 text-black h-full w-1 bg-cyan-600 opacity-0 transition-opacity duration-200 peer-checked:opacity-100"></div>
        </label>
        <div class="w-full overflow-hidden max-h-0 transition-[max-height] duration-300 peer-checked:max-h-72">
          <ul class="pl-6 py-2 text-gray-300">
            <li class="py-2"><a class="hover:text-current" class="text-decoration-none" href="{{ route('permission') }}">File Permission</a></li>
          </ul>
        </div>
      </div>
      {{-- Billing & Invoice --}}
      <div class="w-full">
        <input id="Toggle4" type="checkbox" class="peer hidden" />
        <label for="Toggle4" class="relative hover:border-r-2 border-cyan-600 text-sogeo flex items-center text-[#081f5c] text-lg gap-5 w-full pl-4 py-3 hover:bg-[#0B263E] duration-200 peer-checked:bg-[#00B0FF] ">
          <i class="fa-solid fa-coins text-gray-300"></i>
          <span class='text-gray-300'>Billing & Invoice</span>
        </label>
        <div class="w-full bg-[#0B263E] overflow-hidden max-h-0 transition-[max-height] duration-200 peer-checked:max-h-72">
          <ul class="pl-6 py-2 text-slate-700">
            <li class="py-2 text-gray-300"><a class="hover:text-current" href="{{ route('billing') }}">Billing</a></li>
            <li class="py-2 text-gray-300"><a class="hover:text-current" href="{{ route('invoice') }}">Invoice</a></li>
            <li class="py-2 text-gray-300"><a class="hover:text-current" href="{{ route('notification') }}">Notification</a></li>
            <li class="py-2 text-gray-300"><a class="hover:text-current" href="{{ route('security') }}">Security</a></li>
          </ul>
        </div>
      </div>
      {{-- Templates --}}
      <div class="w-full">
        <input id="Toggle5" type="checkbox" class="peer hidden" />
        <label for="Toggle5" class="relative hover:border-r-2 border-cyan-600 text-sogeo flex items-center text-gray-300 text-lg gap-6 w-full pl-4 py-3 hover:bg-[#0B263E] duration-200 peer-checked:bg-[#00B0FF]">
        <i class="fa-solid fa-file"></i><span>Templates</span>
        <div class="absolute right-0 top-0 text-black h-full w-1 bg-cyan-600 opacity-0 transition-opacity duration-200 peer-checked:opacity-100"></div>
        </label>
        <div class="w-full bg-[#0B263E] overflow-hidden max-h-0 transition-[max-height] duration-300 peer-checked:max-h-72">
          <ul class="pl-6 py-2 text-gray-300">
            <li class="py-2"><a class="hover:text-current" class="text-decoration-none" href="{{ route('registerClient') }}">Company Registration</a></li>
            <li class="py-2"><a class="hover:text-current" class="text-decoration-none" href="{{ route('permissionAdmin') }}">File API</a></li>
          </ul>
        </div>
      </div>
      {{-- Developer Setting --}}
      <div class="w-full">
        <input id="Toggle2" type="checkbox" class="peer hidden" />
        <label for="Toggle2" class="relative hover:border-r-2 border-cyan-600 text-sogeo flex items-center text-gray-300 text-lg gap-4 w-full pl-4 py-3 hover:bg-[#0B263E] duration-200 peer-checked:bg-[#00B0FF]">
        <i class="fa-solid fa-code"></i><a class="hover:text-current" href="{{ route('developer') }}">Developer Setting</a>
        </label>
      </div>
      {{-- API --}}
      <div class="w-full">
        <input id="Toggle6" type="checkbox" class="peer hidden" />
        <label for="Toggle6" class="relative hover:border-r-2 border-cyan-600 text-sogeo flex items-center text-gray-300 text-lg gap-5 w-full pl-4 py-3 hover:bg-[#0B263E] duration-200 peer-checked:bg-[#00B0FF]">
        <i class="fa-solid fa-gear"></i><span>API</span>
          <div class="absolute right-0 top-0 text-black h-full w-1 bg-cyan-600 opacity-0 transition-opacity duration-200 peer-checked:opacity-100"></div>
        </label>
        <div class="w-full bg-[#0B263E] overflow-hidden max-h-0 transition-[max-height] duration-300 peer-checked:max-h-72">
          <ul class="pl-6 py-2 text-gray-300">
            <li class="py-2"><a class="hover:text-current" class="text-decoration-none" href="{{ route('api') }}">API Intergration</a></li>
            <li class="py-2"><a class="hover:text-current" class="text-decoration-none" href="{{ route('apiAdmin') }}">API</a></li>
          </ul>
        </div>
      </div>
      {{-- roleBased --}}
      <div class="w-full">
        <input id="Toggle2" type="checkbox" class="peer hidden" />
        <label for="Toggle2" class="relative hover:border-r-2 border-cyan-600 text-sogeo flex items-center text-gray-300 text-lg gap-4 w-full pl-4 py-3 hover:bg-[#0B263E] duration-200 peer-checked:bg-[#00B0FF]">
        <i class="fa-solid fa-key"></i><a class="hover:text-current" href="{{ route('roleBase') }}">User Permission</a>
        </label>
      </div>
      <!-- {{-- engagement --}}
      <div class="bg-[#0E3253] engagement-block">
        <div class="w-full">
          <div class=" border-cyan-600 text-sogeo flex items-center text-md gap-4 w-full pl-4 pt-3  duration-200 ">
            <span class="text-sogeo text-md flex text-gray-300">Task Engagement</span>
          </div>
          <div class="px-3 py-2">
            @foreach ($tasks as $year => $categories)
              <div class="py-2">
                <div class="mb-1 text-md font-semibold text-gray-300">{{ $year }}</div>

                <div class="space-y-2">
                  @foreach ($categories as $name => $stats)
                    <div class="flex items-center justify-between px-4">
                      <span class="text-sm text-gray-300">{{ $name }}</span>
                      <span class="text-sm font-medium">
                        <span class="text-[#71dd37]">{{ $stats['completed'] }}</span>
                        <span class="text-slate-500"> / </span>
                        <span class="text-[#ff3e1d]">{{ $stats['pending'] }}</span>
                      </span>
                    </div>
                  @endforeach
                </div>
              </div>
              @if (!$loop->last)
                <div class="h-px bg-slate-100 my-1"></div>
              @endif
            @endforeach
          </div>
        </div>
      </div> -->
    </div>
  </div>
</div>

<script>
  //seting for dropdown button
  document.addEventListener('DOMContentLoaded', () => {
  const btn = document.getElementById('tmplBtn');
  const panel = document.getElementById('tmplMenu');

  btn.addEventListener('click', () => {
    const open = !panel.hasAttribute('hidden');
    panel.toggleAttribute('hidden', open);
    btn.setAttribute('aria-expanded', String(!open));
  });
});





document.addEventListener('DOMContentLoaded', function() {
  const sidebarToggle = document.getElementById('navbar-sidebar-toggle');
  const sidebar = document.getElementById('layout-menu');
  const chevronIcon = sidebarToggle.querySelector('i');
  const statutoryToggle = document.getElementById('statutory-toggle');
  const statutorySubmenu = document.getElementById('statutory-submenu');
  const statutoryChevron = document.getElementById('statutory-chevron');
  
  // Check if sidebar is collapsed from localStorage or config
  const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true' ;
  

  if (statutoryToggle && statutorySubmenu && statutoryChevron) {
  statutoryToggle.addEventListener('click', function(e) {
      e.preventDefault();
      
      // Toggle submenu visibility
      statutorySubmenu.classList.toggle('hidden');
      
      // Rotate chevron
      if (statutorySubmenu.classList.contains('hidden')) {
          statutoryChevron.classList.remove('rotate-90');
      } else {
          statutoryChevron.classList.add('rotate-90');
      }
  });
  
  // Close submenu when clicking outside
  document.addEventListener('click', function(e) {
      if (!statutoryToggle.contains(e.target) && !statutorySubmenu.contains(e.target)) {
          statutorySubmenu.classList.add('hidden');
          statutoryChevron.classList.remove('rotate-90');
      }
  });
  }

  // Toggle year sections
  document.querySelectorAll('[data-toggle^="year-"]').forEach(button => {
    button.addEventListener('click', function() {
      const year = this.getAttribute('data-toggle');
      const content = document.querySelector(`[data-content="${year}"]`);
      const icon = document.querySelector(`[data-icon="${year}"]`);
      
      if (content && icon) {
        content.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
      }
    });
  });
  
  // Open first year by default
  const firstYear = document.querySelector('[data-content^="year-"]');
  if (firstYear) {
    firstYear.classList.remove('hidden');
    const firstIcon = document.querySelector('[data-icon^="year-"]');
    if (firstIcon) {
      firstIcon.classList.add('rotate-180');
    }
  }

  // Ensure sidebar state matches the configuration
  if (isCollapsed) {
      sidebar.classList.add('collapsed');
      chevronIcon.classList.remove('bx-chevron-left');
      chevronIcon.classList.add('bx-chevron-right');
      localStorage.setItem('sidebar-collapsed', 'true');
  } else {
      sidebar.classList.remove('collapsed');
      chevronIcon.classList.remove('bx-chevron-right');
      chevronIcon.classList.add('bx-chevron-left');
      localStorage.setItem('sidebar-collapsed', 'false');
  }
  
  sidebarToggle.addEventListener('click', function() {
      sidebar.classList.toggle('collapsed');
      
      // Apply opacity effect to dashboard
      const dashboardMain = document.getElementById('dashboard-main');
      if (dashboardMain) {
          if (sidebar.classList.contains('collapsed')) {
              dashboardMain.classList.remove('dashboard-opacity-blue');
          } else {
              dashboardMain.classList.add('dashboard-opacity-blue');
          }
      }
      
      // Update chevron icon
      if (sidebar.classList.contains('collapsed')) {
          chevronIcon.classList.remove('bx-chevron-left');
          chevronIcon.classList.add('bx-chevron-right');
          localStorage.setItem('sidebar-collapsed', 'true');
      } else {
          chevronIcon.classList.remove('bx-chevron-right');
          chevronIcon.classList.add('bx-chevron-left');
          localStorage.setItem('sidebar-collapsed', 'false');
      }
  });
});

</script>

<style>

.engagement-only #menu-list > :not(.engagement-block) {
    display: none !important;
  }

#layout-menu.collapsed {
    width: 0px;
    overflow: hidden;
}

#layout-menu.collapsed .px-4 {
    padding-left: 0.5rem;
    padding-right: 0.5rem;
}

#layout-menu.collapsed .space-y-6 > div {
    display: none;
}

#layout-menu.collapsed .bg-blue-900 {
    padding-left: 0.75rem;
    padding-right: 0.75rem;
}

#layout-menu.collapsed .flex.items-center.space-x-2 {
    justify-content: center;
}

#layout-menu.collapsed .flex.items-center.space-x-2 > div:last-child {
    display: none;
}

#layout-menu.collapsed .text-white.font-bold.text-lg {
    display: none;
}

#statutory-submenu {
    transition: all 0.3s ease-in-out;
    transform: translateX(-10px);
    opacity: 0;
}

#statutory-submenu:not(.hidden) {
    transform: translateX(0);
    opacity: 1;
}

#statutory-chevron {
    transition: transform 0.2s ease-in-out;
}
</style>