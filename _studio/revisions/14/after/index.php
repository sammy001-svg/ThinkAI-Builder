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
<section class="relative overflow-hidden" style="background-image: url('/assets/library/backgrounds/vs-bg_golden-clouds_atmosphere_warm_light_dark-text.png'); background-size: cover; background-position: center; min-height: 60vh;">
    <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/30 to-black/50"></div>
    <div class="relative z-10 flex items-center justify-center h-full">
        <div class="carousel w-full max-h-[60vh] overflow-hidden relative">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Loaf of fresh bread" class="w-full h-full object-cover">
                    <div class="carousel-caption text-white">
                        <h2 class="text-4xl font-bold">Fresh Bread Daily</h2>
                        <p>Unmatched taste with every bite.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm_dark-text.png" alt="Golden croissant" class="w-full h-full object-cover">
                    <div class="carousel-caption text-white">
                        <h2 class="text-4xl font-bold">Golden Croissants</h2>
                        <p>Buttery and flaky perfection.</p>
                    </div>
                </div>
                <!-- Add more slides as needed -->
            </div>
        </div>
    </div>
</section>

<!-- Content sections here -->

<?php include '_partials/footer.php'; ?>