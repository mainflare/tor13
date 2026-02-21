// TOURS FILTERING AND SORTING FUNCTIONALITY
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

// Handle filter changes (destination, category)
const filterRadios = filterForm.querySelectorAll('input[type="radio"][name="destination"],
input[type="radio"][name="category"]');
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
if (minDurationInput) minDurationInput.value = '';
if (maxDurationInput) maxDurationInput.value = '';

switch(value) {
case '1':
if (minDurationInput) minDurationInput.value = '1';
if (maxDurationInput) maxDurationInput.value = '1';
break;
case '2-4':
if (minDurationInput) minDurationInput.value = '2';
if (maxDurationInput) maxDurationInput.value = '4';
break;
case '5-9':
if (minDurationInput) minDurationInput.value = '5';
if (maxDurationInput) maxDurationInput.value = '9';
break;
case '10-15':
if (minDurationInput) minDurationInput.value = '10';
if (maxDurationInput) maxDurationInput.value = '15';
break;
case '15+':
if (minDurationInput) minDurationInput.value = '15';
if (maxDurationInput) maxDurationInput.value = '';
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
const minValueInput = document.querySelector('.price-range__value--min');
if (minValueInput) {
minValueInput.value = input.value;
// Update the form input
const minPriceInput = document.querySelector('input[name="min_price"]');
if (minPriceInput) minPriceInput.value = input.value;
}
} else {
const maxValueInput = document.querySelector('.price-range__value--max');
if (maxValueInput) {
maxValueInput.value = input.value;
// Update the form input
const maxPriceInput = document.querySelector('input[name="max_price"]');
if (maxPriceInput) maxPriceInput.value = input.value;
}
}

clearTimeout(priceTimeout);
priceTimeout = setTimeout(() => {
filterForm.submit();
}, 500);
});
});
})();