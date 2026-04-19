<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title'       => 'Our Products',
    'description' => "Explore a variety of fresh produce, dairy, and pantry essentials at ThinkAI Grocery.",
    'slug'        => 'products',
];
include '_partials/header.php';
?>

<!-- Products Grid Section -->
<section class="py-20 bg-gray-50" data-reveal>
  <div class="max-w-7xl mx-auto px-6">
    <h1 class="text-4xl font-bold tracking-tight mb-8">Our Products</h1>
    <div class="grid md:grid-cols-3 gap-8">

      <!-- Sample Product 1 -->
      <div class="bg-white p-6 rounded-lg shadow-md" data-reveal-stagger>
        <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm_dark-text.png" alt="Golden Croissant" class="w-full h-48 object-cover rounded mb-4">
        <h2 class="text-xl font-bold mb-2">Golden Croissant</h2>
        <p class="text-gray-600 mb-2">$2.99</p>
        <p class="text-gray-600">Buttery and flaky croissants, perfect for breakfast or a snack.</p>
      </div>

      <!-- Sample Product 2 -->
      <div class="bg-white p-6 rounded-lg shadow-md" data-reveal-stagger>
        <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest Loaf" class="w-full h-48 object-cover rounded mb-4">
        <h2 class="text-xl font-bold mb-2">Harvest Loaf</h2>
        <p class="text-gray-600 mb-2">$4.50</p>
        <p class="text-gray-600">Freshly baked wholegrain bread, made with organic ingredients.</p>
      </div>

      <!-- Sample Product 3 -->
      <div class="bg-white p-6 rounded-lg shadow-md" data-reveal-stagger>
        <img src="/assets/library/gallery/vs-gal_marble-latte_food-coffee_light_dark-text.png" alt="Marble Latte" class="w-full h-48 object-cover rounded mb-4">
        <h2 class="text-xl font-bold mb-2">Marble Latte</h2>
        <p class="text-gray-600 mb-2">$3.75</p>
        <p class="text-gray-600">Creamy latte with a hint of vanilla and a drizzle of chocolate syrup.</p>
      </div>

    </div>
  </div>
</section>

<?php include '_partials/footer.php'; ?>