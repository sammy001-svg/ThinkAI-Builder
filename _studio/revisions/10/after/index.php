<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title'       => 'Welcome',
    'description' => "Welcome to ThinkAI Grocery - Your one-stop shop for fresh produce and more.",
    'slug'        => 'home',
];
include '_partials/header.php';
?>

<!-- Hero Section -->
<section class="relative overflow-hidden bg-gray-50 py-24">
  <div class="max-w-7xl mx-auto px-6" data-reveal>
    <h1 class="text-5xl font-bold tracking-tight text-center text-gray-800">ThinkAI Grocery</h1>
    <p class="mt-4 text-lg text-gray-600 text-center">Fresh produce delivered to your doorstep.</p>
  </div>
</section>

<!-- Product Section -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-6" data-reveal>
    <h2 class="text-4xl font-bold tracking-tight mb-8 text-center">Featured Products</h2>
    <div class="grid md:grid-cols-3 gap-8">
      <!-- Product Card -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest Loaf" class="w-full h-48 object-cover mb-4 rounded">
        <h3 class="text-xl font-semibold mb-2">Harvest Loaf</h3>
        <p class="text-gray-600 mb-4">A perfect blend of grains for a wholesome taste.</p>
        <p class="text-lg font-bold">$3.50</p>
        <a href="#" class="inline-block bg-primary text-white py-2 px-4 rounded-lg hover:bg-primary-dark transition-colors mt-4">Buy Now</a>
      </div>
      <!-- Additional sample product cards -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm_dark-text.png" alt="Golden Croissant" class="w-full h-48 object-cover mb-4 rounded">
        <h3 class="text-xl font-semibold mb-2">Golden Croissant</h3>
        <p class="text-gray-600 mb-4">Flaky, buttery croissant perfect for breakfast.</p>
        <p class="text-lg font-bold">$2.00</p>
        <a href="#" class="inline-block bg-primary text-white py-2 px-4 rounded-lg hover:bg-primary-dark transition-colors mt-4">Buy Now</a>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md">
        <img src="/assets/library/gallery/vs-gal_glazed-bun_food-bakery_warm_dark-text.png" alt="Glazed Bun" class="w-full h-48 object-cover mb-4 rounded">
        <h3 class="text-xl font-semibold mb-2">Glazed Bun</h3>
        <p class="text-gray-600 mb-4">Sweet buns with a shiny glaze for a delightful treat.</p>
        <p class="text-lg font-bold">$1.80</p>
        <a href="#" class="inline-block bg-primary text-white py-2 px-4 rounded-lg hover:bg-primary-dark transition-colors mt-4">Buy Now</a>
      </div>
    </div>
  </div>
</section>

<?php include '_partials/footer.php'; ?>