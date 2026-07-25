/**
 * PG Life Common JavaScript Handlers
 * AJAX Login/Signup, Toast Notifications, Global Favourites Toggle
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Signup Form Submission via AJAX
    const signupForm = document.getElementById('signup-form');
    if (signupForm) {
        signupForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const alertBox = document.getElementById('signup-alert');
            alertBox.classList.add('d-none');

            const formData = new FormData(signupForm);

            fetch('api/signup_submit.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    alertBox.textContent = data.message;
                    alertBox.classList.remove('d-none');
                }
            })
            .catch(err => {
                alertBox.textContent = 'An error occurred. Please try again.';
                alertBox.classList.remove('d-none');
            });
        });
    }

    // 2. Login Form Submission via AJAX
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const alertBox = document.getElementById('login-alert');
            alertBox.classList.add('d-none');

            const formData = new FormData(loginForm);

            fetch('api/login_submit.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    alertBox.textContent = data.message;
                    alertBox.classList.remove('d-none');
                }
            })
            .catch(err => {
                alertBox.textContent = 'An error occurred. Please try again.';
                alertBox.classList.remove('d-none');
            });
        });
    }

    // 3. Global Heart (Interested/Favourite) Button Toggle via AJAX
    document.body.addEventListener('click', function (e) {
        const heartBtn = e.target.closest('.heart-btn');
        if (!heartBtn) return;

        e.preventDefault();
        const propertyId = heartBtn.getAttribute('data-property-id');

        const formData = new FormData();
        formData.append('property_id', propertyId);

        fetch('api/toggle_like.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (!data.is_logged_in) {
                // Trigger Login Modal if not logged in
                const loginModal = new bootstrap.Modal(document.getElementById('login-modal'));
                loginModal.show();
                showToast(data.message, 'warning');
                return;
            }

            if (data.success) {
                const icon = heartBtn.querySelector('i');
                if (data.is_interested) {
                    heartBtn.classList.add('interested');
                    icon.classList.remove('fa-regular');
                    icon.classList.add('fa-solid');
                } else {
                    heartBtn.classList.remove('interested');
                    icon.classList.remove('fa-solid');
                    icon.classList.add('fa-regular');
                }

                // Update counter if element exists on page
                const counterSpan = document.getElementById(`interested-count-${propertyId}`);
                if (counterSpan) {
                    counterSpan.textContent = data.interest_count;
                }

                // If on dashboard, remove property card dynamically on unlike
                const isDashboard = document.getElementById('dashboard-container');
                if (isDashboard && !data.is_interested) {
                    const cardWrapper = heartBtn.closest('.col-lg-4, .col-md-6');
                    if (cardWrapper) {
                        cardWrapper.remove();
                        // Check if dashboard empty
                        const remainingCards = document.querySelectorAll('#favourite-properties-grid .property-card');
                        if (remainingCards.length === 0) {
                            document.getElementById('no-favourites-msg').classList.remove('d-none');
                        }
                    }
                }

                showToast(data.message, 'success');
            }
        })
        .catch(err => {
            showToast('Unable to update favourite status.', 'danger');
        });
    });
});

/**
 * Toast Helper
 */
function showToast(message, type = 'info') {
    const toastEl = document.getElementById('app-toast');
    const toastMessage = document.getElementById('toast-message');
    if (!toastEl || !toastMessage) return;

    toastMessage.textContent = message;
    toastEl.className = `toast align-items-center text-bg-${type} border-0`;
    
    const toast = new bootstrap.Toast(toastEl);
    toast.show();
}
