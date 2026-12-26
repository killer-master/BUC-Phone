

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

const storeCatalog = document.querySelector('#storeCatalog');

const shoppingDrawer = document.querySelector('#bucShoppingDrawer');
const shoppingNotice = shoppingDrawer?.querySelector('[data-store-notice]');

const showShoppingNotice = (message) => {
    if (shoppingNotice) {
        shoppingNotice.textContent = message;
        shoppingNotice.hidden = false;
    }
};

const readShoppingItems = (key) => {
    let storedItems;

    try {
        storedItems = window.localStorage.getItem(key);
    } catch {
        showShoppingNotice('Your browser could not access saved shopping data. Check its storage settings.');
        return [];
    }

    if (!storedItems) {
        return [];
    }

    let items;

    try {
        items = JSON.parse(storedItems);
    } catch {
        showShoppingNotice('Saved shopping data is invalid. Remove this site’s saved data and try again.');
        return [];
    }

    if (!Array.isArray(items)) {
        showShoppingNotice('Saved shopping data is invalid. Remove this site’s saved data and try again.');
        return [];
    }

    return items
        .filter((item) => item && typeof item.id === 'string' && typeof item.name === 'string')
        .map((item) => ({
            id: item.id,
            name: item.name,
            brand: typeof item.brand === 'string' ? item.brand : '',
            price: Number.isFinite(Number(item.price)) ? Number(item.price) : 0,
            image: typeof item.image === 'string' ? item.image : '',
            imageAlt: typeof item.imageAlt === 'string' ? item.imageAlt : '',
            ...(item.quantity !== undefined ? { quantity: Math.max(1, Number.parseInt(item.quantity, 10) || 1) } : {}),
        }));
};

let cartItems = readShoppingItems('buc-phone-cart').map((item) => ({
    ...item,
    quantity: Math.max(1, Number.parseInt(item.quantity, 10) || 1),
}));
let favoriteItems = readShoppingItems('buc-phone-favorites');

const saveShoppingItems = (key, items) => {
    try {
        window.localStorage.setItem(key, JSON.stringify(items));
        return true;
    } catch {
        showShoppingNotice('Your browser could not save this change. Check its storage settings.');
        return false;
    }
};

const formatShoppingPrice = (price) => new Intl.NumberFormat('en-IE', {
    style: 'currency',
    currency: 'EUR',
}).format(Number(price) || 0);

const getProductFromCard = (card) => ({
    id: card.dataset.productId,
    name: card.dataset.name,
    brand: card.dataset.brand,
    price: Number(card.dataset.price),
    image: card.querySelector('.store-product-image > img')?.getAttribute('src') ?? '',
    imageAlt: card.querySelector('.store-product-image > img')?.alt ?? '',
});

const updateFavoriteButtons = () => {
    document.querySelectorAll('[data-store-favorite]').forEach((button) => {
        const product = button.closest('[data-product-id]');
        const isFavorite = favoriteItems.some((item) => item.id === product?.dataset.productId);
        const icon = button.querySelector('i');

        button.setAttribute('aria-pressed', String(isFavorite));
        button.setAttribute('aria-label', `${isFavorite ? 'Remove' : 'Add'} ${product?.dataset.name} ${isFavorite ? 'from' : 'to'} favourites`);
        icon?.classList.toggle('fa-solid', isFavorite);
        icon?.classList.toggle('fa-regular', !isFavorite);
    });
};

const updateCartButtons = () => {
    document.querySelectorAll('[data-store-add]').forEach((button) => {
        const product = button.closest('[data-product-id]');
        const isInCart = cartItems.some((item) => item.id === product?.dataset.productId);
        const icon = button.querySelector('i');

        button.classList.toggle('is-added', isInCart);
        button.setAttribute('aria-label', `${isInCart ? 'Added' : 'Add'} ${product?.dataset.name} ${isInCart ? 'to cart' : 'to your cart'}`);
        icon?.classList.toggle('fa-check', isInCart);
        icon?.classList.toggle('fa-plus', !isInCart);
    });
};

