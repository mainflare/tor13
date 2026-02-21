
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
    alert('Trip customization request submitted! In production, this would send the data to your server.');

    // Close sidebar after submission on mobile
    if (window.innerWidth <= 1118) {
      customizeSidebar.classList.remove('is-open');
      customizeOverlay.classList.remove('is-active');
      document.body.style.overflow = '';
    }
  });
})();

// Tour Description
const btn = document.getElementById('readMoreBtn');
const desc = document.getElementById('tourDesc');

btn.addEventListener('click', function () {
  if (desc.classList.contains('collapsed')) {
    desc.classList.remove('collapsed');
    desc.classList.add('expanded');
    btn.textContent = 'Read less';
  } else {
    desc.classList.remove('expanded');
    desc.classList.add('collapsed');
    btn.textContent = 'Read more';
  }
});
// ACCORDING items
const accordionItems = document.querySelectorAll('.itinerary__item');

accordionItems.forEach(item => {
  const header = item.querySelector('.itinerary__header');

  header.addEventListener('click', () => {
    // Toggle active class on clicked item
    item.classList.toggle('active');
    accordionItems.forEach(otherItem => {
      if (otherItem !== item) {
        otherItem.classList.remove('active');
      }
    });
  });
});


// Get photos from window object (passed from Blade template)
const photos = window.tourGalleryImages || [];

// Only initialize swiper if there are photos
if (photos.length > 0) {
  // Clear existing slides to prevent duplicates (Blade template already populates them)
  const tourGallerySwiperMainWrapper = document.getElementById('tourGallerySwiperMainWrapper');
  const tourGallerySwiperThumbsWrapper = document.getElementById('tourGallerySwiperThumbsWrapper');

  // Clear any existing content
  tourGallerySwiperMainWrapper.innerHTML = '';
  tourGallerySwiperThumbsWrapper.innerHTML = '';

  // Populate main swiper with all photos
  photos.forEach(photo => {
    const slide = document.createElement('div');
    slide.className = 'swiper-slide';
    slide.innerHTML = `<img src="${photo.src}" alt="${photo.alt}">`;
    tourGallerySwiperMainWrapper.appendChild(slide);
  });

  // Populate thumbnails swiper
  photos.forEach(photo => {
    const slide = document.createElement('div');
    slide.className = 'swiper-slide';
    slide.innerHTML = `<img src="${photo.src}" alt="${photo.alt}">`;
    tourGallerySwiperThumbsWrapper.appendChild(slide);
  });
}

// Initialize Thumbnail Swiper
const swiperThumbs = new Swiper('.tour-gallery-swiper-thumbs', {
  spaceBetween: 10,
  slidesPerView: 6,
  freeMode: true,
  watchSlidesProgress: true,
});

// Initialize Main Swiper
const swiperMain = new Swiper('.tour-gallery-swiper-main', {
  spaceBetween: 10,
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
  thumbs: {
    swiper: swiperThumbs,
  },
  keyboard: {
    enabled: true,
  },
});

// Modal functionality
const modal = document.getElementById('tourGalleryModal');
const showAllBtn = document.querySelector('.tour-gallery__show-all');
const closeBtn = document.getElementById('tourGalleryCloseModal');

// Only set up modal if elements exist and there are photos
if (modal && showAllBtn && closeBtn && photos.length > 0) {
  // Open modal ONLY on "Show All Photos" button click
  showAllBtn.addEventListener('click', () => {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    swiperMain.update();
    swiperThumbs.update();
  });

  // Close modal
  closeBtn.addEventListener('click', () => {
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
  });

  // Close modal on outside click (but not on swiper)
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.classList.remove('active');
      document.body.style.overflow = 'auto';
    }
  });

  // Close modal on ESC key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('active')) {
      modal.classList.remove('active');
      document.body.style.overflow = 'auto';
    }
  });
}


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
