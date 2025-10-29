@php
  $introCards = [
    [
      'title' => 'Welcome to',
      'brand' => 'Docu+',
      'image' => asset('assets/img/pcman.png')
    ]
  ];
@endphp

<div class="">
  <!-- Carousel Container -->
  <div class="relative">
    <!-- Slides -->
    <div id="intro-carousel" class="pl-10 flex transition-transform duration-500 ease-in-out">
      @foreach($introCards as $index => $card)
        <div class="w-full flex-shrink-0 flex items-center h-full" >
          <div class="flex-1">
            <!-- Text Content -->
            <div class="max-w-md ">
              <h1 class="text-4xl font-bold text-blue-600 mb-2">
                {{ $card['title'] }}
              </h1>
              <div class="flex items-center mb-4 ">
                <span class="text-4xl font-bold text-blue-800">{{ $card['brand'] }}</span>
              </div>
            </div>
          </div>
          
          <!-- Image Section -->
          <div class="flex-1 justify-center">
            <div class="">
              <img 
                src="{{ $card['image'] }}" 
                alt="{{ $card['title'] }} {{ $card['brand'] }}"
                class="w-full h-full object-cover"
              />
            </div>
          </div>
        </div>
      @endforeach
    </div>
    
    <!-- Navigation Arrows -->
    <button 
      id="prev-btn" 
      class="absolute top-1/2">
      <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path>
      </svg>
    </button>
    
    <button 
      id="next-btn" 
      class="absolute right-4 top-1/2">
      <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
      </svg>
    </button>
  </div>
  
  <!-- Dots Indicator -->
  
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const carousel = document.getElementById('intro-carousel');
  const prevBtn = document.getElementById('prev-btn');
  const nextBtn = document.getElementById('next-btn');
  const dots = document.querySelectorAll('.intro-dot');
  
  let currentSlide = 0;
  const totalSlides = {{ count($introCards) }};
  
  function updateCarousel() {
    const translateX = -currentSlide * 100;
    carousel.style.transform = `translateX(${translateX}%)`;
    
    // Update dots
    dots.forEach((dot, index) => {
      dot.classList.toggle('bg-blue-600', index === currentSlide);
      dot.classList.toggle('bg-gray-300', index !== currentSlide);
    });
  }
  
  function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    updateCarousel();
  }
  
  function prevSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    updateCarousel();
  }
  
  // Event listeners
  nextBtn.addEventListener('click', nextSlide);
  prevBtn.addEventListener('click', prevSlide);
  
  // Dot navigation
  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      currentSlide = index;
      updateCarousel();
    });
  });
  
  // Auto-play (optional)
  setInterval(nextSlide, 5000);
});
</script>
