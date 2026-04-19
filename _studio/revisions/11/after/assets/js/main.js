```javascript
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.querySelector('#carousel');
    const slides = carousel.querySelectorAll('.carousel-item');
    let currentSlide = 0;

    const showSlide = (index) => {
        slides[currentSlide].classList.remove('active');
        currentSlide = (index + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
    };

    document.querySelector('.carousel-control-next').addEventListener('click', () => {
        showSlide(currentSlide + 1);
    });

    document.querySelector('.carousel-control-prev').addEventListener('click', () => {
        showSlide(currentSlide - 1);
    });

    setInterval(() => showSlide(currentSlide + 1), 5000); // Auto-advance slides every 5 seconds
});
```