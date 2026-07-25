/**
 * PG Life Property Detail Page JS
 */

document.addEventListener('DOMContentLoaded', function () {
    // Carousel Auto-play initialization if present
    const detailCarousel = document.getElementById('propertyDetailCarousel');
    if (detailCarousel) {
        new bootstrap.Carousel(detailCarousel, {
            interval: 4000,
            ride: 'carousel'
        });
    }

    // Pre-Book Modal Trigger & Submission Logic
    const prebookTriggerBtn = document.getElementById('prebook-trigger-btn');
    const prebookModalEl = document.getElementById('prebook-modal');
    const loginModalEl = document.getElementById('login-modal');

    if (prebookTriggerBtn) {
        prebookTriggerBtn.addEventListener('click', function () {
            // Check if user is logged in using the global IS_LOGGED_IN variable or session flag
            if (typeof IS_LOGGED_IN !== 'undefined' && !IS_LOGGED_IN) {
                if (loginModalEl) {
                    const loginModal = new bootstrap.Modal(loginModalEl);
                    loginModal.show();
                }
                return;
            }

            // Open Pre-Book Modal
            if (prebookModalEl) {
                // Reset form state
                const formBody = document.getElementById('prebook-form-body');
                const successBody = document.getElementById('prebook-success-body');
                const errorDiv = document.getElementById('prebook-error');
                
                if (formBody) formBody.classList.remove('d-none');
                if (successBody) successBody.classList.add('d-none');
                if (errorDiv) {
                    errorDiv.classList.add('d-none');
                    errorDiv.textContent = '';
                }

                const prebookModal = new bootstrap.Modal(prebookModalEl);
                prebookModal.show();
            }
        });
    }

    // Submit Pre-Booking Form via AJAX
    const prebookSubmitBtn = document.getElementById('prebook-submit-btn');
    const prebookForm = document.getElementById('prebook-form');

    if (prebookSubmitBtn && prebookForm) {
        prebookSubmitBtn.addEventListener('click', function (e) {
            e.preventDefault();
            
            const moveInDateInput = document.getElementById('prebook-date');
            const errorDiv = document.getElementById('prebook-error');

            if (!moveInDateInput || !moveInDateInput.value) {
                if (errorDiv) {
                    errorDiv.textContent = 'Please select a valid move-in date.';
                    errorDiv.classList.remove('d-none');
                }
                return;
            }

            const formData = new FormData(prebookForm);
            prebookSubmitBtn.disabled = true;
            prebookSubmitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Booking...';

            fetch('api/prebook.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                prebookSubmitBtn.disabled = false;
                prebookSubmitBtn.innerHTML = '<i class="fa-solid fa-calendar-check me-2"></i> Confirm Pre-Booking';

                if (data.redirect === 'login') {
                    if (prebookModalEl) {
                        const prebookModal = bootstrap.Modal.getInstance(prebookModalEl);
                        if (prebookModal) prebookModal.hide();
                    }
                    if (loginModalEl) {
                        const loginModal = new bootstrap.Modal(loginModalEl);
                        loginModal.show();
                    }
                    return;
                }

                if (data.success) {
                    const formBody = document.getElementById('prebook-form-body');
                    const successBody = document.getElementById('prebook-success-body');
                    if (formBody) formBody.classList.add('d-none');
                    if (successBody) successBody.classList.remove('d-none');
                } else {
                    if (errorDiv) {
                        errorDiv.textContent = data.message || 'Pre-booking failed. Please try again.';
                        errorDiv.classList.remove('d-none');
                    }
                }
            })
            .catch(err => {
                prebookSubmitBtn.disabled = false;
                prebookSubmitBtn.innerHTML = '<i class="fa-solid fa-calendar-check me-2"></i> Confirm Pre-Booking';
                if (errorDiv) {
                    errorDiv.textContent = 'An unexpected network error occurred.';
                    errorDiv.classList.remove('d-none');
                }
            });
        });
    }
});
