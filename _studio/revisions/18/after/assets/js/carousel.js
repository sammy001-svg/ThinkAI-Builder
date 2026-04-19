document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.querySelector('.carousel');
    const items = carousel.querySelectorAll('.carousel-item');
    const totalItems = items.length;
    let currentIndex = 0;

    // Helper to update active class
    function updateActiveItem(newIndex) {
        items[currentIndex].classList.remove('active');
        items[newIndex].classList.add('active');
        currentIndex = newIndex;
    }

    // Previous button event
    carousel.querySelector('.carousel-control-prev').addEventListener('click', () => {
        const newIndex = (currentIndex === 0) ? totalItems - 1 : currentIndex - 1;
        updateActiveItem(newIndex);
    });

    // Next button event
    carousel.querySelector('.carousel-control-next').addEventListener('click', () => {
        const newIndex = (currentIndex === totalItems - 1) ? 0 : currentIndex + 1;
        updateActiveItem(newIndex);
    });

    // Auto-play
    setInterval(() => {
        const newIndex = (currentIndex === totalItems - 1) ? 0 : currentIndex + 1;
        updateActiveItem(newIndex);
    }, 5000);
});