(function () {
  'use strict';

  // ══════════════════════════════════════════
  // CAROUSEL SLIDER APPLE STYLE
  // ══════════════════════════════════════════

  function initCarousel(carousel) {
    const track = carousel.querySelector('.carousel-track');
    if (!track) return;

    const slides = track.querySelectorAll('.carousel-slide');
    if (slides.length === 0) return;

    let currentIndex = 0;
    let isScrolling = false;
    let isDragging = false;
    let startX = 0;
    let currentX = 0;

    const slideWidth = slides[0].offsetWidth;
    const gap = parseInt(window.getComputedStyle(track).gap) || 16;
    const totalWidth = slideWidth + gap;

    // ── Navigation buttons ──
    const prevBtn = carousel.querySelector('.carousel-prev');
    const nextBtn = carousel.querySelector('.carousel-next');
    const dots = carousel.querySelectorAll('.carousel-dot');

    function updateCarousel() {
      const offset = -currentIndex * totalWidth;
      track.style.transform = `translateX(${offset}px)`;
      
      // Update dots
      dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === currentIndex);
      });

      // Update buttons visibility
      if (prevBtn) prevBtn.style.opacity = currentIndex === 0 ? '0.4' : '1';
      if (nextBtn) {
        const maxIndex = Math.ceil(slides.length - getVisibleSlides());
        nextBtn.style.opacity = currentIndex >= maxIndex ? '0.4' : '1';
      }
    }

    function getVisibleSlides() {
      const containerWidth = carousel.offsetWidth;
      return Math.floor(containerWidth / totalWidth);
    }

    function goToSlide(index) {
      const maxIndex = Math.ceil(slides.length - getVisibleSlides());
      currentIndex = Math.max(0, Math.min(index, maxIndex));
      updateCarousel();
    }

    // ── Buttons ──
    if (prevBtn) {
      prevBtn.addEventListener('click', () => goToSlide(currentIndex - 1));
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', () => goToSlide(currentIndex + 1));
    }

    // ── Dots ──
    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => goToSlide(index));
    });

    // ── Mouse wheel scroll ──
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

    // ── Touch swipe ──
    track.addEventListener('touchstart', (e) => {
      isDragging = true;
      startX = e.touches[0].clientX;
      currentX = startX;
    });

    track.addEventListener('touchmove', (e) => {
      if (!isDragging) return;
      currentX = e.touches[0].clientX;
    });

    track.addEventListener('touchend', () => {
      if (!isDragging) return;
      isDragging = false;

      const diff = startX - currentX;
      const threshold = 50;

      if (Math.abs(diff) > threshold) {
        if (diff > 0) {
          goToSlide(currentIndex + 1);
        } else {
          goToSlide(currentIndex - 1);
        }
      }
    });

    // ── Mouse drag ──
    let isMouseDown = false;
    let mouseStartX = 0;

    track.addEventListener('mousedown', (e) => {
      isMouseDown = true;
      mouseStartX = e.clientX;
    });

    document.addEventListener('mousemove', (e) => {
      if (!isMouseDown) return;
      currentX = e.clientX;
    });

    document.addEventListener('mouseup', () => {
      if (!isMouseDown) return;
      isMouseDown = false;

      const diff = mouseStartX - currentX;
      const threshold = 50;

      if (Math.abs(diff) > threshold) {
        if (diff > 0) {
          goToSlide(currentIndex + 1);
        } else {
          goToSlide(currentIndex - 1);
        }
      }
    });

    // ── Keyboard navigation ──
    document.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') goToSlide(currentIndex - 1);
      if (e.key === 'ArrowRight') goToSlide(currentIndex + 1);
    });

    // Initial update
    updateCarousel();

    // Resize handler
    window.addEventListener('resize', updateCarousel);
  }

  // ── Initialize all carousels ──
  function init() {
    document.querySelectorAll('.bts-carousel').forEach(initCarousel);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
