// Global JavaScript functionalities

// Carousel functionality
let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-item');

const nextSlide = () => {
  slides[currentSlide].classList.remove('active');
  currentSlide = (currentSlide + 1) % slides.length;
  slides[currentSlide].classList.add('active');
};

const prevSlide = () => {
  slides[currentSlide].classList.remove('active');
  currentSlide = (currentSlide - 1 + slides.length) % slides.length;
  slides[currentSlide].classList.add('active');
};

// Initialize first slide as active
if (slides.length > 0) {
  slides[0].classList.add('active');
}

// Other global scripts go here
document.addEventListener('DOMContentLoaded', () => {
  // Other initialization code...
});