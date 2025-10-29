@php
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Route;
    $containerNav = $configData['contentLayout'] === 'wide' ? 'container-xxl' : 'container-fluid';
    $navbarDetached = $navbarDetached ?? '';
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Navbar -->
<nav class="flex  w-full h-11 shadow-sm navbar navbar-expand-xl items-center"
    id="layout-navbar">
    <div class='w-full flex items-center'>
        
        <div class='flex w-full justify-start items-center pl-2 space-x-2'>
            <div class='bg-gray-200 rounded-full w-8 h-8 flex justify-center items-center'>
                <button id="navbar-sidebar-toggle" 
                    class="w-5 h-5 bg-blue-600 rounded-full outline-0 bg">
                    <i class="bx bx-chevron-right text-white"></i>
                </button>
            </div>     
        </div>
        <div class='flex gap-4 items-center w-full justify-end'>
            <a href="{{ route('setting') }}">
                <i class="fa-solid fa-user-gear text-gray-500 text-[20px] hover:text-blue-500 cursor-pointer"></i>
            </a>
            <a href="{{ route('dashboard') }}">
                <i class="fa-solid fa-moon text-gray-500 text-[20px] hover:text-blue-500 cursor-pointer"></i>
            </a>
            <a href="{{ route('dashboard') }}">
                <i class="fa-solid fa-right-from-bracket text-gray-700 text-[20px] hover:text-red-500 cursor-pointer"></i>    
            <a>
        </div>
    </div>
</nav>

<!-- / Navbar -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navbarToggle = document.getElementById('navbar-sidebar-toggle');
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('layout-menu');
    const navbarChevronIcon = navbarToggle ? navbarToggle.querySelector('i') : null;
    const sidebarChevronIcon = sidebarToggle ? sidebarToggle.querySelector('i') : null;
    
    if (navbarToggle && sidebarToggle) {
        navbarToggle.addEventListener('click', function() {
            // Trigger the sidebar toggle
            sidebarToggle.click();
        });
        
        // Listen for sidebar state changes to update both navbar and sidebar icons
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    const isCollapsed = sidebar.classList.contains('collapsed');
                    
                    // Update navbar chevron icon
                    if (navbarChevronIcon) {
                        if (isCollapsed) {
                            navbarChevronIcon.classList.remove('bx-chevron-left');
                            navbarChevronIcon.classList.add('bx-chevron-right');
                        } else {
                            navbarChevronIcon.classList.remove('bx-chevron-right');
                            navbarChevronIcon.classList.add('bx-chevron-left');
                        }
                    }
                    
                    // Update sidebar chevron icon
                    if (sidebarChevronIcon) {
                        if (isCollapsed) {
                            sidebarChevronIcon.classList.remove('bx-chevron-left');
                            sidebarChevronIcon.classList.add('bx-chevron-right');
                        } else {
                            sidebarChevronIcon.classList.remove('bx-chevron-right');
                            sidebarChevronIcon.classList.add('bx-chevron-left');
                        }
                    }
                }
            });
        });
        
        observer.observe(sidebar, { attributes: true, attributeFilter: ['class'] });
        
        // Set initial state for both icons
        const isInitiallyCollapsed = sidebar.classList.contains('collapsed');
        
        if (navbarChevronIcon) {
            if (isInitiallyCollapsed) {
                navbarChevronIcon.classList.remove('bx-chevron-left');
                navbarChevronIcon.classList.add('bx-chevron-right');
            } else {
                navbarChevronIcon.classList.remove('bx-chevron-right');
                navbarChevronIcon.classList.add('bx-chevron-left');
            }
        }
        
        if (sidebarChevronIcon) {
            if (isInitiallyCollapsed) {
                sidebarChevronIcon.classList.remove('bx-chevron-left');
                sidebarChevronIcon.classList.add('bx-chevron-right');
            } else {
                sidebarChevronIcon.classList.remove('bx-chevron-right');
                sidebarChevronIcon.classList.add('bx-chevron-left');
            }
        }
    }
});
</script>