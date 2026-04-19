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
  <div class="relative z-10 max-w-5xl mx-auto px-6 py-24 text-center text-white">
    <h1 class="text-5xl font-bold tracking-tight mb-8" style="text-shadow: 0 2px 20px rgba(0,0,0,0.3);">Discover the Freshness of ThinkAI Grocery</h1>
    <p class="text-lg leading-relaxed max-w-2xl mx-auto mb-12">Find everything you need for your daily essentials with our wide range of grocery products, delivered straight to your door.</p>
    <div class="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest Loaf - Freshly baked bread" class="w-full h-48 object-cover">
          <div class="carousel-caption">Harvest Loaf - Freshly baked bread</div>
        </div>
        <div class="carousel-item">
          <img src="/assets/library/gallery/vs-gal_marble-latte_food-coffee_light-dark-text.png" alt="Marble Latte - Perfect morning coffee" class="w-full h-48 object-cover">
          <div class="carousel-caption">Marble Latte - Perfect morning coffee</div>
        </div>
        <div class="carousel-item">
          <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm-dark-text.png" alt="Golden Croissant - Delicious and flaky" class="w-full h-48 object-cover">
          <div class="carousel-caption">Golden Croissant - Delicious and flaky</div>
        </div>
      </div>
      <button class="carousel-control-prev" aria-label="Previous slide">&#8249;</button>
      <button class="carousel-control-next" aria-label="Next slide">&#8250;</button>
    </div>
  </div>
</section>

<!-- Remaining Content Here -->

<?php include '_partials/footer.php'; ?>