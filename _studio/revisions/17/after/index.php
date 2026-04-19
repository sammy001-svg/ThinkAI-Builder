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
<section class="relative overflow-hidden" style="background-image: url(/assets/library/backgrounds/vs-bg_golden-clouds_atmosphere_warm_light_dark-text.png); background-size: cover; background-position: center; min-height: 80vh;">
    <div class="absolute inset-0 bg-black opacity-50"></div>
    <div class="relative z-10 max-w-5xl mx-auto px-8 py-24 text-center text-white" data-reveal>
        <div class="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" style="transition: opacity 0.5s ease-in-out;">
                    <img src="/assets/library/gallery/vs-gal_glazed-bun_food-bakery_warm_dark-text.png" alt="Glazed Bun" style="width: 100%; height: auto;" />
                    <div class="carousel-caption">
                        <h2 class="text-4xl font-bold mb-4">Fresh Glazed Buns</h2>
                        <p class="text-xl">Baked to perfection every morning.</p>
                    </div>
                </div>
                <div class="carousel-item" style="transition: opacity 0.5s ease-in-out;">
                    <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm_dark-text.png" alt="Golden Croissant" style="width: 100%; height: auto;" />
                    <div class="carousel-caption">
                        <h2 class="text-4xl font-bold mb-4">Golden Croissants</h2>
                        <p class="text-xl">Crispy outside, soft inside.</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" aria-label="Previous slide">&lsaquo;</button>
            <button class="carousel-control-next" aria-label="Next slide">&rsaquo;</button>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gray-50" data-reveal>
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-3xl font-bold mb-12">Our Top Products</h1>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-6 bg-white shadow-md">
                <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest Loaf" class="h-48 w-full object-cover rounded mb-4" />
                <h2 class="text-xl font-bold mb-2">Harvest Loaf</h2>
                <p class="text-gray-600 mb-4">Healthy bread with grains and seeds.</p>
                <button class="inline-block bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded-lg transition-all duration-300">Buy Now</button>
            </div>
            <div class="p-6 bg-white shadow-md">
                <img src="/assets/library/gallery/vs-gal_bread-crumb_food-bakery_dark_light-text.png" alt="Bread Crumbs" class="h-48 w-full object-cover rounded mb-4" />
                <h2 class="text-xl font-bold mb-2">Bread Crumbs</h2>
                <p class="text-gray-600 mb-4">Perfect for baking or fry coating.</p>
                <button class="inline-block bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded-lg transition-all duration-300">Buy Now</button>
            </div>
            <div class="p-6 bg-white shadow-md">
                <img src="/assets/library/gallery/vs-gal_crusty-loaf_food-bakery_dark_light-text.png" alt="Crusty Loaf" class="h-48 w-full object-cover rounded mb-4" />
                <h2 class="text-xl font-bold mb-2">Crusty Loaf</h2>
                <p class="text-gray-600 mb-4">A classic loaf with a crispy crust.</p>
                <button class="inline-block bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded-lg transition-all duration-300">Buy Now</button>
            </div>
        </div>
    </div>
</section>

<?php include '_partials/footer.php'; ?>