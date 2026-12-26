<aside class="offcanvas offcanvas-end buc-shopping-drawer" tabindex="-1" id="bucShoppingDrawer"
    aria-labelledby="bucShoppingDrawerTitle">
    <div class="offcanvas-header buc-shopping-drawer__header">
        <div>
            <span class="buc-shopping-drawer__eyebrow">Your BUC bag</span>
            <h2 class="offcanvas-title" id="bucShoppingDrawerTitle">Your picks</h2>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close your bag"></button>
    </div>

    <div class="buc-shopping-drawer__tabs" role="tablist" aria-label="Your saved items">
        <button class="buc-shopping-drawer__tab is-active" id="bucCartTab" type="button" role="tab"
            aria-selected="true" aria-controls="bucCartPanel" data-store-tab="cart">
            Cart <span data-store-cart-count>0</span>
        </button>
        <button class="buc-shopping-drawer__tab" id="bucWishlistTab" type="button" role="tab"
            aria-selected="false" aria-controls="bucWishlistPanel" data-store-tab="wishlist">
            Favourites <span data-store-wishlist-count>0</span>
        </button>
    </div>

    <div class="offcanvas-body buc-shopping-drawer__body">
        <section id="bucCartPanel" role="tabpanel" aria-labelledby="bucCartTab" data-store-panel="cart">
            <div class="buc-shopping-drawer__items" data-store-cart-items></div>
            <p class="buc-shopping-drawer__empty" data-store-cart-empty>Your bag is waiting for something lovely.</p>
            <div class="buc-shopping-drawer__summary" data-store-cart-summary hidden>
                <div><span>Subtotal</span><strong data-store-cart-total>€0.00</strong></div>
                <p>Delivery and any applicable discounts are calculated at checkout.</p>
                <button type="button" class="buc-shopping-drawer__checkout" data-store-checkout>
                    Continue to checkout <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </section>

        <section id="bucWishlistPanel" role="tabpanel" aria-labelledby="bucWishlistTab"
            data-store-panel="wishlist" hidden>
            <div class="buc-shopping-drawer__items" data-store-wishlist-items></div>
            <p class="buc-shopping-drawer__empty" data-store-wishlist-empty>Save your favourite finds here.</p>
        </section>
    </div>

    <div class="buc-shopping-drawer__notice" data-store-notice role="status" aria-live="polite" hidden></div>
</aside>
