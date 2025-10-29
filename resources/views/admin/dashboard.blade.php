@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Admin Dashboard')

@section('content')
<main id="dashboard-main" class="w-full p-1 md:p-6 min-h-screen">
  <div class="grid grid-cols-1 lg:grid-cols-6 gap-4">
    
    <!-- Left Section - Main Cards (3 columns) -->
    <div class="lg:col-span-5 space-y-4">
      
      <!-- Top Row -->
      <div class="grid grid-cols-1 gap-4">
        <!-- DB connection card -->
        <div class="col-span-3 bg-white rounded-lg shadow-sm px-4 py-2">
            @includeIf('components.admin.systems-health')
        </div>
         
      </div>
      <!-- Middle Row -->
      <div class="grid grid-cols-5 gap-4">
        <!-- intro docuplus card -->
        <div class="col-span-2 bg-white rounded-lg shadow-sm">
            @includeIf('components.admin.intro')
        </div>
        
        <!-- Archiving File card -->
        <div class="col-span-1 bg-white rounded-lg shadow-sm flex flex-col">
          <div class=''>
            @includeIf('components.admin.archive-file')
          </div>
        </div>
        
        <!-- storage capacity card -->
        <div class="col-span-2 bg-white rounded-lg shadow-sm p-6 ">
          <div class=''>
            @includeIf('components.admin.condition')
          </div>
        </div>
      </div>

      <!-- Bottom Large Card -->
      <div class="bg-white rounded-lg shadow-sm p-6 h-96">
        <div>
          @includeIf('components.admin.company')
        </div>
      </div>
    </div>
    
    <!-- Right Section - Sidebar -->
    <div class="lg:col-span-1">
      
      <!-- Combined Cyber Security and Suggestion card -->
      <div class="bg-white rounded-lg shadow-sm p-6 h-full">
        <h3 class="text-base font-medium text-gray-800 mb-6">Cyber Security or Log</h3>
        
        <!-- Empty space for Cyber Security content -->
        <div class="mb-8 flex-1">
          <!-- Empty content area -->
        </div>
        
        <!-- Suggestion section -->
        <div>
          <h3 class="text-base font-bold text-gray-800 mb-4">suggestion</h3>
          <ul class="text-sm text-gray-600 space-y-2">
            <li class="flex items-start">
              <span class="mr-2">•</span>
              <span>allow why the person login 3time but still fail</span>
            </li>
            <li class="flex items-start">
              <span class="mr-2">•</span>
              <span>issue with magic link/click but still not login</span>
            </li>
            <li class="flex items-start">
              <span class="mr-2">•</span>
              <span>login with anonymous status</span>
            </li>
            <li class="flex items-start">
              <span class="mr-2">•</span>
              <span>client portal try to login at firm or admin portal</span>
            </li>
            <li class="flex items-start">
              <span class="mr-2">•</span>
              <span>Setting log</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
