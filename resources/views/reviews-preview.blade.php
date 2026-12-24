<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f4ef">
    <meta name="description" content="A preview of the BUC Phones customer reviews page.">
    <title>Customer stories | BUC Phones</title>
    <link rel="icon" href="{{ asset('assets/images/buc-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div class="buc-reviews-page">
        <header class="buc-reviews-header">
            <a class="buc-reviews-brand" href="{{ route('home.page') }}" aria-label="BUC Phones home">
                <img src="{{ asset('assets/images/buc-logo.jpg') }}" alt="" width="42" height="42">
                <span>BUC<span class="buc-reviews-brand-accent">.</span></span>
            </a>
            <a class="buc-reviews-home-link" href="{{ route('home.page') }}">
                <span>Back to BUC Phones</span>
                <span aria-hidden="true">↗</span>
            </a>
        </header>

        <main>
            <section class="buc-reviews-hero" aria-labelledby="buc-reviews-title">
                <div class="buc-reviews-hero-copy">
                    <span class="buc-reviews-eyebrow"><span aria-hidden="true"></span> The BUC community</span>
                    <h1 id="buc-reviews-title">Good tech.<br><span>Good stories.</span></h1>
                    <p>See what people value when they find their next favourite device with BUC.</p>
                    <a class="buc-reviews-hero-link" href="#customer-stories">
                        Get to know the stories <span aria-hidden="true">↓</span>
                    </a>
                </div>

                <div class="buc-reviews-summary" aria-label="Sample review rating summary">
                    <span class="buc-reviews-summary-label">A little love from our customers</span>
                    <div class="buc-reviews-rating">
                        <strong>4.9</strong>
                        <span class="buc-reviews-rating-out-of">/ 5</span>
                    </div>
                    <div class="buc-reviews-stars" aria-label="Five out of five sample stars">★★★★★</div>
                    <p>Sample rating — replace with your verified customer score.</p>
                    <div class="buc-reviews-summary-decoration" aria-hidden="true">“</div>
                </div>
            </section>

            <section class="buc-reviews-content" id="customer-stories" aria-labelledby="buc-reviews-stories-title">
                <div class="buc-reviews-section-heading">
                    <div>
                        <span class="buc-reviews-eyebrow">Notes from the community</span>
                        <h2 id="buc-reviews-stories-title">Real moments.<br><span>Sample stories.</span></h2>
                    </div>
                    <p>These sample reviews show the layout. Swap them for genuine, permissioned customer feedback before publishing.</p>
                </div>

                <div class="buc-reviews-grid">
                    <article class="buc-review-card buc-review-card-featured">
                        <div class="buc-review-card-top">
                            <span class="buc-review-sample-label">Sample review</span>
                            <span class="buc-review-stars" aria-label="Five out of five sample stars">★★★★★</span>
                        </div>
                        <blockquote>“The whole process felt easy. My new phone arrived looking great and was ready to use straight away.”</blockquote>
                        <div class="buc-review-product">
                            <img src="{{ asset('assets/images/andriod.webp') }}" alt="" loading="lazy">
                            <span><strong>Phone upgrade</strong><small>Product shown for layout preview</small></span>
                        </div>
                        <footer class="buc-review-author">
                            <span class="buc-review-avatar">B</span>
                            <span><strong>BUC customer</strong><small>Sample attribution</small></span>
                            <span class="buc-review-verified">Example</span>
                        </footer>
                    </article>

                    <article class="buc-review-card">
                        <div class="buc-review-card-top">
                            <span class="buc-review-sample-label">Sample review</span>
                            <span class="buc-review-stars" aria-label="Five out of five sample stars">★★★★★</span>
                        </div>
                        <blockquote>“A lovely tablet for everyday use. I found what I needed without making the decision complicated.”</blockquote>
                        <div class="buc-review-product">
                            <img src="{{ asset('assets/images/ipad.webp') }}" alt="" loading="lazy">
                            <span><strong>Tablet purchase</strong><small>Product shown for layout preview</small></span>
                        </div>
                        <footer class="buc-review-author">
                            <span class="buc-review-avatar buc-review-avatar-lilac">B</span>
                            <span><strong>BUC customer</strong><small>Sample attribution</small></span>
                            <span class="buc-review-verified">Example</span>
                        </footer>
                    </article>

                    <article class="buc-review-card">
                        <div class="buc-review-card-top">
                            <span class="buc-review-sample-label">Sample review</span>
                            <span class="buc-review-stars" aria-label="Five out of five sample stars">★★★★★</span>
                        </div>
                        <blockquote>“The headphones are just what I wanted for my commute. Helpful service made choosing easy.”</blockquote>
                        <div class="buc-review-product">
                            <img src="{{ asset('assets/images/airpod.webp') }}" alt="" loading="lazy">
                            <span><strong>Audio essentials</strong><small>Product shown for layout preview</small></span>
                        </div>
                        <footer class="buc-review-author">
                            <span class="buc-review-avatar buc-review-avatar-peach">B</span>
                            <span><strong>BUC customer</strong><small>Sample attribution</small></span>
                            <span class="buc-review-verified">Example</span>
                        </footer>
                    </article>

                    <article class="buc-review-card buc-review-card-wide">
                        <div class="buc-review-card-top">
                            <span class="buc-review-sample-label">Sample review</span>
                            <span class="buc-review-stars" aria-label="Five out of five sample stars">★★★★★</span>
                        </div>
                        <blockquote>“I picked up a smartwatch as a gift. It looks even better in person, and the whole experience was refreshingly straightforward.”</blockquote>
                        <div class="buc-review-product">
                            <img src="{{ asset('assets/images/watch.webp') }}" alt="" loading="lazy">
                            <span><strong>Wearable pick</strong><small>Product shown for layout preview</small></span>
                        </div>
                        <footer class="buc-review-author">
                            <span class="buc-review-avatar buc-review-avatar-green">B</span>
                            <span><strong>BUC customer</strong><small>Sample attribution</small></span>
                            <span class="buc-review-verified">Example</span>
                        </footer>
                    </article>
                </div>
            </section>

            <section class="buc-reviews-bottom" aria-label="Customer review call to action">
                <span class="buc-reviews-bottom-spark" aria-hidden="true">✳</span>
                <div>
                    <span class="buc-reviews-eyebrow">Your story belongs here</span>
                    <h2>Found your favourite?</h2>
                    <p>Share your experience and help someone find the right everyday tech.</p>
                </div>
                <a href="{{ route('home.page') }}">Explore BUC Phones <span aria-hidden="true">↗</span></a>
            </section>
        </main>

        <footer class="buc-reviews-footer">
            <a class="buc-reviews-brand" href="{{ route('home.page') }}" aria-label="BUC Phones home">
                <img src="{{ asset('assets/images/buc-logo.jpg') }}" alt="" width="34" height="34">
                <span>BUC<span class="buc-reviews-brand-accent">.</span></span>
            </a>
            <p>Good tech. Good people. That's BUC.</p>
            <a href="#buc-reviews-title">Back to top ↑</a>
        </footer>
    </div>


    
</body>

</html>
