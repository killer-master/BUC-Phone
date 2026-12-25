<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f8f4">
    <title>BUC — Good tech, better value</title>
    <link rel="icon" href="{{ asset('assets/images/buc-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div class="storefront-page" id="top">
        <div class="storefront-announcement">
            <p>Great tech. A little less spendy. <a href="#devices">Find your next favourite <span aria-hidden="true">→</span></a></p>
        </div>

        <header class="storefront-tech-nav">
            <div class="storefront-tech-nav__inner">
                <a class="storefront-tech-nav__brand" href="#top" aria-label="BUC home">
                    <img src="{{ asset('assets/images/buc-logo.jpg') }}" alt="" width="42" height="42">
                    <span>BUC<span>.</span></span>
                </a>

                <nav class="storefront-tech-nav__desktop" aria-label="Main navigation">
                    <a href="#top" aria-current="page">Home</a>
                    <a href="#phones">Phones</a>
                    <a href="#computers">Computers</a>
                    <a href="#accessories">Accessories</a>
                    <a href="#why-buc">Why BUC?</a>
                </nav>

                <a class="storefront-tech-nav__action" href="#devices">
                    <span>Explore tech</span>
                    <span aria-hidden="true">↗</span>
                </a>

                <details class="storefront-tech-nav__mobile">
                    <summary aria-label="Toggle navigation menu">
                        <span></span>
                        <span></span>
                    </summary>
                    <nav aria-label="Mobile navigation">
                        <a href="#top">Home</a>
                        <a href="#phones">Phones</a>
                        <a href="#computers">Computers</a>
                        <a href="#accessories">Accessories</a>
                        <a href="#why-buc">Why BUC?</a>
                        <a href="#devices">Explore tech <span aria-hidden="true">↗</span></a>
                    </nav>
                </details>
            </div>
        </header>

        <main>
            <section class="storefront-hero" aria-labelledby="storefront-hero-title">
                <div class="storefront-hero-copy">
                    <span class="storefront-eyebrow"><span></span> Your next favourite starts here</span>
                    <h1 id="storefront-hero-title">A better kind of <span>upgrade.</span></h1>
                    <p>Find the tech you love, with thoughtful picks for your everyday life. New favourite? We thought so.</p>
                    <div class="storefront-hero-actions">
                        <a class="storefront-button storefront-button-dark" href="#devices">
                            Find your device <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a class="storefront-text-link" href="#why-buc">The BUC difference <span aria-hidden="true">↗</span></a>
                    </div>
                    <div class="storefront-hero-note">
                        <span class="storefront-avatar-stack" aria-hidden="true">
                            <span>B</span><span>U</span><span>C</span>
                        </span>
                        <span>Good tech. Good people. <strong>That's BUC.</strong></span>
                    </div>
                </div>

                <div class="storefront-hero-art" aria-label="A collection of phones, headphones and smart devices">
                    <div class="storefront-art-orbit storefront-art-orbit-one"></div>
                    <div class="storefront-art-orbit storefront-art-orbit-two"></div>
                    <div class="storefront-art-sticker">
                        <i class="fa-solid fa-sparkles" aria-hidden="true"></i>
                        Good finds,<br>great vibes
                    </div>
                    <img class="storefront-hero-devices" src="{{ asset('assets/images/andriod.webp') }}" alt="Pair of mint green smartphones">
                    <div class="storefront-art-caption">
                        <span>Little things, big upgrade</span>
                        <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                    </div>
                </div>

                <a class="storefront-scroll-note" href="#collections">
                    <span>Scroll to find your thing</span>
                    <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                </a>
            </section>

            <section class="storefront-categories" id="collections" aria-labelledby="storefront-categories-title">
                <div class="storefront-section-heading">
                    <div>
                        <span class="storefront-eyebrow">Good stuff, right this way</span>
                        <h2 id="storefront-categories-title">What are you <span>in the market for?</span></h2>
                    </div>
                    <a class="storefront-text-link" href="#devices">Browse all devices <span aria-hidden="true">→</span></a>
                </div>

                <div class="storefront-category-grid">
                    <a class="storefront-category-card storefront-category-phone" href="#phones">
                        <span class="storefront-category-label">Pocket-sized magic</span>
                        <img src="{{ asset('assets/images/ipone.webp') }}" alt="" loading="lazy">
                        <span class="storefront-category-bottom"><strong>Phones</strong><span aria-hidden="true">↗</span></span>
                    </a>
                    <a class="storefront-category-card storefront-category-computer" href="#computers">
                        <span class="storefront-category-label">Big ideas, meet big screen</span>
                        <img src="{{ asset('assets/images/macbook.webp') }}" alt="" loading="lazy">
                        <span class="storefront-category-bottom"><strong>Computers</strong><span aria-hidden="true">↗</span></span>
                    </a>
                    <a class="storefront-category-card storefront-category-audio" href="#accessories">
                        <span class="storefront-category-label">A little more in tune</span>
                        <img src="{{ asset('assets/images/airpod.webp') }}" alt="" loading="lazy">
                        <span class="storefront-category-bottom"><strong>Audio</strong><span aria-hidden="true">↗</span></span>
                    </a>
                    <a class="storefront-category-card storefront-category-extras" href="#accessories">
                        <span class="storefront-category-label">The finishing touches</span>
                        <img src="{{ asset('assets/images/watch.webp') }}" alt="" loading="lazy">
                        <span class="storefront-category-bottom"><strong>Accessories</strong><span aria-hidden="true">↗</span></span>
                    </a>
                </div>
            </section>

            <section class="storefront-products" id="devices" aria-labelledby="storefront-products-title">
                <div class="storefront-section-heading">
                    <div>
                        <span class="storefront-eyebrow">A few of our favourites</span>
                        <h2 id="storefront-products-title">Good picks. <span>Great possibilities.</span></h2>
                    </div>
                    <p class="storefront-section-description">A peek at the tech we think you'll love. Pop in or get in touch for what's in stock.</p>
                </div>

                <div class="storefront-product-grid">
                    <article class="storefront-product-card" id="phones">
                        <a class="storefront-product-image storefront-product-blue" href="#contact" aria-label="Ask about smartphones">
                            <span class="storefront-product-tag">Everyday favourite</span>
                            <img src="{{ asset('assets/images/ipone.webp') }}" alt="Blue smartphone" loading="lazy">
                            <span class="storefront-product-arrow" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                        </a>
                        <div class="storefront-product-info"><div><h3>Smartphones</h3><p>Your next daily sidekick.</p></div><a href="#contact" aria-label="Ask us about smartphones">Explore <span aria-hidden="true">→</span></a></div>
                    </article>
                    <article class="storefront-product-card" id="computers">
                        <a class="storefront-product-image storefront-product-cream" href="#contact" aria-label="Ask about laptops">
                            <span class="storefront-product-tag">Made for big ideas</span>
                            <img src="{{ asset('assets/images/macbook.webp') }}" alt="Laptop computer" loading="lazy">
                            <span class="storefront-product-arrow" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                        </a>
                        <div class="storefront-product-info"><div><h3>Laptops</h3><p>Room for your next big thing.</p></div><a href="#contact" aria-label="Ask us about laptops">Explore <span aria-hidden="true">→</span></a></div>
                    </article>
                    <article class="storefront-product-card" id="accessories">
                        <a class="storefront-product-image storefront-product-lilac" href="#contact" aria-label="Ask about headphones and accessories">
                            <span class="storefront-product-tag">Your new playlist awaits</span>
                            <img src="{{ asset('assets/images/airpod.webp') }}" alt="Wireless earbuds with charging case" loading="lazy">
                            <span class="storefront-product-arrow" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                        </a>
                        <div class="storefront-product-info"><div><h3>Headphones</h3><p>Find your new favourite sound.</p></div><a href="#contact" aria-label="Ask us about headphones">Explore <span aria-hidden="true">→</span></a></div>
                    </article>
                </div>
            </section>

            <section class="storefront-reasons" id="why-buc" aria-labelledby="storefront-reasons-title">
                <div class="storefront-reasons-heading">
                    <span class="storefront-eyebrow">More than just a good find</span>
                    <h2 id="storefront-reasons-title">Tech shopping should feel <span>this good.</span></h2>
                    <p>Finding the right device shouldn't feel complicated. We're here to make the good stuff easier.</p>
                </div>
                <div class="storefront-reason-list">
                    <article class="storefront-reason">
                        <span class="storefront-reason-icon"><i class="fa-regular fa-heart" aria-hidden="true"></i></span>
                        <div><h3>Picked with care</h3><p>Useful tech, thoughtfully selected for real life.</p></div>
                        <span class="storefront-reason-number">01</span>
                    </article>
                    <article class="storefront-reason">
                        <span class="storefront-reason-icon"><i class="fa-solid fa-comments" aria-hidden="true"></i></span>
                        <div><h3>People, not pressure</h3><p>Friendly help when you need it. No hard sell.</p></div>
                        <span class="storefront-reason-number">02</span>
                    </article>
                    <article class="storefront-reason">
                        <span class="storefront-reason-icon"><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i></span>
                        <div><h3>Find your kind of upgrade</h3><p>Plenty of options to match your needs and style.</p></div>
                        <span class="storefront-reason-number">03</span>
                    </article>
                </div>
            </section>

            <section class="storefront-contact" id="contact" aria-labelledby="storefront-contact-title">
                <div>
                    <span class="storefront-eyebrow">Your next device is out there</span>
                    <h2 id="storefront-contact-title">Let's find your <span>kind of tech.</span></h2>
                    <p>Have a question about a device? Our team would love to help you find the right fit.</p>
                </div>
                <a class="storefront-button storefront-button-light" href="#devices">
                    Explore the collection <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </section>
        </main>

        <footer class="storefront-tech-footer">
            <div class="storefront-tech-footer__inner">
                <div class="storefront-tech-footer__main">
                    <div class="storefront-tech-footer__brand-block">
                        <a class="storefront-tech-footer__brand" href="#top" aria-label="BUC home">
                            <img src="{{ asset('assets/images/buc-logo.jpg') }}" alt="" width="42" height="42">
                            <span>BUC<span>.</span></span>
                        </a>
                        <p>Good tech for the things you do every day.</p>
                        <a class="storefront-tech-footer__contact" href="#contact">
                            Need a hand choosing? <span>Talk to us <span aria-hidden="true">↗</span></span>
                        </a>
                    </div>

                    <nav class="storefront-tech-footer__links" aria-label="Explore">
                        <h2>Explore</h2>
                        <a href="#phones">Phones</a>
                        <a href="#computers">Computers</a>
                        <a href="#accessories">Accessories</a>
                        <a href="#why-buc">Why BUC?</a>
                    </nav>

                    <nav class="storefront-tech-footer__links" aria-label="Help and information">
                        <h2>Help</h2>
                        <a href="#contact">Contact us</a>
                        <a href="{{ route('faq.preview') }}">Frequently asked questions</a>
                        <a href="#devices">Browse devices</a>
                    </nav>
                </div>

                <div class="storefront-tech-footer__bottom">
                    <p>&copy; {{ date('Y') }} BUC Phones. All rights reserved.</p>
                    <a href="#top">Back to top <span aria-hidden="true">↑</span></a>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>
