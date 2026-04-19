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
<section class="relative overflow-hidden h-96" style="background-image: url(/assets/library/backgrounds/vs-bg_golden-clouds_atmosphere_warm_light_dark-text.png); background-size: cover; background-position: center;">
  <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/30 to-black/50"></div>
  <div class="relative z-10 flex items-center justify-center h-full">
    <div class="carousel w-full max-w-7xl mx-auto">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest Loaf" class="object-cover w-full h-96">
          <div class="carousel-caption text-white text-shadow-lg">
            <h2 class="text-3xl font-bold mb-2">Fresh Baked Bread</h2>
            <p>Enjoy our artisanal sourdough, fresh out of the oven.</p>
          </div>
        </div>
        <!-- Add additional carousel items here if needed -->
      </div>
      <!-- Carousel Controls -->
      <button class="carousel-control-prev" onclick="prevSlide()">&#10094;</button>
      <button class="carousel-control-next" onclick="nextSlide()">&#10095;</button>
    </div>
  </div>
</section>

<!-- Products Section -->
<section class="py-20 bg-gray-50" data-reveal>
  <div class="max-w-7xl mx-auto px-6">
    <h1 class="text-4xl font-bold tracking-tight">Our Products</h1>
    <p class="mt-4 text-lg text-gray-600 max-w-2xl">Explore our range of fresh produce and grocery items.</p>
    <div class="mt-8 grid md:grid-cols-3 gap-8">
      <!-- Product Card -->
      <div class="p-6 bg-white rounded-lg shadow-md" data-reveal>
        <img src="/assets/library/gallery/vs-gal_cafe-cortado_food-coffee_dark_light-text.png" alt="Cafe Cortado" class="mb-4 rounded object-cover w-full h-48">
        <h2 class="text-xl font-bold mb-2">Cafe Cortado</h2>
        <p class="text-gray-600 mb-4">Rich espresso with a touch of milk.</p>
        <div class="font-semibold text-gray-900 mb-4">$3.50</div>
        <a href="#" class="inline-block bg-primary text-white py-2 px-4 rounded hover:bg-primary-dark transition-colors">Buy Now</a>
      </div>
      <!-- Repeat product cards as needed -->
    </div>
  </div>
</section>

<?php include '_partials/footer.php'; ?>