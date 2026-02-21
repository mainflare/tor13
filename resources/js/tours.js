// ACOORDION
const accordionItems = document.querySelectorAll('.accordion__item');

accordionItems.forEach(item => {
  const header = item.querySelector('.accordion__header');

  header.addEventListener('click', () => {
    const isActive = item.classList.contains('accordion__item--active');

    // Close all items
    accordionItems.forEach(i => {
      i.classList.remove('accordion__item--active');
    });

    // Open clicked item if it wasn't already open
    if (!isActive) {
      item.classList.add('accordion__item--active');
    }
  });
});


// ============================================
// CUSTOM PRICE RANGE..---..
// ============================================
const rangeMin = 100;

const sliderTrack = document.querySelector('.price-range__slider-track');
const rangeInputs = document.querySelectorAll('.price-range__input');
const valueInputs = document.querySelectorAll('.price-range__value');

rangeInputs.forEach((input) => {
  input.addEventListener('input', (e) => {
    let minVal = parseInt(rangeInputs[0].value);
    let maxVal = parseInt(rangeInputs[1].value);

    if (maxVal - minVal < rangeMin) {
      if (e.target.classList.contains('price-range__input--min')) {
        rangeInputs[0].value = maxVal - rangeMin;
      } else {
        rangeInputs[1].value = minVal + rangeMin;
      }
    } else {
      valueInputs[0].value = minVal;
      valueInputs[1].value = maxVal;

      sliderTrack.style.left = (minVal / rangeInputs[0].max) * 100 + '%';
      sliderTrack.style.right = 100 - (maxVal / rangeInputs[1].max) * 100 + '%';
    }
  });
});

valueInputs.forEach((input) => {
  input.addEventListener('input', (e) => {
    let minVal = parseInt(valueInputs[0].value);
    let maxVal = parseInt(valueInputs[1].value);

    if (maxVal - minVal >= rangeMin && maxVal <= rangeInputs[1].max) {
      if (e.target.classList.contains('price-range__value--min')) {
        rangeInputs[0].value = minVal;
        sliderTrack.style.left = (minVal / rangeInputs[0].max) * 100 + '%';
      } else {
        rangeInputs[1].value = maxVal;
        sliderTrack.style.right = 100 - (maxVal / rangeInputs[1].max) * 100 + '%';
      }
    }
  });
});

// ============================================
// FILTER SIDEBAR FUNCTIONALITY (Reusable)
// ============================================
(function () {
  const filterSidebar = document.querySelector('.filter-sidebar');
  const filterToggleBtn = document.getElementById('filterToggleBtn');
  const filterOverlay = document.getElementById('filterOverlay');

  // Collapsible Sections in Filter Sidebar
  const filterHeaders = filterSidebar.querySelectorAll('.filter-sidebar__header');
  filterHeaders.forEach(header => {
    header.addEventListener('click', () => {
      header.classList.toggle('is-collapsed');
      const content = header.nextElementSibling;
      content.classList.toggle('is-collapsed');
    });
  });

  // Mobile Toggle for Filter Sidebar
  filterToggleBtn.addEventListener('click', () => {
    filterSidebar.classList.add('is-open');
    filterOverlay.classList.add('is-active');
    document.body.style.overflow = 'hidden';
  });

  filterOverlay.addEventListener('click', () => {
    filterSidebar.classList.remove('is-open');
    filterOverlay.classList.remove('is-active');
    document.body.style.overflow = '';
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && filterSidebar.classList.contains('is-open')) {
      filterSidebar.classList.remove('is-open');
      filterOverlay.classList.remove('is-active');
      document.body.style.overflow = '';
    }
  });
})();

// ============================================
// CUSTOMIZE SIDEBAR FUNCTIONALITY (Reusable)
// ============================================
(function () {
  const customizeSidebar = document.querySelector('.customize-sidebar');
  const customizeToggleBtn = document.getElementById('customizeToggleBtn');
  const customizeOverlay = document.getElementById('customizeOverlay');

  // Mobile Toggle for Customize Sidebar
  customizeToggleBtn.addEventListener('click', () => {
    customizeSidebar.classList.add('is-open');
    customizeOverlay.classList.add('is-active');
    document.body.style.overflow = 'hidden';
  });

  customizeOverlay.addEventListener('click', () => {
    customizeSidebar.classList.remove('is-open');
    customizeOverlay.classList.remove('is-active');
    document.body.style.overflow = '';
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && customizeSidebar.classList.contains('is-open')) {
      customizeSidebar.classList.remove('is-open');
      customizeOverlay.classList.remove('is-active');
      document.body.style.overflow = '';
    }
  });

  // Counter Functionality for Customize Sidebar
  const counterButtons = customizeSidebar.querySelectorAll('.customize-counter-btn');
  counterButtons.forEach(button => {
    button.addEventListener('click', () => {
      const action = button.dataset.action;
      const target = button.dataset.target;
      const valueElement = document.getElementById(target);
      let currentValue = parseInt(valueElement.textContent);

      if (action === 'increment') {
        currentValue++;
      } else if (action === 'decrement' && currentValue > 0) {
        currentValue--;
      }

      valueElement.textContent = currentValue;
    });
  });

  // Form Submission
  const inquiryForm = customizeSidebar.querySelector('.inquiry-form');
  inquiryForm.addEventListener('submit', (e) => {
    e.preventDefault();

    // Close sidebar after submission on mobile
    if (window.innerWidth <= 1118) {
      customizeSidebar.classList.remove('is-open');
      customizeOverlay.classList.remove('is-active');
      document.body.style.overflow = '';
    }
  });
})();

