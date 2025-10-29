@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/adminLayout')
@section('title', 'Admin')

@section('content')
<div class="">
  <div class="py-4">
    <h2 class="text-2xl text-slate-600 font-semibold">Developer setting</h2>
    <p class="text-slate-500">This site is used for developer</p>
  </div>

  <div class="w-full h-[500px] border border-slate-200 rounded-lg shadow
              bg-gradient-to-r from-cyan-50 to-white hover:bg-cyan-100">
    <!-- Center everything in the box -->
    <div class="h-full flex flex-col items-center justify-center gap-4 text-center">
      <div class="text-xl font-semibold text-slate-700 tracking-wide">
        &lt;/&gt; Developer &lt;/&gt;
      </div>
      <button class="bg-slate-600 hover:bg-slate-700 text-white px-6 py-2 rounded-md">
        Login
      </button>
    </div>
  </div>
</div>

@endsection
