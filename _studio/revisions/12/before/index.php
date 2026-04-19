```php
<?php
$siteName = 'ThinkAI Grocery';
$page = [
    "title" => "Welcome",
    "description" => "Welcome to ThinkAI Grocery - Your one-stop shop for fresh produce and more.",
    "slug" => "home",
];
include "_partials/header.php";
?>

<!-- Hero Section with Carousel -->
<section class="relative overflow-hidden" data-reveal>
    <div class="carousel" id="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm_dark-text.png" alt="Golden Croissant" class="w-full h-48 object-cover" />
                <div class="carousel-caption">
                    <h2 class="text-2xl font-semibold text-white">Golden Croissants</h2>
                    <p class="text-white">Delicious freshly baked croissants.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="/assets/library/gallery/vs-gal_marble-latte_food-coffee_light_dark-text.png" alt="Marble Latte" class="w-full h-48 object-cover" />
                <div class="carousel-caption">
                    <h2 class="text-2xl font-semibold text-white">Marble Lattes</h2>
                    <p class="text-white">Experience our special blends.</p>
                </div>
            </div>
            <!-- Additional carousel items can be added here -->
        </div>
        <button class="carousel-control-prev" data-slide="prev">&#10094;</button>
        <button class="carousel-control-next" data-slide="next">&#10095;</button>
    </div>
</section>

<!-- Product Display Section -->
<section class="py-20 bg-gray-50" data-reveal>
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-4xl font-bold mb-8">Featured Products</h1>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-6 bg-white rounded-lg shadow-md">
                <img src="/assets/library/gallery/vs-gal_powdered-profiteroles_food-patisserie_light_dark-text.png" alt="Powdered Profiteroles" class="w-full h-48 object-cover rounded mb-4">
                <h2 class="text-xl font-semibold mb-2">Powdered Profiteroles</h2>
                <p class="text-gray-600 mb-4">Light and delectable pastries, perfect as a treat.</p>
                <span class="font-bold text-lg block mb-4">$5.99</span>
                <a href="#" class="inline-block bg-primary text-white py-2 px-4 rounded hover:bg-primary-dark transition-colors">Buy Now</a>
            </div>
            <!-- Additional product cards -->
        </div>
    </div>
</section>

<?php include "_partials/footer.php"; ?>
```