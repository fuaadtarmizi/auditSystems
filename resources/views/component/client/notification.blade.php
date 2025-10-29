@php
  // Dummy notification data
  $notifications = [
    [
      'id' => 1,
      'type' => 'alert',
      'title' => 'Alert Notification',
      'message' => 'I cant convert my file into PDF, Please check a look asap',
      'from' => 'Head Manager',
      'time' => '23/8/2025 14:32',
      'unread' => true
    ],
    [
      'id' => 2,
      'type' => 'info',
      'title' => 'Info Notification',
      'message' => 'Tax documents have been reviewed and approved',
      'from' => 'Staff',
      'time' => '23/8/2025 15:45',
      'unread' => true
    ],
  ];
@endphp

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
  <!-- Header -->
  <div class="px-4 py-3 border-b border-gray-200">
    <h3 class="text-lg font-semibold text-gray-900">NOTIFICATION</h3>
  </div>

  <!-- Notifications List -->
  <div class="h-50 overflow-y-auto">
    @foreach ($notifications as $notification)
      <div class="px-4 py-3 border-b border-gray-100 hover:bg-gray-50 transition-colors cursor-pointer {{ $notification['unread'] ? 'bg-blue-50' : '' }}">
        <div class="flex items-start space-x-3">
          <!-- Icon -->
          <div class="flex-shrink-0">
            @if ($notification['type'] === 'alert')
              <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
              </div>
            @elseif ($notification['type'] === 'info')
              <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
              </div>
            @else
              <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
              </div>
            @endif
          </div>

          <!-- Content -->
          <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between">
              <p class="text-sm font-medium text-gray-900">{{ $notification['title'] }}</p>
              <p class="text-xs text-gray-500">{{ $notification['time'] }}</p>
            </div>
            
            <div class="mt-1 flex items-center space-x-2">
              <div class="w-4 h-4 bg-yellow-400 rounded flex items-center justify-center">
                <span class="text-xs font-bold text-white">J</span>
              </div>
              <span class="text-xs text-gray-600">From : {{ $notification['from'] }}</span>
            </div>
            
            <p class="mt-2 text-sm text-gray-700">{{ $notification['message'] }}</p>
          </div>

          <!-- Action Icon -->
          <div class="flex-shrink-0">
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Footer -->
  <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
    <button class="text-sm text-blue-600 hover:text-blue-800 font-medium">
      View All Notifications
    </button>
  </div>
</div>
