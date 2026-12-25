<div class="store-filter-column">
    <button class="store-filter-trigger" type="button" data-bs-toggle="offcanvas" data-bs-target="#storeFilters"
        aria-controls="storeFilters">
        <i class="fa-solid fa-sliders" aria-hidden="true"></i>
        <span>Filter products</span>
        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
    </button>

    <aside class="offcanvas-md offcanvas-start store-filter-panel" id="storeFilters" tabindex="-1"
        aria-labelledby="storeFiltersTitle">
        <div class="offcanvas-header store-filter-mobile-header">
            <h2 class="offcanvas-title">Filters</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close filters"></button>
        </div>

        <div class="offcanvas-body">
            <form class="store-filter-form" action="{{ route('store.page') }}" method="GET">
                <div class="store-filter-heading">
                    <div>
                        <span class="store-filter-eyebrow">Find your match</span>
                        <h2 id="storeFiltersTitle">Filters</h2>
                    </div>
                    <button class="store-filter-clear" type="reset">Clear all</button>
                </div>

                <fieldset class="store-filter-section">
                    <legend>Brand</legend>
                    <label class="store-filter-search">
                        <span class="visually-hidden">Search brands</span>
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input class="store-filter-brand-search" type="search" name="brand_search"
                            placeholder="Search brands" autocomplete="off">
                    </label>

                    <div class="store-filter-options">
                        <label class="store-filter-option store-filter-brand-option">
                            <input type="checkbox" name="brands[]" value="apple">
                            <span>Apple</span>
                            <span class="store-filter-count">(24)</span>
                        </label>
                        <label class="store-filter-option store-filter-brand-option">
                            <input type="checkbox" name="brands[]" value="samsung">
                            <span>Samsung</span>
                            <span class="store-filter-count">(32)</span>
                        </label>
                        <label class="store-filter-option store-filter-brand-option">
                            <input type="checkbox" name="brands[]" value="google">
                            <span>Google</span>
                            <span class="store-filter-count">(12)</span>
                        </label>
                        <label class="store-filter-option store-filter-brand-option">
                            <input type="checkbox" name="brands[]" value="oppo">
                            <span>Oppo</span>
                            <span class="store-filter-count">(18)</span>
                        </label>
                        <label class="store-filter-option store-filter-brand-option">
                            <input type="checkbox" name="brands[]" value="xiaomi">
                            <span>Xiaomi</span>
                            <span class="store-filter-count">(16)</span>
                        </label>
                    </div>
                </fieldset>

                <fieldset class="store-filter-section">
                    <legend>Color</legend>
                    <div class="store-filter-options">
                        <label class="store-filter-option">
                            <input type="checkbox" name="colors[]" value="black">
                            <span class="store-filter-color-swatch store-filter-color-black" aria-hidden="true"></span>
                            <span>Black</span>
                            <span class="store-filter-count">(28)</span>
                        </label>
                        <label class="store-filter-option">
                            <input type="checkbox" name="colors[]" value="white">
                            <span class="store-filter-color-swatch store-filter-color-white" aria-hidden="true"></span>
                            <span>White</span>
                            <span class="store-filter-count">(19)</span>
                        </label>
                        <label class="store-filter-option">
                            <input type="checkbox" name="colors[]" value="gray">
                            <span class="store-filter-color-swatch store-filter-color-gray" aria-hidden="true"></span>
                            <span>Gray</span>
                            <span class="store-filter-count">(14)</span>
                        </label>
                        <label class="store-filter-option">
                            <input type="checkbox" name="colors[]" value="gold">
                            <span class="store-filter-color-swatch store-filter-color-gold" aria-hidden="true"></span>
                            <span>Gold</span>
                            <span class="store-filter-count">(9)</span>
                        </label>
                        <label class="store-filter-option">
                            <input type="checkbox" name="colors[]" value="pink">
                            <span class="store-filter-color-swatch store-filter-color-pink" aria-hidden="true"></span>
                            <span>Pink</span>
                            <span class="store-filter-count">(7)</span>
                        </label>
                    </div>
                </fieldset>

                <fieldset class="store-filter-section store-filter-price">
                    <legend>Price</legend>
                    <div class="store-filter-price-values">
                        <label>
                            <span>Minimum</span>
                            <span class="store-filter-price-input">
                                <span aria-hidden="true">€</span>
                                <input type="number" name="min_price" min="0" max="1400" value="0"
                                    aria-label="Minimum price">
                            </span>
                        </label>
                        <span class="store-filter-price-separator" aria-hidden="true">–</span>
                        <label>
                            <span>Maximum</span>
                            <span class="store-filter-price-input">
                                <span aria-hidden="true">€</span>
                                <input type="number" name="max_price" min="0" max="1400" value="1400"
                                    aria-label="Maximum price">
                            </span>
                        </label>
                    </div>
                    <input class="store-filter-price-range" type="range" min="0" max="1400" value="1400"
                        aria-label="Maximum price range">
                    <div class="store-filter-price-range-labels">
                        <span>€0</span>
                        <span>€1,400+</span>
                    </div>
                </fieldset>

                <button class="store-filter-apply" type="submit">Apply filters</button>
            </form>
        </div>
    </aside>
</div>