const createShoppingItem = (item, type) => {
    const row = document.createElement('article');
    row.className = 'buc-shopping-item';

    const image = document.createElement('img');
    image.className = 'buc-shopping-item__image';
    image.src = item.image;
    image.alt = item.imageAlt ?? '';
    image.loading = 'lazy';

    const details = document.createElement('div');
    details.className = 'buc-shopping-item__details';

    const name = document.createElement('h3');
    name.textContent = item.name;

    const price = document.createElement('p');
    price.className = 'buc-shopping-item__price';
    price.textContent = formatShoppingPrice(item.price);

    details.append(name, price);

    const actions = document.createElement('div');
    actions.className = 'buc-shopping-item__actions';

    if (type === 'cart') {
        const quantity = document.createElement('div');
        quantity.className = 'buc-shopping-item__quantity';
        quantity.setAttribute('aria-label', `Quantity: ${item.quantity}`);

        const decrease = document.createElement('button');
        decrease.type = 'button';
        decrease.dataset.storeAction = 'decrease';
        decrease.dataset.productId = item.id;
        decrease.setAttribute('aria-label', `Remove one ${item.name} from cart`);
        decrease.textContent = '−';

        const count = document.createElement('span');
        count.textContent = item.quantity;

        const increase = document.createElement('button');
        increase.type = 'button';
        increase.dataset.storeAction = 'increase';
        increase.dataset.productId = item.id;
        increase.setAttribute('aria-label', `Add one ${item.name} to cart`);
        increase.textContent = '+';

        quantity.append(decrease, count, increase);
        actions.append(quantity);
    } else {
        const addToCart = document.createElement('button');
        addToCart.type = 'button';
        addToCart.dataset.storeAction = 'add-favorite-to-cart';
        addToCart.dataset.productId = item.id;
        addToCart.className = 'buc-shopping-item__add';
        addToCart.setAttribute('aria-label', `Add ${item.name} to cart`);
        addToCart.innerHTML = '<i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>';
        actions.append(addToCart);
    }

    const remove = document.createElement('button');
    remove.type = 'button';
    remove.dataset.storeAction = type === 'cart' ? 'remove-cart' : 'remove-favorite';
    remove.dataset.productId = item.id;
    remove.className = 'buc-shopping-item__remove';
    remove.setAttribute('aria-label', `Remove ${item.name} from ${type === 'cart' ? 'cart' : 'favourites'}`);
    remove.innerHTML = '<i class="fa-regular fa-trash-can" aria-hidden="true"></i>';
    actions.append(remove);

    row.append(image, details, actions);

    return row;
};

const renderShoppingDrawer = () => {
    if (!shoppingDrawer) {
        return;
    }

    const cartCount = cartItems.reduce((total, item) => total + item.quantity, 0);
    const favoriteCount = favoriteItems.length;

    document.querySelectorAll('[data-store-cart-count]').forEach((element) => {
        element.textContent = cartCount;

        if (element.closest('.buc-nav-preview')) {
            element.hidden = cartCount === 0;
        }
    });

    document.querySelectorAll('[data-store-wishlist-count]').forEach((element) => {
        element.textContent = favoriteCount;

        if (element.closest('.buc-nav-preview')) {
            element.hidden = favoriteCount === 0;
        }
    });

    const cartList = shoppingDrawer.querySelector('[data-store-cart-items]');
    const favoriteList = shoppingDrawer.querySelector('[data-store-wishlist-items]');
    cartList?.replaceChildren(...cartItems.map((item) => createShoppingItem(item, 'cart')));
    favoriteList?.replaceChildren(...favoriteItems.map((item) => createShoppingItem(item, 'wishlist')));

    const cartEmpty = shoppingDrawer.querySelector('[data-store-cart-empty]');
    const favoriteEmpty = shoppingDrawer.querySelector('[data-store-wishlist-empty]');
    const cartSummary = shoppingDrawer.querySelector('[data-store-cart-summary]');

    if (cartEmpty) {
        cartEmpty.hidden = cartItems.length > 0;
    }

    if (favoriteEmpty) {
        favoriteEmpty.hidden = favoriteItems.length > 0;
    }

    if (cartSummary) {
        cartSummary.hidden = cartItems.length === 0;
    }

    const cartTotal = shoppingDrawer.querySelector('[data-store-cart-total]');
    if (cartTotal) {
        cartTotal.textContent = formatShoppingPrice(cartItems.reduce(
            (total, item) => total + (Number(item.price) || 0) * item.quantity,
            0,
        ));
    }

    updateFavoriteButtons();
    updateCartButtons();
};

