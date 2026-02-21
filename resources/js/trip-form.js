// Trip Form Handler
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.inquiry-form');
    const tourSelect = form.querySelector('#tour-select');
    const nationalitySelect = form.querySelector('.form-group__select[name="nationality"]');
    const codeInput = form.querySelector('input[name="phone_code"]');

    // Get current locale from HTML lang attribute
    const locale = document.documentElement.lang || 'en';

    // Build API base path (default locale 'en' has no prefix)
    const apiBasePath = locale === 'en' ? '' : `/${locale}`;

    // Determine current tour id (from data attribute or global window var)
    const currentTourId = (function () {
        const dataAttr = tourSelect?.dataset?.currentTour;
        if (dataAttr && dataAttr !== '') return dataAttr;
        if (window.currentTourId) return window.currentTourId;
        return null;
    })();

    // Load tours
    async function loadTours() {
        try {
            const response = await fetch(`${apiBasePath}/api/tours-list`);
            const tours = await response.json();

            // Clear existing options except the first one
            tourSelect.innerHTML = '<option value="">Select a tour</option>';

            // Add tour options
            tours.forEach(tour => {
                const option = document.createElement('option');
                option.value = tour.id;
                option.textContent = tour.title;
                tourSelect.appendChild(option);
            });

            // If we're on a tour page, pre-select the current tour
            if (currentTourId) {
                const tourIdString = String(currentTourId);
                tourSelect.value = tourIdString;

                // Verify selection succeeded
                if (tourSelect.value === tourIdString) {
                    console.log(`Tour auto-selected: ${tourSelect.options[tourSelect.selectedIndex]?.textContent}`);
                } else {
                    console.warn(`Failed to auto-select tour ID: ${currentTourId}. Tour may not be published or available.`);
                    console.log('Available tour IDs:', tours.map(t => t.id));
                }
            }
        } catch (error) {
            console.error('Error loading tours:', error);
        }
    }

    // Load countries
    async function loadCountries() {
        try {
            const response = await fetch(`${apiBasePath}/api/countries`);
            const countries = await response.json();

            // Clear existing options except the first one
            nationalitySelect.innerHTML = '<option value="">Select nationality</option>';

            // Add country options
            countries.forEach(country => {
                const option = document.createElement('option');
                option.value = country.name;
                option.dataset.countryCode = country.code;
                option.dataset.phoneCode = country.phone_code;
                option.textContent = country.name;
                nationalitySelect.appendChild(option);
            });
        } catch (error) {
            console.error('Error loading countries:', error);
        }
    }

    // Update phone code when nationality is selected
    nationalitySelect.addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const phoneCode = selectedOption.dataset.phoneCode;
        if (phoneCode) {
            codeInput.value = phoneCode;
        }
    });

    // Handle form submission
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        // Get tour ID from selected tour
        const tourId = tourSelect.value;

        if (!tourId) {
            alert('Please select a tour from the list');
            return;
        }

        // Get form data
        const formData = {
            tour_id: parseInt(tourId),
            name: form.querySelector('input[name="name"]').value,
            email: form.querySelector('input[name="email"]').value,
            nationality: nationalitySelect.value,
            phone: codeInput.value + form.querySelector('input[name="phone_number"]').value,
            noOfAdults: parseInt(document.getElementById('customize-adults').textContent),
            noOfChildren: parseInt(document.getElementById('customize-children').textContent),
            noOfInfants: parseInt(document.getElementById('customize-infants').textContent),
            message: form.querySelector('textarea[name="message"]').value
        };

        // Disable submit button
        const submitBtn = form.querySelector('.form-submit');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';

        try {
            const response = await fetch(`${apiBasePath}/trip-form`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                // Redirect to confirmation page if redirect_url is provided
                if (result.redirect_url) {
                    window.location.href = result.redirect_url;
                } else {
                    alert(result.message);
                    form.reset();
                    // Reset counters
                    document.getElementById('customize-adults').textContent = '2';
                    document.getElementById('customize-children').textContent = '0';
                    document.getElementById('customize-infants').textContent = '0';
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Submit Inquiry';
                }
            } else {
                if (result.errors) {
                    const errorMessages = Object.values(result.errors).flat().join('\n');
                    alert('Please fix the following errors:\n' + errorMessages);
                } else {
                    alert(result.message || 'An error occurred. Please try again.');
                }
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit Inquiry';
            }
        } catch (error) {
            console.error('Error submitting form:', error);
            alert('An error occurred while submitting your inquiry. Please try again.');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Submit Inquiry';
        }
    });

    // Load initial data
    loadTours();
    loadCountries();
});
