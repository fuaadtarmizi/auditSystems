{{-- Example usage of the progress bar component --}}

<div class="p-6 space-y-6">
  <h2 class="text-2xl font-bold text-gray-800 mb-6">Progress Bar Examples</h2>
  
  {{-- Basic progress bar --}}
  <div class="bg-white p-4 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4">Basic Progress Bar</h3>
    @include('component.client.progress-bar', [
      'value' => 75,
      'max' => 100,
      'label' => 'Project Completion'
    ])
  </div>
  
  {{-- Different colors --}}
  <div class="bg-white p-4 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4">Different Colors</h3>
    <div class="space-y-4">
      @include('component.client.progress-bar', [
        'value' => 60,
        'max' => 100,
        'label' => 'Green Progress',
        'color' => 'green'
      ])
      
      @include('component.client.progress-bar', [
        'value' => 30,
        'max' => 100,
        'label' => 'Red Progress',
        'color' => 'red'
      ])
      
      @include('component.client.progress-bar', [
        'value' => 90,
        'max' => 100,
        'label' => 'Purple Progress',
        'color' => 'purple'
      ])
    </div>
  </div>
  
  {{-- Different sizes --}}
  <div class="bg-white p-4 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4">Different Sizes</h3>
    <div class="space-y-4">
      @include('component.client.progress-bar', [
        'value' => 50,
        'max' => 100,
        'label' => 'Small',
        'size' => 'sm'
      ])
      
      @include('component.client.progress-bar', [
        'value' => 50,
        'max' => 100,
        'label' => 'Medium (Default)',
        'size' => 'md'
      ])
      
      @include('component.client.progress-bar', [
        'value' => 50,
        'max' => 100,
        'label' => 'Large',
        'size' => 'lg'
      ])
      
      @include('component.client.progress-bar', [
        'value' => 50,
        'max' => 100,
        'label' => 'Extra Large',
        'size' => 'xl'
      ])
    </div>
  </div>
  
  {{-- Animated progress bar --}}
  <div class="bg-white p-4 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4">Animated Progress Bar</h3>
    @include('component.client.progress-bar', [
      'value' => 84.75,
      'max' => 100,
      'label' => 'GA Audit Procedure',
      'color' => 'green',
      'animated' => true
    ])
  </div>
  
  {{-- Without label --}}
  <div class="bg-white p-4 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4">Without Label</h3>
    @include('component.client.progress-bar', [
      'value' => 65,
      'max' => 100,
      'showPercentage' => true
    ])
  </div>
</div>
