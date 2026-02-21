// Contact Form Handler
document.addEventListener('DOMContentLoaded', function () {
    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        contactForm.action = '/contact-form';
    }

    // Load countries into nationality and country code dropdowns
    loadCountries();

    // Counter functionality
    initializeCounters();

    // Handle form submission
    if (contactForm) {
        contactForm.addEventListener('submit', handleSubmit);
    }

    // Handle nationality change to auto-fill country code
    const nationalitySelect = document.getElementById('nationality');
    const countryCodeSelect = document.getElementById('country-code');

    if (nationalitySelect && countryCodeSelect) {
        nationalitySelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const phoneCode = selectedOption.dataset.phoneCode;
            if (phoneCode) {
                // Find and select the matching country code
                const codeOption = Array.from(countryCodeSelect.options).find(
                    option => option.value === phoneCode
                );
                if (codeOption) {
                    countryCodeSelect.value = phoneCode;
                }
            }
        });
    }

    async function loadCountries() {
        try {
            const response = await fetch(`/api/countries`);
            const countries = await response.json();

            // Populate nationality dropdown
            const nationalitySelect = document.getElementById('nationality');
            if (nationalitySelect) {
                nationalitySelect.innerHTML = '<option value="">Select your Nationality *</option>';
                countries.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.name;
                    option.textContent = `${country.flag} ${country.name}`;
                    option.dataset.phoneCode = country.phone_code;
                    nationalitySelect.appendChild(option);
                });
            }

            // Populate country code dropdown
            const countryCodeSelect = document.getElementById('country-code');
            if (countryCodeSelect) {
                countryCodeSelect.innerHTML = '<option value="">Country Code *</option>';
                countries.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.phone_code;
                    option.textContent = `${country.phone_code} (${country.name})`;
                    countryCodeSelect.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Error loading countries:', error);
        }
    }

    function initializeCounters() {
        const counterButtons = document.querySelectorAll('[data-counter]');

        counterButtons.forEach(button => {
            if (button.dataset.init === '1') return;

            button.addEventListener('click', function () {
                const counter = this.dataset.counter;
                const action = this.dataset.action;
                const valueElement = document.querySelector(`[data-counter-value="${counter}"]`);
                const decreaseBtn = document.querySelector(`[data-counter="${counter}"][data-action="decrease"]`);

                let currentValue = parseInt(valueElement.textContent);

                if (action === 'increase') {
                    currentValue++;
                } else if (action === 'decrease' && currentValue > 0) {
                    currentValue--;
                }

                valueElement.textContent = currentValue;
                updateDecreaseButtons(counter);
            });

            button.dataset.init = '1';
        });

        updateDecreaseButtons();
    }

    function updateDecreaseButtons(counterName) {
        const targets = counterName
            ? [counterName]
            : Array.from(document.querySelectorAll('[data-counter-value]')).map(el => el.dataset.counterValue || el.getAttribute('data-counter-value'));

        targets.forEach(counter => {
            const valueElement = document.querySelector(`[data-counter-value="${counter}"]`);
            const decreaseBtn = document.querySelector(`[data-counter="${counter}"][data-action="decrease"]`);
            if (!valueElement || !decreaseBtn) return;

            const value = parseInt(valueElement.textContent);
            decreaseBtn.disabled = value === 0;
        });
    }

    async function handleSubmit(e) {
        e.preventDefault();

        const submitButton = contactForm.querySelector('button[type="submit"]');
        const originalText = submitButton.textContent;

        // Get form data
        const arrivalDate = document.getElementById('arrival').value;
        const departureDate = document.getElementById('departure').value;

        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            nationality: document.getElementById('nationality').value,
            phone: document.getElementById('country-code').value + document.getElementById('phone').value,
            noOfAdults: parseInt(document.querySelector('[data-counter-value="adults"]').textContent),
            noOfChildren: parseInt(document.querySelector('[data-counter-value="children"]').textContent),
            noOfInfants: parseInt(document.querySelector('[data-counter-value="infants"]').textContent),
            destination: document.getElementById('destination').value || null,
            flight_offer: document.getElementById('flight-offer').checked,
            message: document.getElementById('requirements').value || null,
        };

        // Only include dates if they have values
        if (arrivalDate) {
            formData.arrival_date = arrivalDate;
        }
        if (departureDate) {
            formData.departure_date = departureDate;
        }

        // Disable submit button
        submitButton.disabled = true;
        submitButton.textContent = 'Submitting...';

        try {
            const response = await fetch(contactForm.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                const redirectTarget = normalizeRedirect(result.redirect_url);
                if (redirectTarget) {
                    window.location.href = redirectTarget;
                    return;
                }

                // Show success message
                showMessage(result.message, 'success');
                // Reset form
                contactForm.reset();
                // Reset counters
                document.querySelector('[data-counter-value="adults"]').textContent = '2';
                document.querySelector('[data-counter-value="children"]').textContent = '0';
                document.querySelector('[data-counter-value="infants"]').textContent = '0';
                initializeCounters();
                // Re-enable submit button
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            } else {
                // Show error messages
                if (result.errors) {
                    const errorMessages = Object.values(result.errors).flat().join('\n');
                    showMessage(errorMessages, 'error');
                } else {
                    showMessage(result.message || 'An error occurred. Please try again.', 'error');
                }
                // Re-enable submit button
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            }
        } catch (error) {
            console.error('Error submitting form:', error);
            showMessage('An error occurred while submitting the form. Please try again.', 'error');
            // Re-enable submit button
            submitButton.disabled = false;
            submitButton.textContent = originalText;
        }
    }

    function showMessage(message, type) {
        // Create message element
        const messageDiv = document.createElement('div');
        messageDiv.className = `form-message form-message--${type}`;
        messageDiv.textContent = message;
        messageDiv.style.cssText = `
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 0.5rem;
            font-weight: 500;
            ${type === 'success'
                ? 'background-color: #d1fae5; color: #065f46; border: 1px solid #10b981;'
                : 'background-color: #fee2e2; color: #991b1b; border: 1px solid #ef4444;'}
        `;

        // Insert before submit button
        const submitButton = contactForm.querySelector('button[type="submit"]');
        submitButton.parentNode.insertBefore(messageDiv, submitButton);

        // Remove message after 5 seconds
        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }

    function normalizeRedirect(url) {
        if (!url) return '';
        try {
            const parsed = new URL(url, window.location.origin);
            if (parsed.pathname.startsWith('/en/')) {
                parsed.pathname = parsed.pathname.replace(/^\/en\//, '/');
            }
            return parsed.pathname + parsed.search + parsed.hash;
        } catch (e) {
            return url.replace(/^\/en\//, '/');
        }
    }
});
