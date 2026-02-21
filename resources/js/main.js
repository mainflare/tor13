import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, Mousewheel, FreeMode, Keyboard } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/free-mode';

Swiper.use([Navigation, Pagination, Autoplay, Mousewheel, FreeMode, Keyboard]);

// Utility function for safe DOM element access
function safeGetElement(selector, context = document) {
    try {
        return context.querySelector(selector);
    } catch (e) {
        console.warn(`Failed to select element: ${selector}`, e);
        return null;
    }
}

function safeGetElements(selector, context = document) {
    try {
        return context.querySelectorAll(selector);
    } catch (e) {
        console.warn(`Failed to select elements: ${selector}`, e);
        return [];
    }
}

// Header
// Menu toggle with overlay
const showMenu = (toggleId, navId, overlayId) => {
    const toggle = document.getElementById(toggleId);
    const nav = document.getElementById(navId);
    const overlay = document.getElementById(overlayId);
    const body = document.body;

    if (toggle && nav && overlay) {
        const toggleMenu = () => {
            const isOpen = nav.classList.contains("show-menu");

            nav.classList.toggle("show-menu");
            toggle.classList.toggle("show-icon");
            overlay.classList.toggle("active");

            if (!isOpen) {
                body.style.overflow = "hidden";
            } else {
                body.style.overflow = "";
            }
        };

        toggle.addEventListener("click", toggleMenu);

        overlay.addEventListener("click", toggleMenu);
    }
};

// Initialize navigation menu functionality
showMenu("nav-toggle", "nav-menu", "navOverlay");

let lastScrollY = window.scrollY;
const header = safeGetElement('.main-header');

const handleScroll = () => {
    if (!header) return; // Exit early if header doesn't exist

    const currentScrollY = window.scrollY;

    // Only update if there's a significant change (reduces repaints)
    if (Math.abs(currentScrollY - lastScrollY) < 5) return;

    header.classList.remove('hide-main-nav', 'show-main-nav');

    if (currentScrollY >= 50) {
        header.classList.add('hide-main-nav');
    }

    if (currentScrollY < lastScrollY && currentScrollY > 50) {
        header.classList.remove('hide-main-nav');
        header.classList.add('show-main-nav');
    }

    lastScrollY = currentScrollY;
};

let ticking = false;
const scrollHandler = () => {
    if (!ticking) {
        requestAnimationFrame(() => {
            handleScroll();
            ticking = false;
        });
        ticking = true;
    }
};

// Use passive event listener for better performance - only if header exists
if (header) {
    window.addEventListener('scroll', scrollHandler, { passive: true });
} else {
    console.warn('Header not found, scroll handler not attached');
}

// Dropdown functionality
document.addEventListener("DOMContentLoaded", function () {
    const navMenu = safeGetElement(".nav-menu");

    // Only add dropdown functionality if nav menu exists
    if (navMenu) {
        // Toggle Dropdowns on Click
        navMenu.addEventListener("click", function (event) {
            const button = event.target.closest(".dropdown-item > button, .dropdown-subitem > button");

            if (button && window.innerWidth <= 1118) {
                event.preventDefault();

                const dropdownMenu = button.nextElementSibling;
                if (!dropdownMenu) return; // Exit if no dropdown menu found

                const isExpanded = button.getAttribute("aria-expanded") === "true";

                // Toggle current dropdown
                button.setAttribute("aria-expanded", !isExpanded);
                dropdownMenu.classList.toggle("active", !isExpanded);

                // Close other dropdowns of the same type
                const isMainDropdown = dropdownMenu.classList.contains("dropdown-menu");
                safeGetElements(isMainDropdown ? ".dropdown-menu" : ".dropdown-submenu").forEach((menu) => {
                    if (menu !== dropdownMenu) {
                        menu.classList.remove("active");
                        if (menu.previousElementSibling) {
                            menu.previousElementSibling.setAttribute("aria-expanded", "false");
                        }
                    }
                });

                // Ensure parent dropdown remains open if it's a submenu
                if (button.closest(".dropdown-subitem")) {
                    const parentDropdown = button.closest(".dropdown-item");
                    if (parentDropdown) {
                        const parentButton = parentDropdown.querySelector("> button");
                        const parentMenu = parentDropdown.querySelector("> .dropdown-menu");
                        parentButton.setAttribute("aria-expanded", "true");
                        parentMenu.classList.add("active");
                    }
                }
            }
        });

        // Close dropdowns when clicking outside
        document.addEventListener("click", function (event) {
            if (window.innerWidth <= 1118 && !event.target.closest(".dropdown-item, .dropdown-subitem")) {
                safeGetElements(".dropdown-menu, .dropdown-submenu").forEach((menu) => {
                    menu.classList.remove("active");
                    if (menu.previousElementSibling) {
                        menu.previousElementSibling.setAttribute("aria-expanded", "false");
                    }
                });
            }
        });
    } else {
        console.warn('Navigation menu not found');
    }
});


