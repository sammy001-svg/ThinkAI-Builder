<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title' => 'Welcome',
    'description' => 'Discover amazing products and services with ThinkAI Grocery.',
    'slug' => 'home',
];
include '_partials/header.php';
?>

<!-- Hero Section -->
<section class="relative min-h-[80vh] flex items-center justify-center overflow-hidden" 
         style="background-image: url(/assets/library/backgrounds/vs-bg_golden-clouds_atmosphere_warm_light_dark-text.png); background-size: cover; background-position: center;">
  <div class="absolute inset-0 bg-black opacity-50"></div>
  <div class="relative z-10 text-center text-white px-4">
    <h1 class="text-5xl font-bold mb-4" style="text-shadow: 0 2px 20px rgba(0,0,0,0.3);">Welcome to ThinkAI Grocery</h1>
    <p class="text-lg mb-8">Discover a wide range of products and services tailored just for you.</p>
    <a href="/products" class="inline-block bg-primary px-8 py-4 rounded-lg text-white font-semibold transition-all duration-300 hover:bg-primary-dark">
      Shop Now
    </a>
  </div>
</section>

<!-- Existing Content Sections -->

<?php include '_partials/footer.php'; ?>