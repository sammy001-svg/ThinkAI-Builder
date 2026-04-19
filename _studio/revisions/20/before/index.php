<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title'       => 'Welcome',
    'description' => "Welcome to ThinkAI Grocery - Your one-stop shop for fresh produce and more.",
    'slug'        => 'home',
];
include '_partials/header.php';
?>

<!-- Hero Section with Carousel -->
<section class="relative min-h-[80vh] overflow-hidden" style="background-image: url(/assets/library/backgrounds/vs-bg_golden-clouds_atmosphere_warm_light_dark-text.png); background-size: cover; background-position: center;">
  <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/30 to-black/50"></div>
  <div class="relative z-10 flex justify-center items-center h-full">
    <div class="carousel w-full max-w-5xl">
      <div class="carousel-inner">
        <!-- Carousel items -->
        <div class="carousel-item active">
          <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm_dark-text.png" class="w-full h-[300px] object-cover" alt="Golden Croissant">
          <div class="carousel-caption text-white">
            <h2 class="text-4xl font-bold">Golden Croissant</h2>
            <p>A delightful buttery taste</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" class="w-full h-[300px] object-cover" alt="Harvest Loaf">
          <div class="carousel-caption text-white">
            <h2 class="text-4xl font-bold">Harvest Loaf</h2>
            <p>A wholesome choice</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="/assets/library/gallery/vs-gal_cafe-cortado_food-coffee_dark_light-text.png" class="w-full h-[300px] object-cover" alt="Cafe Cortado">
          <div class="carousel-caption text-white">
            <h2 class="text-4xl font-bold">Cafe Cortado</h2>
            <p>Perfect morning brew</p>
          </div>
        </div>
      </div>
      <!-- Controls -->
      <button class="carousel-control-prev" onclick="prevSlide()">❮</button>
      <button class="carousel-control-next" onclick="nextSlide()">❯</button>
    </div>
  </div>
</section>

<!-- Products Section -->
<section class="py-24 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-bold text-center mb-8">Our Featured Products</h2>
    <div class="grid md:grid-cols-3 gap-8">
      <div class="bg-white p-6 shadow-md">
        <img src="/assets/library/gallery/vs-gal_goldencroissant_food-bakery_warm_dark-text.png" alt="Golden Croissant" class="w-full h-48 object-cover mb-4">
        <h3 class="text-xl font-bold mb-2">Golden Croissant</h3>
        <p class="text-gray-600 mb-4">A delightful buttery taste.</p>
        <button class="bg-primary text-white py-2 px-4 rounded-lg transition-colors duration-300 hover:bg-primary-dark w-full">Buy Now</button>
      </div>
      <div class="bg-white p-6 shadow-md">
        <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest Loaf" class="w-full h-48 object-cover mb-4">
        <h3 class="text-xl font-bold mb-2">Harvest Loaf</h3>
        <p class="text-gray-600 mb-4">A wholesome choice.</p>
        <button class="bg-primary text-white py-2 px-4 rounded-lg transition-colors duration-300 hover:bg-primary-dark w-full">Buy Now</button>
      </div>
      <div class="bg-white p-6 shadow-md">
        <img src="/assets/library/gallery/vs-gal_cafe-cortado_food-coffee_dark_light-text.png" alt="Cafe Cortado" class="w-full h-48 object-cover mb-4">
        <h3 class="text-xl font-bold mb-2">Cafe Cortado</h3>
        <p class="text-gray-600 mb-4">Perfect morning brew.</p>
        <button class="bg-primary text-white py-2 px-4 rounded-lg transition-colors duration-300 hover:bg-primary-dark w-full">Buy Now</button>
      </div>
    </div>
  </div>
</section>

<?php include '_partials/footer.php'; ?>