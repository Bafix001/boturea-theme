(function () {
  'use strict';

  // ══════════════════════════════════════════
  // TRANSFORM WOOCOMMERCE GRID TO CAROUSEL
  // ══════════════════════════════════════════

  function transformToCarousel() {
    const productsList = document.querySelector('ul.products.columns-4');
    if (!productsList) return;

    const container = productsList.parentElement;
    if (!container) return;

    // Create carousel structure
    const carousel = document.createElement('div');
    carousel.className = 'bts-carousel';

    const wrapper = document.createElement('div');
    wrapper.className = 'carousel-wrapper';

    // Move products list into wrapper
    wrapper.appendChild(productsList);
    carousel.appendChild(wrapper);

    // Create controls
    const controls = document.createElement('div');
    controls.className = 'carousel-controls';
    controls.innerHTML = `
      <button class="carousel-prev" aria-label="Previous">←</button>
      <div class="carousel-dots"></div>
      <button class="carousel-next" aria-label="Next">→</button>
    `;

    // Add carousel-track class to products list
    productsList.classList.add('carousel-track');

    // Create dots
    const slides = productsList.querySelectorAll('li.product');
    const dotsContainer = controls.querySelector('.carousel-dots');
    slides.forEach((_, i) => {
      const dot = document.createElement('span');
      dot.className = `carousel-dot ${i === 0 ? 'active' : ''}`;
      dotsContainer.appendChild(dot);
    });

    // Add carousel-slide class to each product
    slides.forEach(slide => {
      slide.classList.add('carousel-slide');
    });

    // Insert carousel into DOM
    container.appendChild(carousel);
    container.appendChild(controls);

    // Initialize carousel functionality
    initCarouselControls(carousel, controls);
  }

  function initCarouselControls(carousel, controls) {
    const track = carousel.querySelector('.carousel-track');
    const slides = track.querySelectorAll('.carousel-slide');
    const prevBtn = controls.querySelector('.carousel-prev');
    const nextBtn = controls.querySelector('.carousel-next');
    const dots = controls.querySelectorAll('.carousel-dot');

    let currentIndex = 0;
    let isScrolling = false;

    const slideWidth = slides[0].offsetWidth;
    const gap = parseInt(window.getComputedStyle(track).gap) || 16;
    const totalWidth = slideWidth + gap;

    function updateCarousel() {
      const offset = -currentIndex * totalWidth;
      track.style.transform = `translateX(${offset}px)`;

      dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === currentIndex);
      });

      const maxIndex = Math.max(0, slides.length - getVisibleSlides());
      prevBtn.style.opacity = currentIndex === 0 ? '0.4' : '1';
      nextBtn.style.opacity = currentIndex >= maxIndex ? '0.4' : '1';
    }

    function getVisibleSlides() {
      const containerWidth = carousel.offsetWidth;
      return Math.max(1, Math.floor(containerWidth / totalWidth));
    }

    function goToSlide(index) {
      const maxIndex = Math.max(0, slides.length - getVisibleSlides());
      currentIndex = Math.max(0, Math.min(index, maxIndex));
      updateCarousel();
    }

    prevBtn.addEventListener('click', () => goToSlide(currentIndex - 1));
    nextBtn.addEventListener('click', () => goToSlide(currentIndex + 1));

    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => goToSlide(index));
    });

    // Wheel scroll
    carousel.addEventListener('wheel', (e) => {
      e.preventDefault();
      if (isScrolling) return;
      isScrolling = true;

      if (e.deltaX > 0 || e.deltaY > 0) {
        goToSlide(currentIndex + 1);
      } else {
        goToSlide(currentIndex - 1);
      }

      setTimeout(() => { isScrolling = false; }, 800);
    }, { passive: false });

    // Touch swipe
    let isDragging = false;
    let startX = 0;

    track.addEventListener('touchstart', (e) => {
      isDragging = true;
      startX = e.touches[0].clientX;
    });

    track.addEventListener('touchmove', (e) => {
      if (!isDragging) return;
      const currentX = e.touches[0].clientX;
      const diff = startX - currentX;
      if (Math.abs(diff) > 5) {
        e.preventDefault();
      }
    }, { passive: false });

    track.addEventListener('touchend', (e) => {
      if (!isDragging) return;
      isDragging = false;
      const endX = e.changedTouches[0].clientX;
      const diff = startX - endX;
      const threshold = 50;

      if (Math.abs(diff) > threshold) {
        if (diff > 0) {
          goToSlide(currentIndex + 1);
        } else {
          goToSlide(currentIndex - 1);
        }
      }
    });

    // Keyboard
    document.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') goToSlide(currentIndex - 1);
      if (e.key === 'ArrowRight') goToSlide(currentIndex + 1);
    });

    // Resize
    window.addEventListener('resize', updateCarousel);

    updateCarousel();
  }

  // Wait for DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', transformToCarousel);
  } else {
    transformToCarousel();
  }

})();
