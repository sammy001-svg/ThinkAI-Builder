<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title'       => 'Welcome',
    'description' => 'Welcome to ThinkAI Grocery - your one-shop stop for the freshest produce and groceries.',
    'slug'        => 'home',
];
include '_partials/header.php';
?>

<section class="relative min-h-screen flex items-center justify-center" style="background-image: url(/assets/library/backgrounds/vs-bg_golden-clouds_atmosphere_warm_light_dark-text.png); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-black opacity-50"></div>
    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl font-bold" style="text-shadow: 0 2px 20px rgba(0,0,0,0.3);">Welcome to ThinkAI Grocery</h1>
        <p class="mt-4 text-lg">Fresh produce, ingredients, and essentials delivered straight to your doorstep.</p>
    </div>
</section>

<section class="py-24 bg-gray-50 grid" data-reveal>
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl font-bold tracking-tight">Categories</h2>
        <div class="grid gap-8 max-w-5xl mx-auto mt-8">
            <!-- Categories will be dynamically inserted here -->
        </div>
    </div>
</section>

<?php include '_partials/footer.php'; ?>