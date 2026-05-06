/* =====================================================
   HC Slider — Script front-end (INFINITE LOOP)
   ===================================================== */

(function () {
  'use strict';

  var AUTOPLAY_DELAY = 5000;
  var TRANSITION_MS  = 650;

  var slider, track, slides, dots, btnPrev, btnNext;
  var current = 1;         // start sur 1 (important pour clones)
  var total = 0;
  var realTotal = 0;

  var autoTimer = null;
  var isAnimating = false;

  /* =====================================================
     INIT
     ===================================================== */
  function init() {
    slider  = document.getElementById('hcslider');
    if (!slider) return;

    track   = slider.querySelector('.hcslider__track');
    slides  = slider.querySelectorAll('.hcslider__slide');
    dots    = slider.querySelectorAll('.hcslider__dot');
    btnPrev = slider.querySelector('.hcslider__arrow--prev');
    btnNext = slider.querySelector('.hcslider__arrow--next');

    realTotal = slides.length;

    if (realTotal <= 1) return;

    setupInfinite();

    /* events */
    if (btnPrev) btnPrev.addEventListener('click', function () {
      goTo(current - 1);
    });

    if (btnNext) btnNext.addEventListener('click', function () {
      goTo(current + 1);
    });

    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () {
        goTo(i + 1);
      });
    });

    initSwipe();
    startAutoplay();

    slider.addEventListener('mouseenter', stopAutoplay);
    slider.addEventListener('mouseleave', startAutoplay);
    slider.addEventListener('focusin', stopAutoplay);
    slider.addEventListener('focusout', startAutoplay);

    window.addEventListener('resize', debounce(forceHeight, 100));
    forceHeight();
  }

  /* =====================================================
     INFINITE SETUP (CLONES)
     ===================================================== */
  function setupInfinite() {
    var first = slides[0];
    var last  = slides[slides.length - 1];

    var firstClone = first.cloneNode(true);
    var lastClone  = last.cloneNode(true);

    firstClone.classList.add('clone');
    lastClone.classList.add('clone');

    track.appendChild(firstClone);
    track.insertBefore(lastClone, first);

    slides = slider.querySelectorAll('.hcslider__slide');
    total = slides.length;

    current = 1;

    track.style.transform = 'translateX(-100%)';
  }

  /* =====================================================
     NAVIGATION
     ===================================================== */
  function goTo(index) {
    if (isAnimating) return;

    isAnimating = true;
    current = index;

    track.style.transition = 'transform ' + TRANSITION_MS + 'ms cubic-bezier(0.25, 0.46, 0.45, 0.94)';
    track.style.transform = 'translateX(-' + (index * 100) + '%)';

    updateUI(index);

    setTimeout(function () {
      isAnimating = false;

      /* RESET SILENCIEUX (invisible) */
      if (slides[current].classList.contains('clone')) {

        track.style.transition = 'none';

        if (current === 0) {
          current = realTotal;
          track.style.transform = 'translateX(-' + (realTotal * 100) + '%)';
        }

        if (current === total - 1) {
          current = 1;
          track.style.transform = 'translateX(-100%)';
        }
      }

    }, TRANSITION_MS);
  }

  /* =====================================================
     UI UPDATE (dots + aria)
     ===================================================== */
  function updateUI(index) {
    if (dots.length) {
      dots.forEach(function (d) {
        d.classList.remove('is-active');
        d.setAttribute('aria-selected', 'false');
      });

      var realIndex = index - 1;
      if (realIndex < 0) realIndex = realTotal - 1;
      if (realIndex >= realTotal) realIndex = 0;

      if (dots[realIndex]) {
        dots[realIndex].classList.add('is-active');
        dots[realIndex].setAttribute('aria-selected', 'true');
      }
    }
  }

  /* =====================================================
     AUTOPLAY
     ===================================================== */
  function startAutoplay() {
    stopAutoplay();
    autoTimer = setInterval(function () {
      goTo(current + 1);
    }, AUTOPLAY_DELAY);
  }

  function stopAutoplay() {
    if (autoTimer) {
      clearInterval(autoTimer);
      autoTimer = null;
    }
  }

  /* =====================================================
     SWIPE MOBILE
     ===================================================== */
  function initSwipe() {
    var startX = 0;
    var startY = 0;
    var moved = false;

    slider.addEventListener('touchstart', function (e) {
      startX = e.touches[0].clientX;
      startY = e.touches[0].clientY;
      moved = false;
    }, { passive: true });

    slider.addEventListener('touchmove', function () {
      moved = true;
    }, { passive: true });

    slider.addEventListener('touchend', function (e) {
      if (!moved) return;

      var dx = e.changedTouches[0].clientX - startX;
      var dy = e.changedTouches[0].clientY - startY;

      if (Math.abs(dy) > Math.abs(dx)) return;

      if (dx < -40) goTo(current + 1);
      if (dx > 40)  goTo(current - 1);
    }, { passive: true });
  }

  /* =====================================================
     FORCE HEIGHT
     ===================================================== */
  function forceHeight() {
    if (!slider) return;

    slider.style.setProperty('height', '80vh', 'important');

    slides.forEach(function (slide) {
      slide.style.setProperty('height', '100%', 'important');
    });
  }

  /* =====================================================
     UTIL
     ===================================================== */
  function debounce(fn, delay) {
    var timer;
    return function () {
      clearTimeout(timer);
      timer = setTimeout(fn, delay);
    };
  }

  /* =====================================================
     START
     ===================================================== */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();