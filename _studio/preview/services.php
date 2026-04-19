<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title'       => 'Our Services',
    'description' => 'Discover the services we offer at ThinkAI Grocery.',
    'slug'        => 'services',
];
include '_partials/header.php';
?>

<!-- Hero Section -->
<section class="relative overflow-hidden py-20" style="background-image: url('/assets/library/backgrounds/vs-bg_honey-haze_gradient_warm_light_dark-text.png'); background-size: cover; background-position: center;">
  <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/30 to-black/50"></div>
  <div class="relative z-10 text-center">
    <h1 class="text-5xl font-bold text-white" style="text-shadow: 0 2px 20px rgba(0,0,0,0.3);">Our Services</h1>
    <p class="mt-4 text-lg text-gray-300 max-w-2xl mx-auto">Explore our range of services that make grocery shopping easy and convenient for you!</p>
  </div>
</section>

<!-- Services Section -->
<section class="py-20 bg-gray-50" data-reveal>
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-bold tracking-tight mb-8">What We Offer</h2>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Service Card -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <img src="/assets/icons/delivery.svg" alt="Delivery Service" class="icon-lg mx-auto mb-4">
                <h3 class="text-xl font-bold mb-2">Home Delivery</h3>
                <p class="text-gray-600">Convenient and reliable grocery home delivery service.</p>
                <a href="#" class="inline-block mt-4 py-2 px-4 bg-primary text-white rounded-lg hover:bg-primary-dark transition-colors">Learn More</a>
            </div>

            <!-- Service Card -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <img src="/assets/icons/shopping-cart.svg" alt="In-store Pickup" class="icon-lg mx-auto mb-4">
                <h3 class="text-xl font-bold mb-2">In-store Pickup</h3>
                <p class="text-gray-600">Order online and pick up your groceries in-store.</p>
                <a href="#" class="inline-block mt-4 py-2 px-4 bg-primary text-white rounded-lg hover:bg-primary-dark transition-colors">Learn More</a>
            </div>

            <!-- Service Card -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <img src="/assets/icons/support.svg" alt="Customer Support" class="icon-lg mx-auto mb-4">
                <h3 class="text-xl font-bold mb-2">24/7 Customer Support</h3>
                <p class="text-gray-600">We're here to help around the clock, anytime you need us.</p>
                <a href="#" class="inline-block mt-4 py-2 px-4 bg-primary text-white rounded-lg hover:bg-primary-dark transition-colors">Learn More</a>
            </div>
        </div>
    </div>
</section>

<?php include '_partials/footer.php'; ?>