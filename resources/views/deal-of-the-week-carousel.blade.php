<section class="buc-dotw-carousel" data-dotw-section aria-labelledby="buc-dotw-heading">
    <div class="buc-dotw-shell">
        <div class="buc-dotw-heading">
            <div>
                <span class="buc-dotw-eyebrow">Good finds, once a week</span>
                <h2 id="buc-dotw-heading">Deal of the <span>Week</span></h2>
                <p class="buc-dotw-intro">Extra ₦10 to ₦15 off, taken off in cart</p>
                <p class="buc-dotw-subtitle">No promo code needed. Every device has the 12‑Month Plug Warranty.</p>
            </div>

            <div class="buc-dotw-controls" aria-label="Deal carousel controls">
                <a class="buc-dotw-shop-all" href="#devices">Shop all deals <span aria-hidden="true">↗</span></a>
                <span class="buc-dotw-count" aria-live="polite">
                    <span data-dotw-current>1</span> / <span data-dotw-total>1</span>
                </span>
                <button class="buc-dotw-arrow" type="button" data-dotw-prev aria-label="Show previous deals" disabled>
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                </button>
                <button class="buc-dotw-arrow" type="button" data-dotw-next aria-label="Show more deals">
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <div class="buc-dotw-track" data-dotw-track tabindex="0" aria-label="Weekly device deals">
            <article class="buc-dotw-card">
                <a class="buc-dotw-image buc-dotw-image-phone" href="#devices" aria-label="Explore Android smartphones">
                    <span class="buc-dotw-offer">Extra ₦15 off</span>
                    <img src="{{ asset('assets/images/andriod.webp') }}" alt="Pair of mint green smartphones" loading="lazy">
                    <span class="buc-dotw-image-arrow" aria-hidden="true">↗</span>
                </a>
                <div class="buc-dotw-card-details">
                    <span class="buc-dotw-category">Samsung</span>
                    <h3>Android smartphone</h3>
                    <p>Everyday performance, ready for an upgrade.</p>
                    <span class="buc-dotw-cart-note">Extra savings appear in your cart</span>
                </div>
            </article>

            <article class="buc-dotw-card">
                <a class="buc-dotw-image buc-dotw-image-tablet" href="#devices" aria-label="Explore tablets">
                    <span class="buc-dotw-offer">Extra ₦15 off</span>
                    <img src="{{ asset('assets/images/ipad.webp') }}" alt="Tablet" loading="lazy">
                    <span class="buc-dotw-image-arrow" aria-hidden="true">↗</span>
                </a>
                <div class="buc-dotw-card-details">
                    <span class="buc-dotw-category">Apple</span>
                    <h3>iPad</h3>
                    <p>A versatile tablet for work, play and everything between.</p>
                    <span class="buc-dotw-cart-note">Extra savings appear in your cart</span>
                </div>
            </article>

            <article class="buc-dotw-card">
                <a class="buc-dotw-image buc-dotw-image-watch" href="#devices" aria-label="Explore smartwatches">
                    <span class="buc-dotw-offer">Extra ₦15 off</span>
                    <img src="{{ asset('assets/images/watch.webp') }}" alt="Smartwatch" loading="lazy">
                    <span class="buc-dotw-image-arrow" aria-hidden="true">↗</span>
                </a>
                <div class="buc-dotw-card-details">
                    <span class="buc-dotw-category">Apple Watch</span>
                    <h3>Smartwatch</h3>
                    <p>Smart features and everyday fitness tracking.</p>
                    <span class="buc-dotw-cart-note">Extra savings appear in your cart</span>
                </div>
            </article>
            <article class="buc-dotw-card">
                <a class="buc-dotw-image buc-dotw-image-watch" href="#devices" aria-label="Explore smartwatches">
                    <span class="buc-dotw-offer">Extra ₦15 off</span>
                    <img src="{{ asset('assets/images/watch.webp') }}" alt="Smartwatch" loading="lazy">
                    <span class="buc-dotw-image-arrow" aria-hidden="true">↗</span>
                </a>
                <div class="buc-dotw-card-details">
                    <span class="buc-dotw-category">Apple Watch</span>
                    <h3>Smartwatch</h3>
                    <p>Smart features and everyday fitness tracking.</p>
                    <span class="buc-dotw-cart-note">Extra savings appear in your cart</span>
                </div>
            </article>
            <article class="buc-dotw-card">
                <a class="buc-dotw-image buc-dotw-image-watch" href="#devices" aria-label="Explore smartwatches">
                    <span class="buc-dotw-offer">Extra ₦15 off</span>
                    <img src="{{ asset('assets/images/watch.webp') }}" alt="Smartwatch" loading="lazy">
                    <span class="buc-dotw-image-arrow" aria-hidden="true">↗</span>
                </a>
                <div class="buc-dotw-card-details">
                    <span class="buc-dotw-category">Apple Watch</span>
                    <h3>Smartwatch</h3>
                    <p>Smart features and everyday fitness tracking.</p>
                    <span class="buc-dotw-cart-note">Extra savings appear in your cart</span>
                </div>
            </article>
        </div>
        <div class="buc-dotw-progress" aria-hidden="true"><span data-dotw-progress></span></div>
    </div>
</section>

@once
    <script>
        document.querySelectorAll('[data-dotw-section]').forEach((section) => {
            if (section.dataset.dotwInitialized === 'true') {
                return;
            }

            section.dataset.dotwInitialized = 'true';

            const track = section.querySelector('[data-dotw-track]');
            const cards = [...track.querySelectorAll('.buc-dotw-card')];
            const previous = section.querySelector('[data-dotw-prev]');
            const next = section.querySelector('[data-dotw-next]');
            const current = section.querySelector('[data-dotw-current]');
            const total = section.querySelector('[data-dotw-total]');
            const progress = section.querySelector('[data-dotw-progress]');
            const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');

            const updateCarousel = () => {
                const maxScroll = track.scrollWidth - track.clientWidth;
                const step = cards[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).gap || 0);
                const pageCount = Math.ceil(maxScroll / step) + 1;
                const activePage = Math.min(pageCount, Math.floor((track.scrollLeft + step / 2) / step) + 1);
                const progressValue = maxScroll > 0 ? (track.scrollLeft / maxScroll) * 100 : 100;

                current.textContent = String(activePage);
                total.textContent = String(pageCount);
                previous.disabled = track.scrollLeft <= 1;
                next.disabled = track.scrollLeft >= maxScroll - 1;
                progress.style.width = `${progressValue}%`;
            };

            const moveCarousel = (direction) => {
                const step = cards[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).gap || 0);

                track.scrollBy({
                    left: step * direction,
                    behavior: motionPreference.matches ? 'auto' : 'smooth',
                });
            };

            previous.addEventListener('click', () => moveCarousel(-1));
            next.addEventListener('click', () => moveCarousel(1));
            track.addEventListener('scroll', updateCarousel, { passive: true });
            window.addEventListener('resize', updateCarousel);
            updateCarousel();
        });
    </script>
@endonce
