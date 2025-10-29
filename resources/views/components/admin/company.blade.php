@php
  // Sample data based on the table structure
  $sections = [
    [
      'id' => 'tax',
      'title' => 'Tax',
      'filesDone' => 50,
      'filesTotal' => 60,
      'date' => 'March 4, 2025',
      'items' => [
        ['name' => 'Tax Returns', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-1'],
        ['name' => 'Tax Documents', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-2'],
        ['name' => 'Tax Calculations', 'date' => 'March 6, 2025', 'status' => 'Reject', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-3'],
        ['name' => 'Tax Company', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-1'],
        ['name' => 'Tax 2023', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-2'],
      ],
    ],
    [
      'id' => 'audit',
      'title' => 'Audit',
      'filesDone' => 50,
      'filesTotal' => 60,
      'date' => 'March 15, 2025',
      'items' => [
        ['name' => 'Audit Report', 'date' => 'March 15, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => 'A-1'],
        ['name' => 'Financial Statements', 'date' => 'March 16, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => 'A-2'],
        ['name' => 'Compliance Check', 'date' => 'March 17, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => 'A-3'],
        ['name' => 'Tax Calculations', 'date' => 'March 6, 2025', 'status' => 'Reject', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-3'],
        ['name' => 'Tax Company', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-1'],
        ['name' => 'Tax 2023', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-2'],
      ],
    ],
    [
      'id' => 'account',
      'title' => 'Account',
      'filesDone' => 50,
      'filesTotal' => 60,
      'date' => 'March 16, 2025',
      'items' => [
        ['name' => 'All Staff List', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => 'AC-1'],
        ['name' => 'Staff Claim', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => 'AC-2'],
        ['name' => 'Staff Expenses', 'date' => 'March 16, 2025', 'status' => 'Reject', 'files' => [], 'hasComment' => true, 'firm_index' => 'AC-3'],
        ['name' => 'Staff Inventory', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => 'AC-4'],
      ],
    ],
    [
      'id' => 'secretary',
      'title' => 'Secretary',
      'filesDone' => 50,
      'filesTotal' => 60,
      'date' => 'March 4, 2025',
      'items' => [
        ['name' => 'Secretary Report', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => false, 'firm_index' => 'S-1'],
        ['name' => 'Meeting Minutes', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => 'S-2'],
        ['name' => 'Tax Calculations', 'date' => 'March 6, 2025', 'status' => 'Reject', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-3'],
        ['name' => 'Tax Company', 'date' => 'March 4, 2025', 'status' => 'Approved', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-1'],
        ['name' => 'Tax 2023', 'date' => 'March 5, 2025', 'status' => 'Need to check', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-2'],
      ],
    ],
  ];

  // Comment threads data
  $threads = [
    'default' => [],
    'tax-0' => [
      ['id' => 1, 'from' => 'John Doe', 'time' => '10:30 AM', 'body' => 'Please review the tax returns for accuracy.', 'side' => 'right'],
      ['id' => 2, 'from' => 'Jane Smith', 'time' => '10:35 AM', 'body' => 'I\'ll review them by end of day.', 'side' => 'left'],
    ],
    'tax-1' => [
      ['id' => 3, 'from' => 'Mike Johnson', 'time' => '11:00 AM', 'body' => 'Tax documents need additional verification.', 'side' => 'left'],
    ],
    'audit-0' => [
      ['id' => 4, 'from' => 'Sarah Wilson', 'time' => '09:15 AM', 'body' => 'Audit report is ready for review.', 'side' => 'right'],
    ],
    'account-0' => [
      ['id' => 5, 'from' => 'David Brown', 'time' => '14:20 PM', 'body' => 'Staff list has been updated.', 'side' => 'right'],
    ],
    'secretary-0' => [],
  ];

  $active = [ 'taskKey' => 'default', 'title' => 'General' ];

  function getStatusColor($status) {
    switch($status) {
      case 'Approved':
        return 'bg-green-100 text-green-800';
      case 'Need to check':
        return 'bg-yellow-100 text-yellow-800';
      case 'Reject':
        return 'bg-red-100 text-red-800';
      default:
        return 'bg-gray-100 text-gray-800';
    }
  }
@endphp


<div class="w-full bg-white rounded-md shadow-sm border border-gray-200 mb-20">
  <!-- Table -->
  <div class="w-full">
    <div class='flex'>
      <div class="flex justify-end items-center p-6">
        <button type="button" class="py-1 px-3 text-[11px] inline-flex items-center rounded-[5px] bg-[#0667c8] text-white shadow-lg transition-all duration-200">
          Create
        </button>
        <button type="button" class="py-1 px-3 text-[11px] inline-flex items-center rounded-[5px] bg-red-400 text-white shadow-lg transition-all duration-200">
          Delete
        </button>
      </div>
      <div class="flex justify-end items-center p-6">
        <button type="button" class="py-1 px-3 text-[11px] inline-flex items-center rounded-[5px] bg-[#0667c8] text-white shadow-lg transition-all duration-200">
          Create
        </button>
        <button type="button" class="py-1 px-3 text-[11px] inline-flex items-center rounded-[5px] bg-red-400 text-white shadow-lg transition-all duration-200">
          Delete
        </button>
      </div>
    </div>
    <div class="dt-search w-full bg-red-300 flex justify-end">
      <label for="dt-search-0" class='text-[11px]'>Search: </label>
      <input type="search" class="dt-input border rounded-md" id="dt-search-0" placeholder="" aria-controls="section-index-table">
    </div>
    <table class="w-full">
      <thead class="bg-[#0667c8] w-full">
        <tr class=''>
        <th class="px-4 py-1 text-[11px] font-semibold uppercase tracking-wider w-24 border text-white">
            Company NAME
          </th>
          <th class="px-4 py-1 text-[11px] font-semibold uppercase tracking-wider w-24 border text-white">
            GROUP
          </th>
          <th class="px-4 py-1 text-left text-[11px] font-semibold text-white uppercase tracking-wider w-full border">
            GROUP MEMBER
          </th>
          <th class="px-3 py-1 border text-[11px] font-semibold text-white uppercase w-20">
            LATEST YEAR END
          </th>
          <th class="px-3 py-1 border text-left text-[11px] font-semibold text-white uppercase w-30">
            AUDIT STATUS
          </th>
          <th class="px-6 py-1 border text-left text-[11px] font-semibold text-white uppercase w-30">
            Reviewed By
          </th>
          
          
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @foreach ($sections as $sectionIndex => $section)
          @foreach($section['items'] as $itemIndex => $item)
            @php
              $taskId = $section['id'] . '-' . $itemIndex;
            @endphp
            <tr class="hover:bg-gray-50 transition-colors duration-150 tab-content" 
                id="content-{{ $section['id'] }}-{{ $itemIndex }}"
                style="display: {{ $sectionIndex === 0 ? 'table-row' : 'none' }}">
              <!-- Checkbox -->
              <td class="px-6 py-4 whitespace-nowrap border">
                <div class="flex items-center justify-center">
                  <div class="relative inline-flex h-6 w-11 items-center rounded-full bg-blue-600 transition-colors duration-200 ease-in-out focus-within:ring-2 focus-within:ring-blue-500 focus-within:ring-offset-2">
                    <input type="checkbox" 
                           class="sr-only peer" 
                           id="row-{{ $section['id'] }}-{{ $itemIndex }}"
                           name="permissions[{{ $section['id'] }}-{{ $itemIndex }}][]" 
                           value="access_admin"
                           onchange="updateRowStatus('{{ $section['id'] }}-{{ $itemIndex }}', this.checked)">
                    <div class="peer-checked:bg-blue-600 peer h-6 w-11 rounded-full bg-blue-600 transition-colors duration-200 ease-in-out"></div>
                    <div class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow-sm transition-transform duration-200 ease-in-out peer-checked:translate-x-5"></div>
                  </div>
                </div>
              </td>

              <!-- Firm Index -->
              <td class="px-6 py-4 whitespace-nowrap border">
                <span class="text-sm font-medium text-gray-900">{{ $item['firm_index'] }}</span>
              </td>

              <!-- Description -->
              <td class="px-6 py-4 border">
                <div class="text-sm text-gray-900">
                  <a href="#" class="hover:text-blue-600 transition-colors duration-150">
                    {{ $item['name'] }}
                  </a>
                </div>
              </td>

              <!-- Upload -->
              <td class="px-6 py-4 whitespace-nowrap border">
                <div class="border-2 border-dashed border-gray-300 rounded-md p-2 hover:border-blue-400 hover:bg-blue-50 transition-colors duration-200 cursor-pointer">
                  <span class="text-[11px] text-gray-600 text-center font-semibold">
                    Upload File
                  </span>
                </div>
              </td>

              <!-- Prepared By -->
              <td class="px-6 py-4 whitespace-nowrap border">
                <!-- <select class="border border-gray-300 rounded-md px-2 py-1 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                  <option value="">Select...</option>
                  <option value="john">John Doe</option>
                  <option value="jane">Jane Smith</option>
                  <option value="mike">Mike Johnson</option>
                </select> -->
              </td>

              <!-- Reviewed By -->
              <td class="px-6 py-4 whitespace-nowrap border">
                <!-- <select class="border border-gray-300 rounded-md px-2 py-1 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                  <option value="">Select...</option>
                  <option value="john">John Doe</option>
                  <option value="jane">Jane Smith</option>
                  <option value="mike">Mike Johnson</option>
                </select> -->
              </td>

              <!-- Signed Off By -->
              <td class="px-6 py-4 whitespace-nowrap border">
                <!-- <select class="border border-gray-300 rounded-md px-2 py-1 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                  <option value="">Select...</option>
                  <option value="john">John Doe</option>
                  <option value="jane">Jane Smith</option>
                  <option value="mike">Mike Johnson</option>
                </select> -->
              </td>

              <!-- Actions -->
              <td class="px-6 py-4 whitespace-nowrap text-center border">
                <div>
                  <!-- Action Buttons -->
                  <div class="flex items-center space-x-2">
                    <!-- Comment Button -->
                    <button type="button" 
                            class="relative p-1 text-gray-600 hover:text-blue-600 transition-colors"
                            data-open-thread
                            data-task-key="{{ $taskId }}"
                            data-title="{{ $section['title'] }} • {{ $item['name'] }}">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
                      </svg>
                      @if ($item['hasComment'])
                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                      @endif
                    </button>

                    <!-- View Button -->
                    <button type="button" class="p-1 text-gray-600 hover:text-blue-600 transition-colors">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                      </svg>
                    </button>

                    <!-- Delete Button -->
                    <button type="button" class="p-1 text-gray-600 hover:text-red-600 transition-colors">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                      </svg>
                    </button>
                  </div>
                </div>
              </td>
            </tr>
          @endforeach
        @endforeach
      </tbody>
    </table>
  </div>
</div>



<script>
(function () {
  let threads = @json($threads);
  let active = @json($active);

  function getElementsForTask(taskKey) {
    return {
      titleEl: document.getElementById(`comment-thread-${taskKey}-title`),
      messagesEl: document.getElementById(`comment-list-${taskKey}`),
      inputEl: document.getElementById(`comment-input-${taskKey}`),
      sendBtn: document.getElementById(`comment-send-${taskKey}`),
      sectionEl: document.getElementById(`comment-thread-${taskKey}`)
    };
  }

  function renderMessages(taskKey) {
    const elements = getElementsForTask(taskKey);
    if (!elements.messagesEl) return;
    
    const list = threads[taskKey] || [];
    elements.messagesEl.innerHTML = list.map(m => {
      const right = m.side === 'right';
      return `
        <div class="flex ${right ? 'justify-end' : 'justify-start'}">
          <div class="rounded-lg px-3 py-2 text-sm ${right ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-800'}">
            <div class="font-medium">${escapeHtml(m.from)}</div>
            <div>${escapeHtml(m.body)}</div>
            <div class="text-[10px] opacity-75 mt-1">${escapeHtml(m.time)}</div>
          </div>
        </div>
      `;
    }).join('');
    elements.messagesEl.scrollTop = elements.messagesEl.scrollHeight;
  }

  function openThread(taskKey, title) {
    active = { taskKey, title };
    if (!threads[taskKey]) threads[taskKey] = [];
    
    // Hide all comment sections
    document.querySelectorAll('.comment-section').forEach(section => {
      section.classList.add('hidden');
      section.classList.remove('block');
    });
    
    // Show the selected comment section
    const elements = getElementsForTask(taskKey);
    if (elements.sectionEl) {
      elements.sectionEl.classList.remove('hidden');
      elements.sectionEl.classList.add('block');
    }
    
    // Update title
    if (elements.titleEl) {
      elements.titleEl.textContent = title || 'General';
    }
    
    renderMessages(taskKey);
  }

  function sendMessage(taskKey) {
    const elements = getElementsForTask(taskKey);
    if (!elements.inputEl) return;
    
    const msg = elements.inputEl.value.trim();
    if (!msg) return;

    const now = new Date();
    const timeStr = `${now.getDate().toString().padStart(2, '0')}/${(now.getMonth() + 1).toString().padStart(2, '0')}/${now.getFullYear()} ${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}`;

    threads[taskKey].push({
      id: Date.now(),
      from: 'You',
      time: timeStr,
      body: msg,
      side: 'right'
    });

    elements.inputEl.value = '';
    renderMessages(taskKey);
  }

  function escapeHtml(s) {
    return String(s)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;')
      .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  document.addEventListener('click', function (e) {
    const t = e.target.closest('[data-open-thread]');
    if (t) {
      const key = t.getAttribute('data-task-key') || t.getAttribute('data-task') || 'default';
      const title = t.getAttribute('data-title') || 'General';
      openThread(key, title);
    }
  });

  document.addEventListener('open-thread', function (e) {
    const { taskKey, title } = e.detail;
    openThread(taskKey, title);
  });

  const allTaskKeys = [
    'default', 
    'tax-0', 'tax-1', 'tax-2', 'tax-3', 'tax-4',
    'audit-0', 'audit-1', 'audit-2', 'audit-3', 'audit-4', 'audit-5',
    'account-0', 'account-1', 'account-2', 'account-3',
    'secretary-0', 'secretary-1', 'secretary-2', 'secretary-3', 'secretary-4'
  ];
  
  allTaskKeys.forEach(taskKey => {
    const elements = getElementsForTask(taskKey);
    
    if (elements.sendBtn) {
      elements.sendBtn.addEventListener('click', () => sendMessage(taskKey));
    }
    
    if (elements.inputEl) {
      elements.inputEl.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
          e.preventDefault();
          sendMessage(taskKey);
        }
      });
    }
  });

  allTaskKeys.forEach(taskKey => {
    renderMessages(taskKey);
  });
  
  openThread(active.taskKey, active.title);
})();

function switchTab(tabId) {
  // Hide all tab contents
  document.querySelectorAll('.tab-content').forEach(content => {
    content.style.display = 'none';
  });
  
  // Remove active state from all tabs
  document.querySelectorAll('[id^="tab-"]').forEach(tab => {
    tab.classList.remove('bg-blue-600', 'text-white');
    tab.classList.add('bg-white', 'text-slate-500');
  });
  
  // Show selected tab content
  const selectedRows = document.querySelectorAll(`[id^="content-${tabId}-"]`);
  selectedRows.forEach(row => {
    row.style.display = 'table-row';
  });
  
  // Add active state to selected tab
  const activeTab = document.getElementById('tab-' + tabId);
  activeTab.classList.remove('bg-white', 'text-slate-500');
  activeTab.classList.add('bg-blue-600', 'text-white');
}

function toggleAllRows(masterCheckbox) {
  const isChecked = masterCheckbox.checked;
  const visibleRows = document.querySelectorAll('.tab-content[style*="table-row"] input[type="checkbox"]');
  
  visibleRows.forEach(checkbox => {
    checkbox.checked = isChecked;
    const rowId = checkbox.id.replace('row-', '');
    updateRowStatus(rowId, isChecked);
  });
}

function updateRowStatus(rowId, isChecked) {
  const row = document.querySelector(`#row-${rowId}`).closest('tr');
  
  if (isChecked) {
    row.classList.add('bg-blue-50', 'border-blue-200');
    row.classList.remove('bg-white');
  } else {
    row.classList.remove('bg-blue-50', 'border-blue-200');
    row.classList.add('bg-white');
  }
}

// Initialize all checkboxes
document.addEventListener('DOMContentLoaded', function() {
  const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
  checkboxes.forEach(checkbox => {
    const rowId = checkbox.id.replace('row-', '');
    updateRowStatus(rowId, checkbox.checked);
  });
});
</script>