const selectShoppingTab = (tab) => {
    if (!shoppingDrawer || !['cart', 'wishlist'].includes(tab)) {
        return;
    }

    shoppingDrawer.querySelectorAll('[data-store-tab]').forEach((button) => {
        const isActive = button.dataset.storeTab === tab;
        button.classList.toggle('is-active', isActive);
        button.setAttribute('aria-selected', String(isActive));
        button.tabIndex = isActive ? 0 : -1;
    });

    shoppingDrawer.querySelectorAll('[data-store-panel]').forEach((panel) => {
        panel.hidden = panel.dataset.storePanel !== tab;
    });
};

if (storeCatalog) {
    const productGrid = storeCatalog.querySelector('[data-store-product-grid]');
    const products = Array.from(storeCatalog.querySelectorAll('[data-store-product]'));
    const brandButtons = Array.from(storeCatalog.querySelectorAll('[data-store-brand]'));
    const sortControl = storeCatalog.querySelector('[data-store-sort]');
    const resultCount = storeCatalog.querySelector('[data-store-result-count]');
    const emptyState = storeCatalog.querySelector('[data-store-empty]');
    const filterForm = document.querySelector('.store-filter-form');
    const selectedBrand = new URLSearchParams(window.location.search).get('brand');
    let activeBrand = brandButtons.some((button) => button.dataset.storeBrand === selectedBrand)
        ? selectedBrand
        : 'all';

    const updateProducts = () => {
        const selectedBrands = Array.from(filterForm?.querySelectorAll('[name="brands[]"]:checked') ?? [])
            .map((input) => input.value);
        const selectedColors = Array.from(filterForm?.querySelectorAll('[name="colors[]"]:checked') ?? [])
            .map((input) => input.value);
        const minimumPrice = Number(filterForm?.querySelector('[name="min_price"]')?.value) || 0;
        const maximumPrice = Number(filterForm?.querySelector('[name="max_price"]')?.value) || Number.POSITIVE_INFINITY;

        const visibleProducts = products.filter((product) => {
            const isBrandSelected = activeBrand === 'all' || product.dataset.brand === activeBrand;
            const matchesSelectedBrands = selectedBrands.length === 0 || selectedBrands.includes(product.dataset.brand);
            const matchesSelectedColors = selectedColors.length === 0 || selectedColors.includes(product.dataset.tone);
            const price = Number(product.dataset.price);
            const matchesPrice = price >= minimumPrice && price <= maximumPrice;
            const isVisible = isBrandSelected && matchesSelectedBrands && matchesSelectedColors && matchesPrice;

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
        const isActive = button.dataset.storeBrand === activeBrand;
        button.classList.toggle('is-active', isActive);
        button.setAttribute('aria-pressed', String(isActive));

        button.addEventListener('click', () => {
            activeBrand = button.dataset.storeBrand;

            brandButtons.forEach((brandButton) => {
                const isSelected = brandButton === button;
                brandButton.classList.toggle('is-active', isSelected);
                brandButton.setAttribute('aria-pressed', String(isSelected));
            });

            updateProducts();
        });
    });

    sortControl?.addEventListener('change', updateProducts);

    filterForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        updateProducts();
        window.bootstrap?.Offcanvas.getInstance(document.querySelector('#storeFilters'))?.hide();
    });

    filterForm?.querySelectorAll('[name="brands[]"], [name="colors[]"], [name="min_price"], [name="max_price"]')
        .forEach((input) => input.addEventListener('change', updateProducts));

    filterForm?.addEventListener('reset', () => {
        window.requestAnimationFrame(() => {
            activeBrand = 'all';
            brandButtons.forEach((button) => {
                const isActive = button.dataset.storeBrand === 'all';
                button.classList.toggle('is-active', isActive);
                button.setAttribute('aria-pressed', String(isActive));
            });
            filterForm.querySelectorAll('.store-filter-brand-option').forEach((option) => {
                option.hidden = false;
            });
            updateProducts();
        });
    });

    const brandSearch = filterForm?.querySelector('.store-filter-brand-search');
    brandSearch?.addEventListener('input', () => {
        const searchTerm = brandSearch.value.trim().toLowerCase();

        filterForm.querySelectorAll('.store-filter-brand-option').forEach((option) => {
            option.hidden = !option.textContent.toLowerCase().includes(searchTerm);
        });
    });

    const maximumPrice = filterForm?.querySelector('[name="max_price"]');
    const maximumPriceRange = filterForm?.querySelector('.store-filter-price-range');

    maximumPriceRange?.addEventListener('input', () => {
        if (maximumPrice) {
            maximumPrice.value = maximumPriceRange.value;
            updateProducts();
        }
    });

    maximumPrice?.addEventListener('input', () => {
        if (maximumPriceRange) {
            maximumPriceRange.value = maximumPrice.value;
        }
        updateProducts();
    });

    products.forEach((card) => {
        const favoriteButton = card.querySelector('[data-store-favorite]');
        const addButton = card.querySelector('[data-store-add]');

        favoriteButton?.addEventListener('click', () => {
            const product = getProductFromCard(card);
            const isFavorite = favoriteItems.some((item) => item.id === product.id);
            favoriteItems = isFavorite
                ? favoriteItems.filter((item) => item.id !== product.id)
                : [...favoriteItems, product];

            if (saveShoppingItems('buc-phone-favorites', favoriteItems)) {
                renderShoppingDrawer();
            }
        });

        addButton?.addEventListener('click', () => {
            const product = getProductFromCard(card);
            const existingItem = cartItems.find((item) => item.id === product.id);

            cartItems = existingItem
                ? cartItems.map((item) => item.id === product.id ? { ...item, quantity: item.quantity + 1 } : item)
                : [...cartItems, { ...product, quantity: 1 }];

            if (saveShoppingItems('buc-phone-cart', cartItems)) {
                renderShoppingDrawer();
                showShoppingNotice(`${product.name} added to your bag.`);
            }
        });
    });

    updateProducts();
}