const openSearch = document.getElementById('openSearch');
const searchOverlay = document.getElementById('searchOverlay');
const searchInput = document.getElementById('searchInput');

// Only add event listeners if all elements exist
if (openSearch && searchOverlay && searchInput) {
    // Open overlay
    openSearch.addEventListener('click', () => {
        searchOverlay.classList.add('active');
        searchInput.focus();
    });

    // Close overlay when clicking search icon again
    searchOverlay.addEventListener('click', (e) => {
        if (e.target === searchOverlay) {
            searchOverlay.classList.remove('active');
        }
    });
} else {
    console.warn('Search overlay elements not found:', {
        openSearch: !!openSearch,
        searchOverlay: !!searchOverlay,
        searchInput: !!searchInput
    });
}

function switchTab(tabName) {
    // Remove active class from all tabs and content
    safeGetElements('.tab-button').forEach(button => {
        button.classList.remove('active');
        button.setAttribute('aria-selected', 'false');
    });

    safeGetElements('.tab-content').forEach(content => {
        content.classList.remove('active');
    });

    // Add active class to selected tab and content
    const activeTabButton = safeGetElement(`#${tabName}-tab`);
    const activeTabContent = safeGetElement(`#${tabName}-panel`);

    if (activeTabButton && activeTabContent) {
        activeTabButton.classList.add('active');
        activeTabButton.setAttribute('aria-selected', 'true');
        activeTabContent.classList.add('active');
    }
}

// Make switchTab available globally for HTML onclick handlers
window.switchTab = switchTab;



// ==================--Swiper--======================
// Lazy Swiper initialization using Intersection Observer
let initializedSwipers = new Set();

// Configuration objects for different swipers
const swiperConfigs = {
    'featured-swiper': {
        loop: false,
        spaceBetween: 16,
        freeMode: false,
        grabCursor: true,
        mousewheel: {
            enabled: true,
            forceToAxis: true,
        },
        keyboard: {
            enabled: true,
            onlyInViewport: true,
        },
        touchEventsTarget: 'container',
        simulateTouch: true,
        allowTouchMove: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        slidesPerView: 1.2,
        speed: 1000,
        pagination: {
            el: '.featured-pagination',
            clickable: true,
            type: 'bullets',
        },
        breakpoints: {
            480: {
                slidesPerView: 1.2,
                spaceBetween: 15,
                centeredSlides: true,
                freeMode: { enabled: false },
            },
            768: {
                slidesPerView: 1.5,
                spaceBetween: 20,
                centeredSlides: false,
                freeMode: { enabled: false },
            },
            992: {
                slidesPerView: 1.7,
                spaceBetween: 15,
                centeredSlides: false,
            },
            1275: {
                slidesPerView: 2.1,
                spaceBetween: 15,
                centeredSlides: false,
            },
            1400: {
                slidesPerView: 2.3,
                spaceBetween: 15,
                centeredSlides: false,
            },
            1600: {
                slidesPerView: 2.5,
                spaceBetween: 15,
                centeredSlides: false,
            },
        },
    },
    'destinations-swiper': {
        loop: false,
        spaceBetween: 16,
        freeMode: false,
        grabCursor: true,
        mousewheel: {
            enabled: true,
            forceToAxis: true,
        },
        keyboard: {
            enabled: true,
            onlyInViewport: true,
        },
        touchEventsTarget: 'container',
        simulateTouch: true,
        allowTouchMove: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        slidesPerView: 1.1,
        speed: 1000,
        pagination: {
            el: '.destinations-pagination',
            clickable: true,
            type: 'bullets',
        },
        breakpoints: {
            320: {
                slidesPerView: 1.1,
                spaceBetween: 15,
                centeredSlides: true,
                freeMode: { enabled: false },
            },
            480: {
                slidesPerView: 1.5,
                spaceBetween: 15,
                centeredSlides: true,
                freeMode: { enabled: false },
            },
            768: {
                slidesPerView: 1.9,
                spaceBetween: 20,
                centeredSlides: false,
                freeMode: { enabled: false },
            },
            992: {
                slidesPerView: 2,
                spaceBetween: 15,
                centeredSlides: false,
            },
            1024: {
                slidesPerView: 2.1,
                spaceBetween: 15,
                centeredSlides: false,
            },
            1400: {
                slidesPerView: 2.5,
                spaceBetween: 15,
                centeredSlides: false,
            },
            1600: {
                slidesPerView: 3,
                spaceBetween: 15,
                centeredSlides: false,
            },
        },
    },
    'tours-swiper': {
        loop: false,
        spaceBetween: 16,
        freeMode: false,
        grabCursor: true,
        mousewheel: {
            enabled: true,
            forceToAxis: true,
        },
        keyboard: {
            enabled: true,
            onlyInViewport: true,
        },
        touchEventsTarget: 'container',
        simulateTouch: true,
        allowTouchMove: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        slidesPerView: 1.1,
        speed: 1000,
        pagination: {
            el: '.tours-pagination',
            clickable: true,
            type: 'bullets',
        },
        breakpoints: {
            320: {
                slidesPerView: 1.1,
                spaceBetween: 15,
                centeredSlides: true,
                freeMode: { enabled: false },
            },
            480: {
                slidesPerView: 1.5,
                spaceBetween: 15,
                centeredSlides: true,
                freeMode: { enabled: false },
            },
            768: {
                slidesPerView: 1.9,
                spaceBetween: 20,
                centeredSlides: false,
                freeMode: { enabled: false },
            },
            992: {
                slidesPerView: 2,
                spaceBetween: 15,
                centeredSlides: false,
            },
            1024: {
                slidesPerView: 2.1,
                spaceBetween: 15,
                centeredSlides: false,
            },
            1400: {
                slidesPerView: 2.5,
                spaceBetween: 15,
                centeredSlides: false,
            },
            1600: {
                slidesPerView: 3,
                spaceBetween: 15,
                centeredSlides: false,
            },
        },
    },

    'testimonial-swiper': {
        loop: false,
        spaceBetween: 16,
        freeMode: false,
        grabCursor: true,
        mousewheel: {
            enabled: true,
            forceToAxis: true,
        },
        keyboard: {
            enabled: true,
            onlyInViewport: true,
        },
        touchEventsTarget: 'container',
        simulateTouch: true,
        allowTouchMove: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        slidesPerView: 1.1,
        speed: 1000,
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
                freeMode: { enabled: false },
            },
            768: {
                slidesPerView: 1.8,
                spaceBetween: 20,
                centeredSlides: false,
                freeMode: { enabled: false },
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
    }
};

