/**
 * PG Life Property Listing Page Handler
 * Interactive Sorting by Rent (Asc/Desc), Rating (Asc/Desc), and Gender Filtering
 */

document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('properties-container');
    if (!container) return;

    const cardsArray = Array.from(container.children);

    const sortRentAscBtn  = document.getElementById('sort-rent-asc');
    const sortRentDescBtn = document.getElementById('sort-rent-desc');
    const sortRatingBtn   = document.getElementById('sort-rating-desc');
    const filterGenderBtns = document.querySelectorAll('.filter-gender-btn');

    let currentSort = 'default';
    let currentGender = 'all';

    // Filter Logic
    filterGenderBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterGenderBtns.forEach(b => b.classList.remove('active', 'btn-primary-custom'));
            filterGenderBtns.forEach(b => b.classList.add('btn-outline-secondary'));

            this.classList.remove('btn-outline-secondary');
            this.classList.add('active', 'btn-primary-custom');

            currentGender = this.getAttribute('data-gender');
            applyFiltersAndSorting();
        });
    });

    // Sort Rent Low to High
    if (sortRentAscBtn) {
        sortRentAscBtn.addEventListener('click', function () {
            currentSort = 'rent-asc';
            updateSortUI(this);
            applyFiltersAndSorting();
        });
    }

    // Sort Rent High to Low
    if (sortRentDescBtn) {
        sortRentDescBtn.addEventListener('click', function () {
            currentSort = 'rent-desc';
            updateSortUI(this);
            applyFiltersAndSorting();
        });
    }

    // Sort Highest Rating
    if (sortRatingBtn) {
        sortRatingBtn.addEventListener('click', function () {
            currentSort = 'rating-desc';
            updateSortUI(this);
            applyFiltersAndSorting();
        });
    }

    function updateSortUI(activeBtn) {
        [sortRentAscBtn, sortRentDescBtn, sortRatingBtn].forEach(btn => {
            if (btn) btn.classList.remove('btn-primary', 'text-white');
        });
        if (activeBtn) activeBtn.classList.add('btn-primary', 'text-white');
    }

    function applyFiltersAndSorting() {
        let filtered = cardsArray.filter(card => {
            const gender = card.getAttribute('data-gender');
            if (currentGender === 'all') return true;
            return gender === currentGender;
        });

        if (currentSort === 'rent-asc') {
            filtered.sort((a, b) => parseInt(a.getAttribute('data-rent')) - parseInt(b.getAttribute('data-rent')));
        } else if (currentSort === 'rent-desc') {
            filtered.sort((a, b) => parseInt(b.getAttribute('data-rent')) - parseInt(a.getAttribute('data-rent')));
        } else if (currentSort === 'rating-desc') {
            filtered.sort((a, b) => parseFloat(b.getAttribute('data-rating')) - parseFloat(a.getAttribute('data-rating')));
        }

        // Re-render
        container.innerHTML = '';
        if (filtered.length === 0) {
            document.getElementById('no-properties-found').classList.remove('d-none');
        } else {
            document.getElementById('no-properties-found').classList.add('d-none');
            filtered.forEach(card => container.appendChild(card));
        }
    }
});
