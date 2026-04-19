<header class="bg-white/90 backdrop-blur fixed w-full z-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="/" class="text-xl font-bold text-gray-900">ThinkAI Grocery</a>
        <nav aria-label="Main navigation" class="flex space-x-6">
            <a href="/" class="text-gray-700 hover:text-gray-900 <?= $page['slug'] === 'home' ? 'font-bold' : '' ?>" aria-current="page">Home</a>
            <a href="/products" class="text-gray-700 hover:text-gray-900 <?= $page['slug'] === 'products' ? 'font-bold' : '' ?>">Products</a>
            <a href="/services" class="text-gray-700 hover:text-gray-900 <?= $page['slug'] === 'services' ? 'font-bold' : '' ?>">Services</a>
        </nav>
    </div>
</header>