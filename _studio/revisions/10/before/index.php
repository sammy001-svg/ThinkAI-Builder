<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title' => 'Welcome',
    'description' => 'Welcome to ThinkAI Grocery - your one-stop shop for fresh produce and more.',
    'slug' => 'home',
];
include '_partials/header.php';
?>

<!-- Hero Section -->
<section class="relative overflow-hidden py-24" style="background-image: url(/assets/library/backgrounds/vs-bg_golden-clouds_atmosphere_warm_light_dark-text.png); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/30 to-black/50"></div>
    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl font-bold" style="text-shadow: 0 2px 20px rgba(0,0,0,0.3);">Fresh Groceries Delivered To Your Doorstep</h1>
        <p class="mt-4 text-lg">Choose the best quality groceries from our vast selection.</p>
    </div>
</section>

<!-- Products Section -->
<section class="py-24 bg-gray-50" data-reveal>
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl font-bold tracking-tight text-center mb-8">Our Products</h2>
        <div class="grid gap-8 md:grid-cols-3">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm_dark-text.png" alt="Golden Croissant" class="w-full h-48 object-cover mb-4 rounded">
                <h3 class="text-xl font-bold mb-2">Golden Croissant</h3>
                <p class="text-gray-600">Freshly baked buttery croissant, perfect for your breakfast.</p>
                <p class="font-bold text-lg mt-2">$2.50</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest Loaf" class="w-full h-48 object-cover mb-4 rounded">
                <h3 class="text-xl font-bold mb-2">Harvest Loaf</h3>
                <p class="text-gray-600">Organic multigrain loaf, rich in fiber and nutrients.</p>
                <p class="font-bold text-lg mt-2">$30.00</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <img src="/assets/library/gallery/vs-gal_powdered-profiteroles_food-patisserie_light_dark-text.png" alt="Powdered Profiteroles" class="w-full h-48 object-cover mb-4 rounded">
                <h3 class="text-xl font-bold mb-2">Powdered Profiteroles</h3>
                <p class="text-gray-600">Delightful pastry puffs filled with rich cream.</p>
                <p class="font-bold text-lg mt-2">$5.00</p>
            </div>
        </div>
    </div>
</section>

<?php include '_partials/footer.php'; ?>