shoppingDrawer?.querySelectorAll('[data-store-tab]').forEach((button) => {
    button.addEventListener('click', () => selectShoppingTab(button.dataset.storeTab));
});

document.querySelectorAll('[data-store-drawer-tab]').forEach((button) => {
    button.addEventListener('click', () => selectShoppingTab(button.dataset.storeDrawerTab));
});

shoppingDrawer?.addEventListener('click', (event) => {
    const actionButton = event.target instanceof Element
        ? event.target.closest('[data-store-action]')
        : null;

    if (actionButton) {
        const productId = actionButton.dataset.productId;
        const action = actionButton.dataset.storeAction;

        if (action === 'increase' || action === 'decrease') {
            cartItems = cartItems.map((item) => item.id === productId
                ? { ...item, quantity: action === 'increase' ? item.quantity + 1 : item.quantity - 1 }
                : item).filter((item) => item.quantity > 0);
            saveShoppingItems('buc-phone-cart', cartItems);
        } else if (action === 'remove-cart') {
            cartItems = cartItems.filter((item) => item.id !== productId);
            saveShoppingItems('buc-phone-cart', cartItems);
        } else if (action === 'remove-favorite') {
            favoriteItems = favoriteItems.filter((item) => item.id !== productId);
            saveShoppingItems('buc-phone-favorites', favoriteItems);
        } else if (action === 'add-favorite-to-cart') {
            const favorite = favoriteItems.find((item) => item.id === productId);

            if (favorite) {
                const existingItem = cartItems.find((item) => item.id === productId);
                cartItems = existingItem
                    ? cartItems.map((item) => item.id === productId ? { ...item, quantity: item.quantity + 1 } : item)
                    : [...cartItems, { ...favorite, quantity: 1 }];
                saveShoppingItems('buc-phone-cart', cartItems);
            }
        }

        renderShoppingDrawer();
        return;
    }

    if (event.target instanceof Element && event.target.closest('[data-store-checkout]')) {
        showShoppingNotice('Online checkout is not set up yet. Your bag is saved on this device.');
    }
});

window.addEventListener('storage', (event) => {
    if (event.key === null || event.key === 'buc-phone-cart' || event.key === 'buc-phone-favorites') {
        cartItems = readShoppingItems('buc-phone-cart');
        favoriteItems = readShoppingItems('buc-phone-favorites');
        renderShoppingDrawer();
    }
});

renderShoppingDrawer();

// ========================================
// 5. CUSTOM CSS SCRIPT
// ========================================

import '../css/style.css';