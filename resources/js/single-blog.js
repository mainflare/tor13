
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

 
})();
