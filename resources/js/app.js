

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


// ========================================
// 1. LARAVEL BOOTSTRAP
// ========================================

import './bootstrap';


// ========================================
// 2. BOOTSTRAP JAVASCRIPT
// ========================================

import 'bootstrap/dist/js/bootstrap.bundle.min.js';


// ========================================
// 3. SWEETALERT2
// ========================================

import Swal from 'sweetalert2';

window.Swal = Swal;


// ========================================
// 4. CUSTOM JAVASCRIPT
// ========================================

// Add your application JavaScript here

const bucCarouselElement = document.querySelector('#bucCarousel');

if (bucCarouselElement) {
    const progress = bucCarouselElement.querySelector('#bucCarouselProgress');

    const restartCarouselProgress = () => {
        if (!progress) {
            return;
        }

        progress.classList.remove('is-running');
        void progress.offsetWidth;
        progress.classList.add('is-running');
    };

    restartCarouselProgress();

    bucCarouselElement.addEventListener('slid.bs.carousel', restartCarouselProgress);
    bucCarouselElement.addEventListener('mouseenter', () => {
        const carousel = window.bootstrap?.Carousel.getInstance(bucCarouselElement);
        carousel?.pause();
        progress?.classList.remove('is-running');
    });
    bucCarouselElement.addEventListener('mouseleave', () => {
        const carousel = window.bootstrap?.Carousel.getInstance(bucCarouselElement);
        carousel?.cycle();
        restartCarouselProgress();
    });
}

document.querySelectorAll('.store-filter-form').forEach((form) => {
    const brandSearch = form.querySelector('.store-filter-brand-search');
    const brandOptions = Array.from(form.querySelectorAll('.store-filter-brand-option'));
    const maximumPrice = form.querySelector('[name="max_price"]');
    const maximumPriceRange = form.querySelector('.store-filter-price-range');

    brandSearch?.addEventListener('input', () => {
        const searchTerm = brandSearch.value.trim().toLowerCase();

        brandOptions.forEach((brandOption) => {
            brandOption.hidden = !brandOption.textContent.toLowerCase().includes(searchTerm);
        });
    });

    maximumPriceRange?.addEventListener('input', () => {
        if (maximumPrice) {
            maximumPrice.value = maximumPriceRange.value;
        }
    });

    maximumPrice?.addEventListener('input', () => {
        if (maximumPriceRange) {
            maximumPriceRange.value = maximumPrice.value;
        }
    });

    form.addEventListener('reset', () => {
        window.requestAnimationFrame(() => {
            brandOptions.forEach((brandOption) => {
                brandOption.hidden = false;
            });

            if (maximumPrice && maximumPriceRange) {
                maximumPriceRange.value = maximumPrice.value;
            }
        });
    });
});

const storeCatalog = document.querySelector('#storeCatalog');

if (storeCatalog) {
    const productGrid = storeCatalog.querySelector('[data-store-product-grid]');
    const products = Array.from(storeCatalog.querySelectorAll('[data-store-product]'));
    const brandButtons = Array.from(storeCatalog.querySelectorAll('[data-store-brand]'));
    const sortControl = storeCatalog.querySelector('[data-store-sort]');
    const resultCount = storeCatalog.querySelector('[data-store-result-count]');
    const emptyState = storeCatalog.querySelector('[data-store-empty]');
    let activeBrand = 'all';

    const updateProducts = () => {
        const visibleProducts = products.filter((product) => {
            const isVisible = activeBrand === 'all' || product.dataset.brand === activeBrand;
            product.hidden = !isVisible;

            return isVisible;
        });

        if (sortControl?.value === 'price-low') {
            visibleProducts.sort((first, second) => Number(first.dataset.price) - Number(second.dataset.price));
        } else if (sortControl?.value === 'price-high') {
            visibleProducts.sort((first, second) => Number(second.dataset.price) - Number(first.dataset.price));
        } else if (sortControl?.value === 'name') {
            visibleProducts.sort((first, second) => first.dataset.name.localeCompare(second.dataset.name));
        }

        visibleProducts.forEach((product) => productGrid?.append(product));

        if (resultCount) {
            resultCount.textContent = String(visibleProducts.length);
        }

        if (emptyState) {
            emptyState.hidden = visibleProducts.length > 0;
        }
    };

    brandButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeBrand = button.dataset.storeBrand;

            brandButtons.forEach((brandButton) => {
                const isActive = brandButton === button;
                brandButton.classList.toggle('is-active', isActive);
                brandButton.setAttribute('aria-pressed', String(isActive));
            });

            updateProducts();
        });
    });

    sortControl?.addEventListener('change', updateProducts);

    storeCatalog.querySelectorAll('[data-store-favorite]').forEach((button) => {
        button.addEventListener('click', () => {
            const isFavorite = button.getAttribute('aria-pressed') !== 'true';
            const icon = button.querySelector('i');

            button.setAttribute('aria-pressed', String(isFavorite));
            button.setAttribute('aria-label', `${isFavorite ? 'Remove' : 'Add'} ${button.closest('[data-name]').dataset.name} ${isFavorite ? 'from' : 'to'} favourites`);
            icon?.classList.toggle('fa-solid', isFavorite);
            icon?.classList.toggle('fa-regular', !isFavorite);
        });
    });

    storeCatalog.querySelectorAll('[data-store-add]').forEach((button) => {
        button.addEventListener('click', () => {
            const productName = button.closest('[data-name]').dataset.name;
            const checkIcon = button.querySelector('.fa-plus');

            button.classList.add('is-added');
            button.setAttribute('aria-label', `${productName} added to cart`);
            checkIcon?.classList.replace('fa-plus', 'fa-check');
        });
    });
}

// ========================================
// 5. CUSTOM CSS SCRIPT
// ========================================

import '../css/style.css';