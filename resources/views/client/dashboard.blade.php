@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/layoutMaster')
@section('title', 'Client Dashboard')

@php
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
        ['name' => 'Tax Calculations', 'date' => 'March 6, 2025', 'status' => 'Pending', 'files' => [], 'hasComment' => false, 'firm_index' => 'J-3'],
      ]
    ],
    [
      'id' => 'audit',
      'title' => 'Audit',
      'filesDone' => 30,
      'filesTotal' => 45,
      'date' => 'March 5, 2025',
      'items' => [
        ['name' => 'Audit Report', 'date' => 'March 5, 2025', 'status' => 'In Progress', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-4'],
        ['name' => 'Financial Statements', 'date' => 'March 6, 2025', 'status' => 'Completed', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-5'],
        ['name' => 'Compliance Check', 'date' => 'March 7, 2025', 'status' => 'Pending', 'files' => [], 'hasComment' => false, 'firm_index' => 'J-6'],
      ]
    ],
    [
      'id' => 'account',
      'title' => 'Account',
      'filesDone' => 25,
      'filesTotal' => 35,
      'date' => 'March 6, 2025',
      'items' => [
        ['name' => 'All Staff List', 'date' => 'March 6, 2025', 'status' => 'Completed', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-7'],
        ['name' => 'Staff Claim', 'date' => 'March 7, 2025', 'status' => 'In Progress', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-8'],
        ['name' => 'Staff Expenses', 'date' => 'March 8, 2025', 'status' => 'Pending', 'files' => [], 'hasComment' => false, 'firm_index' => 'J-9'],
        ['name' => 'Staff Inventory', 'date' => 'March 9, 2025', 'status' => 'Pending', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-10'],
      ]
    ],
    [
      'id' => 'secretary',
      'title' => 'Secretary',
      'filesDone' => 15,
      'filesTotal' => 20,
      'date' => 'March 7, 2025',
      'items' => [
        ['name' => 'Secretary Report', 'date' => 'March 7, 2025', 'status' => 'Completed', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-11'],
        ['name' => 'Meeting Minutes', 'date' => 'March 8, 2025', 'status' => 'In Progress', 'files' => [], 'hasComment' => true, 'firm_index' => 'J-12'],
      ]
    ]
  ];

  $cards = [
    [
      'title'        => 'Tax',
      'engagement'   => ['value' => 15, 'total' => 45],
      'completed_pct'=> 33,
      'pending_pct'  => 33.3,
    ],
    [
      'title'        => 'Audit',
      'engagement'   => ['value' => 20, 'total' => 56],
      'completed_pct'=> 45,
      'pending_pct'  => 20,
    ],
    [
      'title'        => 'Account',
      'engagement'   => ['value' => 32, 'total' => 54],
      'completed_pct'=> 55,
      'pending_pct'  => 25,
    ],
    [
      'title'        => 'Secretary',
      'engagement'   => ['value' => 26, 'total' => 42],
      'completed'=> 62,
      'pending'  => 18,
    ],
  ];

@endphp

@section('content')
<main id="dashboard-main" class="w-full p-1 md:p-6 ">
    <div class="grid grid-cols-1 md:grid-cols-13 gap-4 md:gap-5 ">
      <div class="md:col-span-10 flex flex-col gap-4 ">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          @include('component.client.stat-card', ['cards' => $cards])
        </div>
        <div class="w-full ">
          @includeIf('component.client.engagement3')
        </div>
      </div>
    </div>
</main>

@endsection