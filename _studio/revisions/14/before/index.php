```php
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
<section class="relative overflow-hidden" style="background-image: url('/assets/library/backgrounds/vs-bg_golden-clouds_atmosphere_warm_light_dark-text.png'); background-size: cover; background-position: center; min-height: 400px;">
    <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/30 to-black/50"></div>
    <div class="relative z-10 carousel" id="homepage-carousel">
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <img src="/assets/library/gallery/vs-gal_crusty-loaf_food-bakery_dark_light-text.png" alt="Crusty loaf of bread" class="w-full h-full object-cover">
                <div class="carousel-caption">
                    <h2 class="text-3xl text-white font-bold">Fresh Bread</h2>
                    <p>Delicious artisan breads baked daily</p>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item">
                <img src="/assets/library/gallery/vs-gal_glazed-bun_food-bakery_warm_dark-text.png" alt="Glazed bun" class="w-full h-full object-cover">
                <div class="carousel-caption">
                    <h2 class="text-3xl text-white font-bold">Sweet Treats</h2>
                    <p>Indulge in our delectable pastries</p>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item">
                <img src="/assets/library/gallery/vs-gal_cafe-cortado_food-coffee_dark_light-text.png" alt="Cafe cortado coffee" class="w-full h-full object-cover">
                <div class="carousel-caption">
                    <h2 class="text-3xl text-white font-bold">Perfect Coffee</h2>
                    <p>Your daily dose of freshly brewed coffee</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" onclick="previousSlide()">&#10094;</button>
        <button class="carousel-control-next" onclick="nextSlide()">&#10095;</button>
    </div>
</section>

<!-- Main Content -->
<section class="py-20 bg-gray-50" data-reveal>
  <div class="max-w-7xl mx-auto px-6">
    <h1 class="text-4xl font-bold tracking-tight">Welcome to ThinkAI Grocery</h1>
    <p class="mt-4 text-lg text-gray-600 max-w-2xl">Your one-stop shop for fresh produce and more.</p>

    <!-- Featured Products Section -->
    <div class="mt-8 grid md:grid-cols-3 gap-8">

      <!-- Sample Product Card -->
      <div class="bg-white p-6 shadow-md rounded-lg">
        <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest loaf" class="w-full h-48 object-cover rounded mb-4">
        <h3 class="text-xl font-semibold text-gray-900 mb-2">Harvest Loaf</h3>
        <p class="text-gray-600 mb-4">Enjoy our finest whole grain bread.</p>
        <div class="flex justify-between items-center">
          <span class="text-lg font-bold">$5.99</span>
          <a href="#" class="inline-block bg-primary text-white py-2 px-4 rounded hover:bg-primary-dark transition-colors">Buy Now</a>
        </div>
      </div>

      <!-- Other products would be listed similarly -->
      <!-- ... -->

    </div>
  </div>
</section>

<?php include '_partials/footer.php'; ?>
```