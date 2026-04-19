<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title'       => 'Exclusive Offer',
    'description' => "Discover our amazing offer on select products. Limited time only!",
    'slug'        => 'exclusive-offer',
];
include '_partials/header.php';
?>

<!-- Banner Section with Carousel -->
<section class="relative overflow-hidden" style="background-image: url('/assets/library/backgrounds/vs-bg_amber-bokeh_atmosphere_warm_dark_light-text.png'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/30 to-black/50"></div>
    <div class="relative z-10 max-w-5xl mx-auto px-8 py-24 text-white text-center" data-reveal>
        <h1 class="text-5xl font-bold mb-8" style="text-shadow: 0 2px 20px rgba(0,0,0,0.3);">Exclusive Offer Just for You</h1>
        <p class="text-xl mb-8">Don't miss out on our special deal on fresh groceries. Shop now!</p>
        <a href="#buy-now" class="inline-block bg-primary hover:bg-primary-dark text-white py-4 px-8 rounded-lg transition-all duration-300">Shop Now</a>
    </div>
</section>

<!-- Benefits Section -->
<section class="py-20 bg-white" data-reveal>
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl text-center font-bold mb-12">Why Choose Us?</h2>
    <div class="grid md:grid-cols-3 gap-8">
      <div class="p-6 bg-gray-50 rounded-lg shadow-md text-center">
        <span class="icon-lg mb-4 inline-block">
          <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2a10 10 0 018.66 4.58l1.34 2.69a5.97 5.97 0 012.74-.31 1 1 0 01.96.95l.71 8.62a2 2 0 01-1.83 2.13l-.51.04a1 1 0 01-.98-.91l-.45-3.63a6 6 0 00-11.32.92A6 6 0 017 20a1 1 0 01-1 1l-1 .01H4.07a1 1 0 00-.98.91l-.45 3.63a2 2 0 01-1.83-2.13l.71-8.62a1 1 0 01.96-.95 5.97 5.97 0 012.74.31l1.34-2.69A10 10 0 0112 2z"></path>
          </svg>
        </span>
        <h3 class="text-xl font-bold mb-2">Freshness Guaranteed</h3>
        <p class="text-gray-600">We provide the freshest produce directly to your door.</p>
      </div>
      <div class="p-6 bg-gray-50 rounded-lg shadow-md text-center">
        <span class="icon-lg mb-4 inline-block">
          <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 20l4-4H8l4 4zm2-2h2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6h2"></path>
          </svg>
        </span>
        <h3 class="text-xl font-bold mb-2">Secure Delivery</h3>
        <p class="text-gray-600">Your order is safe with our secure package handling.</p>
      </div>
      <div class="p-6 bg-gray-50 rounded-lg shadow-md text-center">
        <span class="icon-lg mb-4 inline-block">
          <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12v1.88c0 3.31 5.98 3.31 5.98 0V12"></path>
            <rect x="2" y="8" width="16" height="4"></rect>
            <path d="M7.55 10.06c.99-.4 2.13-.4 3.12 0"></path>
            <path d="M2 21a19 19 0 0014 0"></path>
            <path d="M9 21v-4"></path>
          </svg>
        </span>
        <h3 class="text-xl font-bold mb-2">Affordable Prices</h3>
        <p class="text-gray-600">Get the best deals on essential groceries every day.</p>
      </div>
    </div>
  </div>
</section>

<!-- Social Proof Section -->
<section class="py-20 bg-gray-50" data-reveal>
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold mb-12">What Our Customers Say</h2>
    <div class="flex items-center justify-center gap-8">
      <div class="bg-white p-6 shadow-md rounded-lg">
        <p class="text-lg text-gray-600 mb-4">"The quality of produce is exceptional, and the delivery is always on time!"</p>
        <h3 class="text-xl font-bold mb-2">- Jane Doe</h3>
      </div>
      <div class="bg-white p-6 shadow-md rounded-lg">
        <p class="text-lg text-gray-600 mb-4">"I love the variety and the freshness of the groceries. Highly recommended!"</p>
        <h3 class="text-xl font-bold mb-2">- John Smith</h3>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action Section -->
<section id="buy-now" class="py-20 bg-primary text-white text-center">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-bold mb-4">Ready to Make Your Purchase?</h2>
    <p class="text-xl mb-8">Shop with us today and enjoy exclusive offers!</p>
    <a href="/products" class="inline-block bg-accent hover:bg-accent-dark text-white py-4 px-8 rounded-lg transition-colors duration-300">See Products</a>
  </div>
</section>

<?php include '_partials/footer.php'; ?>