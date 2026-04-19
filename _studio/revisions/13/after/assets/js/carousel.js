```javascript
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.querySelector('#homepage-carousel');
    const items = carousel.querySelectorAll('.carousel-item');
    let index = 0;

    function showSlide(i) {
        items.forEach((item, idx) => {
            item.classList.toggle('active', i === idx);
        });
    }

    function nextSlide() {
        index = (index + 1) % items.length;
        showSlide(index);
    }

    function previousSlide() {
        index = (index - 1 + items.length) % items.length;
        showSlide(index);
    }

    setInterval(nextSlide, 5000); // Change slide every 5000 milliseconds (5 seconds)

    // Attach manual controls
    const nextButton = carousel.querySelector('.carousel-control-next');
    const prevButton = carousel.querySelector('.carousel-control-prev');
    nextButton.addEventListener('click', nextSlide);
    prevButton.addEventListener('click', previousSlide);
});
```