// Function to initialize a specific swiper
function initializeSwiper(className) {
    if (initializedSwipers.has(className)) {
        return; // Already initialized
    }

    const config = swiperConfigs[className];
    if (config) {
        try {
            // Disable autoplay initially to prevent performance issues
            const optimizedConfig = {
                ...config,
                autoplay: false, // Start without autoplay
            };

            const swiper = new Swiper(`.${className}`, optimizedConfig);
            initializedSwipers.add(className);

            // Enable autoplay after a short delay if configured
            if (config.autoplay) {
                setTimeout(() => {
                    swiper.autoplay.start();
                }, 1000);
            }

            console.log(`Swiper ${className} initialized`);
        } catch (error) {
            console.error(`Failed to initialize swiper ${className}:`, error);
        }
    }
}

// Intersection Observer for lazy loading swipers
const swiperObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            const swiperElement = entry.target;
            const swiperClass = swiperElement.classList.value.split(' ').find(cls => cls.includes('-swiper'));

            if (swiperClass && !initializedSwipers.has(swiperClass)) {
                // Use idle callback for better performance
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(() => {
                        initializeSwiper(swiperClass);
                    }, { timeout: 2000 });
                } else {
                    // Fallback for browsers without requestIdleCallback
                    requestAnimationFrame(() => {
                        setTimeout(() => {
                            initializeSwiper(swiperClass);
                        }, 100);
                    });
                }

                // Stop observing this element
                swiperObserver.unobserve(swiperElement);
            }
        }
    });
}, {
    rootMargin: '200px', // Start loading 200px before the element comes into view
    threshold: 0.1
});

// Observe all swiper elements when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const swiperElements = safeGetElements('.swiper[class*="-swiper"]');
    if (swiperElements.length > 0) {
        swiperElements.forEach(element => {
            swiperObserver.observe(element);
        });
    } else {
        console.warn('No swiper elements found');
    }
});


// Currency switching function
// TODO: Integrate with backend
function setCurrency(currency) {
    sessionStorage.setItem('currency', currency);
    location.reload(); // Reload page to show new currency
}

// Make setCurrency available globally for HTML onclick handlers
window.setCurrency = setCurrency;


