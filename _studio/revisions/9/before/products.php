<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title'       => 'Our Products',
    'description' => 'Explore our wide range of grocery products.',
    'slug'        => 'products',
];
include '_partials/header.php';
?>

<!-- Products Section -->
<section class="py-20 bg-gray-50" data-reveal>
  <div class="max-w-7xl mx-auto px-6">
    <h1 class="text-4xl font-bold tracking-tight text-gray-900 mb-8 text-center">Our Products</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <!-- Product Card -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm_dark-text.png" alt="Golden Croissant" class="w-full h-48 object-cover rounded mb-4">
        <h2 class="text-xl font-bold mb-2">Golden Croissant</h2>
        <p class="text-gray-600 mb-2">Buttery and flaky croissant, perfect for any time of the day.</p>
        <p class="text-lg font-bold text-gray-900">$3.50</p>
      </div>
      <!-- Repeat for other products -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest Loaf" class="w-full h-48 object-cover rounded mb-4">
        <h2 class="text-xl font-bold mb-2">Harvest Loaf</h2>
        <p class="text-gray-600 mb-2">A wholesome loaf made from the finest grains.</p>
        <p class="text-lg font-bold text-gray-900">$5.00</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md">
        <img src="/assets/library/gallery/vs-gal_glazed-bun_food-bakery_warm_dark-text.png" alt="Glazed Bun" class="w-full h-48 object-cover rounded mb-4">
        <h2 class="text-xl font-bold mb-2">Glazed Bun</h2>
        <p class="text-gray-600 mb-2">Sweet and soft bun with a shiny glaze on top.</p>
        <p class="text-lg font-bold text-gray-900">$2.25</p>
      </div>
    </div>
  </div>
</section>

<?php include '_partials/footer.php'; ?>