// testimonial swiper
const testimonialSwiper = new Swiper('.testimonial-swiper', {
  loop: false,
  spaceBetween: 16,
  freeMode: false,
  grabCursor: false,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
    pauseOnMouseEnter: true,
  },
  slidesPerView: 1.1,
  speed: 1000,

  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
  pagination: {
    el: '.testimonial-pagination',
    clickable: true,
    type: 'bullets',
  },

  breakpoints: {
    480: {
      slidesPerView: 1.3,
      spaceBetween: 15,
      centeredSlides: true,
      freeMode: {
        enabled: false,
      },
    },
    768: {
      slidesPerView: 1.8,
      spaceBetween: 20,
      centeredSlides: false,
      freeMode: {
        enabled: true,
      },
    },
    992: {
      slidesPerView: 2.1,
      spaceBetween: 15,
      centeredSlides: false,
    },
    1275: {
      slidesPerView: 2.4,
      spaceBetween: 15,
      centeredSlides: false,
    },
    1400: {
      slidesPerView: 2.7,
      spaceBetween: 15,
      centeredSlides: false,
    },
    1600: {
      slidesPerView: 3,
      spaceBetween: 15,
      centeredSlides: false,
    },
  },
});

// Discover swiper
// Initialize Discover Country Swiper
const discoverCountrySwiper = new Swiper('#discoverCountrySwiper', {
  loop: false,
  spaceBetween: 16,
  freeMode: false,
  grabCursor: false,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
    pauseOnMouseEnter: true,
  },
  slidesPerView: 1.1,
  speed: 1000,
  pagination: {
    el: '#discoverCountrySwiper .swiper-pagination',
    clickable: true,
  },
  navigation: {
    nextEl: '#discoverCountrySwiper .swiper-button-next',
    prevEl: '#discoverCountrySwiper .swiper-button-prev',
  },
  breakpoints: {
    480: {
      slidesPerView: 1.3,
      spaceBetween: 15,
      centeredSlides: true,
      freeMode: {
        enabled: false,
      },
    },
    768: {
      slidesPerView: 1.8,
      spaceBetween: 20,
      centeredSlides: false,
      freeMode: {
        enabled: true,
      },
    },
    992: {
      slidesPerView: 2.1,
      spaceBetween: 15,
      centeredSlides: false,
    },
    1275: {
      slidesPerView: 2.4,
      spaceBetween: 15,
      centeredSlides: false,
    },
    1400: {
      slidesPerView: 2.7,
      spaceBetween: 15,
      centeredSlides: false,
    },
    1600: {
      slidesPerView: 3,
      spaceBetween: 15,
      centeredSlides: false,
    },
  },
  a11y: {
    prevSlideMessage: 'Previous slide',
    nextSlideMessage: 'Next slide',
  },
});

// ============================================
// TOURS FILTERING AND SORTING FUNCTIONALITY
// ============================================
(function () {
  const filterForm = document.getElementById('tours-filter-form');
  const sortSelect = document.getElementById('sort-select');
  const durationRadios = document.querySelectorAll('input[name="duration_filter"]');
  const minDurationInput = document.querySelector('input[name="min_duration"]');
  const maxDurationInput = document.querySelector('input[name="max_duration"]');

  // Handle sort change
  if (sortSelect) {
    sortSelect.addEventListener('change', function() {
      const sortByInput = document.querySelector('input[name="sort_by"]');
      if (sortByInput) {
        sortByInput.value = this.value;
      }
      filterForm.submit();
    });
  }

  // Handle filter changes (country, destination, category)
  const filterRadios = filterForm.querySelectorAll('input[type="radio"][name="country"], input[type="radio"][name="destination"], input[type="radio"][name="category"]');
  filterRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      filterForm.submit();
    });
  });

  // Handle duration filter changes
  durationRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      const value = this.value;
      
      // Clear duration inputs first
      minDurationInput.value = '';
      maxDurationInput.value = '';
      
      switch(value) {
        case '1':
          minDurationInput.value = '1';
          maxDurationInput.value = '1';
          break;
        case '2-4':
          minDurationInput.value = '2';
          maxDurationInput.value = '4';
          break;
        case '5-9':
          minDurationInput.value = '5';
          maxDurationInput.value = '9';
          break;
        case '10-15':
          minDurationInput.value = '10';
          maxDurationInput.value = '15';
          break;
        case '15+':
          minDurationInput.value = '15';
          maxDurationInput.value = '';
          break;
      }
      
      filterForm.submit();
    });
  });

  // Handle price range changes with debounce
  const priceInputs = document.querySelectorAll('.price-range__value');
  let priceTimeout;
  
  priceInputs.forEach(input => {
    input.addEventListener('input', function() {
      clearTimeout(priceTimeout);
      priceTimeout = setTimeout(() => {
        filterForm.submit();
      }, 1000); // Wait 1 second after user stops typing
    });
  });

  // Handle price range sliders
  const priceRangeInputs = document.querySelectorAll('.price-range__input');
  priceRangeInputs.forEach(input => {
    input.addEventListener('change', function() {
      // Update the corresponding number input
      if (input.classList.contains('price-range__input--min')) {
        document.querySelector('.price-range__value--min').value = input.value;
      } else {
        document.querySelector('.price-range__value--max').value = input.value;
      }
      
      clearTimeout(priceTimeout);
      priceTimeout = setTimeout(() => {
        filterForm.submit();
      }, 500);
    });
  });
})();