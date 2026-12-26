@extends('layouts.app')

@section('content')
    <section id="bucCarousel" class="carousel slide buc-carousel" data-bs-ride="carousel" data-bs-interval="8000">
        <div class="carousel-indicators buc-carousel-indicators">
            <button type="button" data-bs-target="#bucCarousel" data-bs-slide-to="0" class="active" aria-current="true"
                aria-label="Show slide 1"></button>
            <button type="button" data-bs-target="#bucCarousel" data-bs-slide-to="1" aria-label="Show slide 2"></button>
            <button type="button" data-bs-target="#bucCarousel" data-bs-slide-to="2" aria-label="Show slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="8000">
                <img src="{{ asset('assets/images/buc-footer.jpg') }}" class="d-block w-100 buc-carousel-image"
                    alt="BUC Phones collection">
                <div class="buc-carousel-shade"></div>
                <div class="buc-slide-content">
                    <div class="buc-slide-copy">
                        <span class="buc-carousel-eyebrow">BUC Phones</span>
                        <h1>Technology<br>for every moment.</h1>
                        <p>Discover devices that match the way you work, create and connect.</p>
                        <a href="{{ route('store.page') }}" class="buc-carousel-cta">Shop the collection <i class="fa-solid fa-arrow-right"
                                aria-hidden="true"></i></a>
                    </div>
                    <div class="buc-slide-visual">
                        <img src="{{ asset('assets/images/carousel1.webp') }}" alt="Featured BUC Phones device">
                    </div>
                </div>
            </div>

            <div class="carousel-item" data-bs-interval="8000">
                <img src="{{ asset('assets/images/photo_2026-11-16_10-32-05.jpg') }}"
                    class="d-block w-100 buc-carousel-image" alt="Latest BUC Phones devices">
                <div class="buc-carousel-shade"></div>
                <div class="buc-slide-content">
                    <div class="buc-slide-copy">
                        <span class="buc-carousel-eyebrow">Latest selection</span>
                        <h1>Find your<br>perfect device.</h1>
                        <p>Premium phones, reliable accessories and support you can count on.</p>
                        <a href="{{ route('store.page') }}" class="buc-carousel-cta">Explore devices <i class="fa-solid fa-arrow-right"
                                aria-hidden="true"></i></a>
                    </div>
                    <div class="buc-slide-visual">
                        <img src="{{ asset('assets/images/carousel2.webp') }}"
                            alt="Featured device from our latest selection">
                    </div>
                </div>
            </div>

            <div class="carousel-item" data-bs-interval="8000">
                <img src="{{ asset('assets/images/buc-logo.jpg') }}" class="d-block w-100 buc-carousel-image"
                    alt="BUC Phones brand">
                <div class="buc-carousel-shade"></div>
                <div class="buc-slide-content">
                    <div class="buc-slide-copy">
                        <span class="buc-carousel-eyebrow">Built to keep you connected</span>
                        <h1>More choice.<br>Better value.</h1>
                        <p>Smart phones and everyday essentials, all in one trusted place.</p>
                        <a href="{{ route('store.page') }}" class="buc-carousel-cta">View offers <i class="fa-solid fa-arrow-right"
                                aria-hidden="true"></i></a>
                    </div>
                    <div class="buc-slide-visual">
                        <img src="{{ asset('assets/images/carousel3.webp') }}" alt="Featured BUC Phones offer">
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev buc-carousel-control" type="button" data-bs-target="#bucCarousel"
            data-bs-slide="prev" aria-label="Previous slide">
            <span class="buc-carousel-control-icon" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
        </button>
        <button class="carousel-control-next buc-carousel-control" type="button" data-bs-target="#bucCarousel"
            data-bs-slide="next" aria-label="Next slide">
            <span class="buc-carousel-control-icon" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
        </button>

        <div class="buc-carousel-progress" aria-label="Time until next slide">
            <span id="bucCarouselProgress"></span>
        </div>
    </section>

    <div class="storefront-page" id="top">
        <section class="storefront-categories container-fluid" id="collections"
            aria-labelledby="storefront-categories-title">
            <div class="storefront-section-heading">
                <div>
                    <span class="storefront-eyebrow">Good stuff, right this way</span>
                    <h2 id="storefront-categories-title">What are you <span>in the market for?</span></h2>
                </div>
                <a class="storefront-text-link" href="{{ route('store.page') }}">Browse all devices <span aria-hidden="true">></span></a>
            </div>

            <div class="storefront-category-grid">
                <a class="storefront-category-card storefront-category-iphone" href="{{ route('store.page', ['brand' => 'apple']) }}#storeProducts">
                    <span class="storefront-category-label">Pocket-sized magic</span>
                    <img src="{{ asset('assets/images/ipone.webp') }}" alt="" loading="lazy">
                    <span class="storefront-category-bottom"><strong>iPhones</strong><span
                            aria-hidden="true">↗</span></span>
                </a>
                <a class="storefront-category-card storefront-category-andriod" href="{{ route('store.page', ['brand' => 'samsung']) }}#storeProducts">
                    <span class="storefront-category-label">Pocket-sized magic</span>
                    <img src="{{ asset('assets/images/andriod.webp') }}" alt="" loading="lazy">
                    <span class="storefront-category-bottom"><strong>Andriod</strong><span
                            aria-hidden="true">↗</span></span>
                </a>
                <a class="storefront-category-card storefront-category-ipad" href="{{ route('store.page') }}">
                    <span class="storefront-category-label">A little more in tune</span>
                    <img src="{{ asset('assets/images/ipad.webp') }}" alt="" loading="lazy">
                    <span class="storefront-category-bottom"><strong>iPad</strong><span aria-hidden="true">↗</span></span>
                </a>
                <a class="storefront-category-card storefront-category-computer" href="{{ route('store.page') }}">
                    <span class="storefront-category-label">Big ideas, meet big screen</span>
                    <img src="{{ asset('assets/images/macbook.webp') }}" alt="" loading="lazy">
                    <span class="storefront-category-bottom"><strong>Computers</strong><span
                            aria-hidden="true">↗</span></span>
                </a>
                <a class="storefront-category-card storefront-category-audio" href="{{ route('store.page') }}">
                    <span class="storefront-category-label">A little more in tune</span>
                    <img src="{{ asset('assets/images/airpod.webp') }}" alt="" loading="lazy">
                    <span class="storefront-category-bottom"><strong>Audio</strong><span
                            aria-hidden="true">↗</span></span>
                </a>
                <a class="storefront-category-card storefront-category-watch" href="{{ route('store.page') }}">
                    <span class="storefront-category-label">The finishing touches</span>
                    <img src="{{ asset('assets/images/watch.webp') }}" alt="" loading="lazy">
                    <span class="storefront-category-bottom"><strong>Watch</strong><span
                            aria-hidden="true">↗</span></span>
                </a>
                <a class="storefront-category-card storefront-category-ps5" href="{{ route('store.page') }}">
                    <span class="storefront-category-label">The finishing touches</span>
                    <img src="{{ asset('assets/images/ps5.jpg') }}" alt="" loading="lazy">
                    <span class="storefront-category-bottom"><strong>Play Station</strong><span
                            aria-hidden="true">↗</span></span>
                </a>
                <a class="storefront-category-card storefront-category-accessories" href="{{ route('store.page') }}">
                    <span class="storefront-category-label">The finishing touches</span>
                    <img src="{{ asset('assets/images/keyboard.jpg') }}" alt="" loading="lazy">
                    <span class="storefront-category-bottom"><strong>Accessories</strong><span
                            aria-hidden="true">↗</span></span>
                </a>
            </div>
        </section>
    </div>
    <section class="buc-weekly-deal" aria-labelledby="buc-weekly-deal-title">
        <div class="buc-weekly-deal-inner">
            <div class="buc-weekly-deal-copy">
                <span class="buc-weekly-deal-eyebrow">
                    <span class="buc-weekly-deal-eyebrow-dot" aria-hidden="true"></span>
                    This week's little extra
                </span>
                <h2 id="buc-weekly-deal-title">
                    Deal of<br>
                    the <span>Week.</span>
                </h2>
                <p class="buc-weekly-deal-offer">Extra <strong>₦10,000 to ₦45,000 off</strong>, taken off in cart</p>
                <p class="buc-weekly-deal-note">No promo code needed. Every device has the 12‑Month BUC Warranty.</p>
                <a class="buc-weekly-deal-link" href="{{ route('store.page') }}">
                    Find your next device
                    <span aria-hidden="true">↗</span>
                </a>
            </div>

            <div class="buc-weekly-deal-display" aria-label="Featured phones and audio devices">
                <div class="buc-weekly-deal-halo" aria-hidden="true"></div>
                <div class="buc-weekly-deal-orbit" aria-hidden="true"></div>

                <article class="buc-weekly-deal-product buc-weekly-deal-product-audio">
                    <span class="buc-weekly-deal-badge">Extra ₦10,000 off</span>
                    <img src="{{ asset('assets/images/airpod.webp') }}" alt="Wireless earbuds with charging case"
                        loading="lazy">
                    <span class="buc-weekly-deal-product-name">Everyday audio</span>
                </article>

                <article class="buc-weekly-deal-product buc-weekly-deal-product-phone">
                    <span class="buc-weekly-deal-badge">Extra ₦45,000 off</span>
                    <img src="{{ asset('assets/images/andriod.webp') }}" alt="Pair of mint green smartphones"
                        loading="lazy">
                    <span class="buc-weekly-deal-product-name">Your next phone</span>
                </article>

                <article class="buc-weekly-deal-product buc-weekly-deal-product-iphone">
                    <span class="buc-weekly-deal-badge">Extra ₦10,000 off</span>
                    <img src="{{ asset('assets/images/ipone.webp') }}" alt="Blue smartphone" loading="lazy">
                    <span class="buc-weekly-deal-product-name">A fresh upgrade</span>
                </article>

                <span class="buc-weekly-deal-sticker" aria-hidden="true">
                    <span>Nice find.</span>
                    <strong>Better<br>deal.</strong>
                </span>
            </div>

            <div class="buc-weekly-deal-footer">
                <span class="buc-weekly-deal-warranty">
                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                    12‑Month BUC Warranty on every device
                </span>
                <span class="buc-weekly-deal-cart-note">Savings applied automatically at checkout</span>
            </div>
        </div>
    </section>



    <section class="buc-dotw-carousel" data-dotw-section aria-labelledby="buc-dotw-heading">
        <div class="buc-dotw-shell ">
            <div class="buc-dotw-heading">
                <div>
                    <span class="buc-dotw-eyebrow">Good finds, everyday</span>
                    <h2 id="buc-dotw-heading">Deal of the <span>Week</span></h2>
                    <p class="buc-dotw-intro">Extra ₦10,000 to ₦45,000 off, taken off in cart</p>
                    <p class="buc-dotw-subtitle">No promo code needed. Every device has the 12‑Month BUC Warranty.</p>
                </div>

                <div class="buc-dotw-controls" aria-label="Deal carousel controls">
                    <a class="buc-dotw-shop-all" href="{{ route('store.page') }}">Shop all deals <span aria-hidden="true">↗</span></a>
                    <span class="buc-dotw-count" aria-live="polite">
                        <span data-dotw-current>1</span> / <span data-dotw-total>1</span>
                    </span>
                    <button class="buc-dotw-arrow" type="button" data-dotw-prev aria-label="Show previous deals"
                        disabled>
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    </button>
                    <button class="buc-dotw-arrow" type="button" data-dotw-next aria-label="Show more deals">
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="buc-dotw-track" data-dotw-track tabindex="0" aria-label="Weekly device deals">
                <article class="buc-dotw-card">
                    <a class="buc-dotw-image buc-dotw-image-phone" href="{{ route('store.page') }}"
                        aria-label="Explore Android smartphones">
                        <span class="buc-dotw-offer">Extra ₦45,000 off</span>
                        <img src="{{ asset('assets/images/andriod.webp') }}" alt="Pair of mint green smartphones"
                            loading="lazy">
                        <span class="buc-dotw-image-arrow" aria-hidden="true"><i class="fa-regular fa-heart"></i></span>
                    </a>
                    <div class="buc-dotw-card-details">
                        <span class="buc-dotw-category">Samsung</span>
                        <h3>Samsung Galaxy A35 5G 128GB - Awesome Navy (Unlocked)</h3>
                        <h4>From ₦250,700.00 NGN</h4>
                        <del class="buc-dotw-cart-note">₦250,700.00 NGN</del>
                        <h6> ₦250,700.00 NGN <span class="buc-dotw-category">with deal</span></h6>
                    </div>
                </article>

                <article class="buc-dotw-card">
                    <a class="buc-dotw-image buc-dotw-image-tablet" href="{{ route('store.page') }}" aria-label="Explore tablets">
                        <span class="buc-dotw-offer">Extra ₦45,000 off</span>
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
                    <a class="buc-dotw-image buc-dotw-image-tablet" href="{{ route('store.page') }}" aria-label="Explore tablets">
                        <span class="buc-dotw-offer">Extra ₦45,000 off</span>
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
                    <a class="buc-dotw-image buc-dotw-image-tablet" href="{{ route('store.page') }}" aria-label="Explore tablets">
                        <span class="buc-dotw-offer">Extra ₦45,000 off</span>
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
                    <a class="buc-dotw-image buc-dotw-image-watch" href="{{ route('store.page') }}" aria-label="Explore smartwatches">
                        <span class="buc-dotw-offer">Extra ₦45,000 off</span>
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
                    <a class="buc-dotw-image buc-dotw-image-watch" href="{{ route('store.page') }}" aria-label="Explore smartwatches">
                        <span class="buc-dotw-offer">Extra ₦45,000 off</span>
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
                    <a class="buc-dotw-image buc-dotw-image-watch" href="{{ route('store.page') }}" aria-label="Explore smartwatches">
                        <span class="buc-dotw-offer">Extra ₦45,000 off</span>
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

    <section class="storefront-reasons container-fluid" id="why-buc" aria-labelledby="storefront-reasons-title">
        <div class="storefront-reasons-heading">
            <span class="storefront-eyebrow">More than just a good find</span>
            <h2 id="storefront-reasons-title">Tech shopping should feel <span>this good.</span></h2>
            <p>Finding the right device shouldn't feel complicated. We're here to make the good stuff easier.</p>
        </div>
        <div class="storefront-reason-list">
            <article class="storefront-reason">
                <span class="storefront-reason-icon"><i class="fa-regular fa-heart" aria-hidden="true"></i></span>
                <div>
                    <h3>Picked with care</h3>
                    <p>Useful tech, thoughtfully selected for real life.</p>
                </div>
                <span class="storefront-reason-number">01</span>
            </article>
            <article class="storefront-reason">
                <span class="storefront-reason-icon"><i class="fa-solid fa-comments" aria-hidden="true"></i></span>
                <div>
                    <h3>People, not pressure</h3>
                    <p>Friendly help when you need it. No hard sell.</p>
                </div>
                <span class="storefront-reason-number">02</span>
            </article>
            <article class="storefront-reason">
                <span class="storefront-reason-icon"><i class="fa-solid fa-wand-magic-sparkles"
                        aria-hidden="true"></i></span>
                <div>
                    <h3>Find your kind of upgrade</h3>
                    <p>Plenty of options to match your needs and style.</p>
                </div>
                <span class="storefront-reason-number">03</span>
            </article>
        </div>
    </section>

    <section class="storefront-contact" id="contact" aria-labelledby="storefront-contact-title"
        style="background-color: var(--blue)">
        <div>
            <span class="storefront-eyebrow">Your next device is out there</span>
            <h2 id="storefront-contact-title">Let's find your <span>kind of tech.</span></h2>
            <p>Have a question about a device? Our team would love to help you find the right fit.</p>
        </div>
        <a class="storefront-button storefront-button-light" href="{{ route('store.page') }}">
            Explore the collection <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </section>


    <section class="buc-reviews-content container-fluid" id="customer-stories"
        aria-labelledby="buc-reviews-stories-title">
        <div class="buc-reviews-section-heading">
            <div>
                <span class="buc-reviews-eyebrow">Notes from the community</span>
                <h2 id="buc-reviews-stories-title">Customer reviews</h2>
            </div>
        </div>

        <div class="buc-reviews-grid">
            <article class="buc-review-card buc-review-card-featured">
                <div class="buc-review-card-top">
                    <div class="buc-review-author">
                        <span class="buc-review-avatar">B</span>
                        <span><strong>BUC customer</strong><small>Sample attribution</small></span>
                    </div>
                    <span class="buc-review-stars" aria-label="Five out of five sample stars">★★★★★</span>
                </div>
                <blockquote>“The whole process felt easy. My new phone arrived looking great and was ready to use straight
                    away.”</blockquote>
                <footer class="buc-review-product">
                    <img src="{{ asset('assets/images/andriod.webp') }}" alt="" loading="lazy">
                    <span><strong>Phone upgrade</strong><small>Product shown for layout preview</small></span>
                </footer>
            </article>
            <article class="buc-review-card buc-review-card-featured">
                <div class="buc-review-card-top">
                    <div class="buc-review-author">
                        <span class="buc-review-avatar buc-review-avatar-lilac">B</span>
                        <span><strong>BUC customer</strong><small>Sample attribution</small></span>
                    </div>
                    <span class="buc-review-stars" aria-label="Five out of five sample stars">★★★★★</span>
                </div>
                <blockquote>“A lovely tablet for everyday use. I found what I needed without making the decision
                    complicated.”</blockquote>
                <footer class="buc-review-product">
                    <img src="{{ asset('assets/images/ipad.webp') }}" alt="" loading="lazy">
                    <span><strong>Tablet purchase</strong><small>Product shown for layout preview</small></span>
                </footer>
            </article>
            <article class="buc-review-card buc-review-card-featured">
                <div class="buc-review-card-top">
                    <div class="buc-review-author">
                        <span class="buc-review-avatar buc-review-avatar-peach">B</span>
                        <span><strong>BUC customer</strong><small>Sample attribution</small></span>
                    </div>
                    <span class="buc-review-stars" aria-label="Five out of five sample stars">★★★★★</span>
                </div>
                <blockquote>“The headphones are just what I wanted for my commute. Helpful service made choosing easy.”
                </blockquote>
                <footer class="buc-review-product">
                    <img src="{{ asset('assets/images/airpod.webp') }}" alt="" loading="lazy">
                    <span><strong>Audio essentials</strong><small>Product shown for layout preview</small></span>
                </footer>
            </article>
        </div>
    </section>
    <section class="buc-faq-main container-fluid" id="faq-list" aria-labelledby="buc-faq-list-title">
        <div class="buc-faq-intro">
            <span class="buc-faq-eyebrow">The helpful bits</span>
            <h2 id="buc-faq-list-title">Frequently asked<br><span>questions.</span></h2>
            <p>Start here. If you still need help, our team is happy to point you in the right direction.</p>
            <div class="buc-faq-contact-card">
                <span class="buc-faq-contact-icon" aria-hidden="true">✳</span>
                <strong>Still wondering about something?</strong>
                <p>Reach out to our team and we’ll help you find an answer.</p>
                <a style="color: black;" href="{{ route('contact.page') }}">Get in touch <span aria-hidden="true">↗</span></a>
            </div>
        </div>

        <div class="buc-faq-groups">
            <section class="buc-faq-group" aria-labelledby="buc-faq-shopping">
                <h3 id="buc-faq-shopping"><span>01</span> Shopping with BUC</h3>
                <details class="buc-faq-item">
                    <summary>What kind of devices can I find at BUC?</summary>
                    <div class="buc-faq-answer">
                        <p>BUC offers phones and everyday technology. Check the current collection or contact us to ask
                            about a specific model.</p>
                    </div>
                </details>
                <details class="buc-faq-item">
                    <summary>How do I know which device is right for me?</summary>
                    <div class="buc-faq-answer">
                        <p>Think about how you’ll use it, which features matter most, and what fits your budget. If you’re
                            unsure, contact our team for help comparing your options.</p>
                    </div>
                </details>
                <details class="buc-faq-item">
                    <summary>Are the products shown on the site in stock?</summary>
                    <div class="buc-faq-answer">
                        <p>Availability can change. Please confirm current stock and product details with BUC before placing
                            an order.</p>
                    </div>
                </details>
            </section>

            <section class="buc-faq-group" aria-labelledby="buc-faq-orders">
                <h3 id="buc-faq-orders"><span>02</span> Orders &amp; delivery</h3>
                <details class="buc-faq-item">
                    <summary>How can I place an order?</summary>
                    <div class="buc-faq-answer">
                        <p>Browse the available devices and follow the ordering instructions provided by BUC. For help
                            completing an order, contact our team.</p>
                    </div>
                </details>
                <details class="buc-faq-item">
                    <summary>Where do you deliver, and how long does delivery take?</summary>
                    <div class="buc-faq-answer">
                        <p>Delivery locations, costs, and estimated times depend on your order and destination. Contact BUC
                            to confirm delivery options before ordering.</p>
                    </div>
                </details>
                <details class="buc-faq-item">
                    <summary>How can I check on my order?</summary>
                    <div class="buc-faq-answer">
                        <p>Contact BUC with your order details, and the team can help you check its status.</p>
                    </div>
                </details>
            </section>

            <section class="buc-faq-group" aria-labelledby="buc-faq-warranty">
                <h3 id="buc-faq-warranty"><span>03</span> Device care &amp; warranty</h3>
                <details class="buc-faq-item">
                    <summary>Do devices come with a warranty?</summary>
                    <div class="buc-faq-answer">
                        <p>Warranty coverage depends on the device and its listing. Check the product details or confirm the
                            applicable warranty with BUC before purchase.</p>
                    </div>
                </details>
                <details class="buc-faq-item">
                    <summary>What should I do if I need help with my device?</summary>
                    <div class="buc-faq-answer">
                        <p>Contact BUC with your order information and a description of the issue. The team can explain the
                            support options available for your device.</p>
                    </div>
                </details>
                <details class="buc-faq-item">
                    <summary>Can I return or exchange my purchase?</summary>
                    <div class="buc-faq-answer">
                        <p>Return and exchange eligibility depends on BUC’s current policy and the details of your order.
                            Please confirm the terms with BUC before purchasing.</p>
                    </div>
                </details>
            </section>
        </div>
    </section>

    <section class="buc-faq-bottom" aria-labelledby="buc-faq-bottom-title">
        <span class="buc-faq-bottom-spark" aria-hidden="true">✳</span>
        <div>
            <span class="buc-faq-eyebrow">No question is too small</span>
            <h2 id="buc-faq-bottom-title">We’re happy to help.</h2>
            <p>Talk to the BUC team if you need more information before choosing your next device.</p>
        </div>
        <a href="{{ route('home.page') }}">Contact BUC <span aria-hidden="true">↗</span></a>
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
                    const step = cards[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).gap ||
                        0);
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
                    const step = cards[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).gap ||
                        0);

                    track.scrollBy({
                        left: step * direction,
                        behavior: motionPreference.matches ? 'auto' : 'smooth',
                    });
                };

                previous.addEventListener('click', () => moveCarousel(-1));
                next.addEventListener('click', () => moveCarousel(1));
                track.addEventListener('scroll', updateCarousel, {
                    passive: true
                });
                window.addEventListener('resize', updateCarousel);
                updateCarousel();
            });
        </script>
    @endonce
@endsection
