<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title'       => 'Our Products',
    'description' => 'Explore our range of high-quality grocery products.',
    'slug'        => 'products',
];
include '_partials/header.php';
?>

<!-- Hero Section -->
<section class="relative overflow-hidden" style="background-image: url(/assets/library/backgrounds/vs-bg_golden-clouds_atmosphere_warm_light_dark-text.png); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/30 to-black/50"></div>
    <div class="relative z-10 py-24 text-center text-white">
        <h1 class="text-5xl font-bold" style="text-shadow: 0 2px 20px rgba(0,0,0,0.3);">Our Products</h1>
        <p class="mt-4 text-lg">Discover fresh produce, organic products, and more at ThinkAI Grocery.</p>
    </div>
</section>

<!-- Products Grid -->
<section class="py-20 bg-gray-50" data-reveal>
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl font-bold tracking-tight mb-8">Featured Products</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Product 1 -->
            <article class="bg-white p-6 rounded-lg shadow-md">
                <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm_dark-text.png" alt="Golden Croissant" class="w-full h-48 object-cover mb-4 rounded">
                <h3 class="text-xl font-bold mb-2">Golden Croissant</h3>
                <p class="text-gray-600">Flaky and buttery croissants baked to perfection.</p>
                <p class="mt-2 font-bold text-lg">$3.50</p>
            </article>
            <!-- Product 2 -->
            <article class="bg-white p-6 rounded-lg shadow-md">
                <img src="/assets/library/gallery/vs-gal_crusty-loaf_food-bakery_dark_light-text.png" alt="Crusty Loaf" class="w-full h-48 object-cover mb-4 rounded">
                <h3 class="text-xl font-bold mb-2">Crusty Loaf</h3>
                <p class="text-gray-600">Artisan sourdough bread with a crunchy crust.</p>
                <p class="mt-2 font-bold text-lg">$4.00</p>
            </article>
            <!-- Product 3 -->
            <article class="bg-white p-6 rounded-lg shadow-md">
                <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest Loaf" class="w-full h-48 object-cover mb-4 rounded">
                <h3 class="text-xl font-bold mb-2">Harvest Loaf</h3>
                <p class="text-gray-600">Nutty whole grain bread rich with seeds.</p>
                <p class="mt-2 font-bold text-lg">$5.00</p>
            </article>
        </div>
    </div>
</section>

<?php include '_partials/footer.php'; ?>