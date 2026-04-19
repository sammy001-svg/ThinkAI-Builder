```php
<?php
$siteName = 'ThinkAI Grocery';
$page = [
    'title'       => 'Our Products',
    'description' => 'Explore our wide range of grocery items.',
    'slug'        => 'products',
];
include '_partials/header.php';
?>

<section class="py-20 bg-gray-50" data-reveal>
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-4xl font-bold tracking-tight mb-8">Our Products</h1>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-lg shadow-md" data-reveal>
                <img src="/assets/library/gallery/vs-gal_glazed-bun_food-bakery_warm_dark-text.png" alt="Glazed Bun" class="w-full h-48 object-cover rounded mb-4">
                <h2 class="text-xl font-bold mb-2">Glazed Bun</h2>
                <p class="text-gray-600 mb-2">$3.50</p>
                <p class="text-gray-600 mt-2">A delicious glazed bun, perfect for breakfast or a snack.</p>
                <a href="#" class="inline-block mt-4 py-2 px-4 bg-primary text-white rounded hover:bg-primary-dark transition-colors">Buy Now</a>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md" data-reveal>
                <img src="/assets/library/gallery/vs-gal_golden-croissant_food-bakery_warm_dark-text.png" alt="Golden Croissant" class="w-full h-48 object-cover rounded mb-4">
                <h2 class="text-xl font-bold mb-2">Golden Croissant</h2>
                <p class="text-gray-600 mb-2">$2.75</p>
                <p class="text-gray-600 mt-2">Flaky and buttery, our golden croissants are a classic delight.</p>
                <a href="#" class="inline-block mt-4 py-2 px-4 bg-primary text-white rounded hover:bg-primary-dark transition-colors">Buy Now</a>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md" data-reveal>
                <img src="/assets/library/gallery/vs-gal_harvest-loaf_food-bakery_warm_light-text.png" alt="Harvest Loaf" class="w-full h-48 object-cover rounded mb-4">
                <h2 class="text-xl font-bold mb-2">Harvest Loaf</h2>
                <p class="text-gray-600 mb-2">$5.00</p>
                <p class="text-gray-600 mt-2">Enjoy our hearty harvest loaf, full of grains and flavor.</p>
                <a href="#" class="inline-block mt-4 py-2 px-4 bg-primary text-white rounded hover:bg-primary-dark transition-colors">Buy Now</a>
            </div>
        </div>
    </div>
</section>

<?php include '_partials/footer.php'; ?>
```