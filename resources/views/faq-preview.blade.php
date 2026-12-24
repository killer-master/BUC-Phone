<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f4ef">
    <meta name="description" content="Answers to common questions about shopping with BUC Phones.">
    <title>Frequently asked questions | BUC Phones</title>
    <link rel="icon" href="{{ asset('assets/images/buc-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div class="buc-faq-page">
        <header class="buc-faq-header">
            <a class="buc-faq-brand" href="{{ route('home.page') }}" aria-label="BUC Phones home">
                <img src="{{ asset('assets/images/buc-logo.jpg') }}" alt="" width="42" height="42">
                <span>BUC<span class="buc-faq-brand-dot">.</span></span>
            </a>
            <a class="buc-faq-home-link" href="{{ route('home.page') }}">
                Back to BUC Phones <span aria-hidden="true">↗</span>
            </a>
        </header>

        <main>
            <section class="buc-faq-hero" aria-labelledby="buc-faq-title">
                <div class="buc-faq-hero-copy">
                    <span class="buc-faq-eyebrow"><span aria-hidden="true"></span> Here to make it easy</span>
                    <h1 id="buc-faq-title">Good questions.<br><span>Clear answers.</span></h1>
                    <p>Everything you need to know about finding and shopping for your next device with BUC.</p>
                    <a class="buc-faq-hero-link" href="#faq-list">Browse common questions <span aria-hidden="true">↓</span></a>
                </div>
                <div class="buc-faq-hero-art" aria-hidden="true">
                    <div class="buc-faq-hero-circle"></div>
                    <img src="{{ asset('assets/images/andriod.webp') }}" alt="">
                    <span class="buc-faq-hero-mark">?</span>
                    <span class="buc-faq-hero-caption">A little help<br>goes a long way</span>
                </div>
            </section>

            <section class="buc-faq-main" id="faq-list" aria-labelledby="buc-faq-list-title">
                <div class="buc-faq-intro">
                    <span class="buc-faq-eyebrow">The helpful bits</span>
                    <h2 id="buc-faq-list-title">Frequently asked<br><span>questions.</span></h2>
                    <p>Start here. If you still need help, our team is happy to point you in the right direction.</p>
                    <div class="buc-faq-contact-card">
                        <span class="buc-faq-contact-icon" aria-hidden="true">✳</span>
                        <strong>Still wondering about something?</strong>
                        <p>Reach out to our team and we’ll help you find an answer.</p>
                        <a href="{{ route('home.page') }}">Get in touch <span aria-hidden="true">↗</span></a>
                    </div>
                </div>

                <div class="buc-faq-groups">
                    <section class="buc-faq-group" aria-labelledby="buc-faq-shopping">
                        <h3 id="buc-faq-shopping"><span>01</span> Shopping with BUC</h3>
                        <details class="buc-faq-item">
                            <summary>What kind of devices can I find at BUC?</summary>
                            <div class="buc-faq-answer">
                                <p>BUC offers phones and everyday technology. Check the current collection or contact us to ask about a specific model.</p>
                            </div>
                        </details>
                        <details class="buc-faq-item">
                            <summary>How do I know which device is right for me?</summary>
                            <div class="buc-faq-answer">
                                <p>Think about how you’ll use it, which features matter most, and what fits your budget. If you’re unsure, contact our team for help comparing your options.</p>
                            </div>
                        </details>
                        <details class="buc-faq-item">
                            <summary>Are the products shown on the site in stock?</summary>
                            <div class="buc-faq-answer">
                                <p>Availability can change. Please confirm current stock and product details with BUC before placing an order.</p>
                            </div>
                        </details>
                    </section>

                    <section class="buc-faq-group" aria-labelledby="buc-faq-orders">
                        <h3 id="buc-faq-orders"><span>02</span> Orders &amp; delivery</h3>
                        <details class="buc-faq-item">
                            <summary>How can I place an order?</summary>
                            <div class="buc-faq-answer">
                                <p>Browse the available devices and follow the ordering instructions provided by BUC. For help completing an order, contact our team.</p>
                            </div>
                        </details>
                        <details class="buc-faq-item">
                            <summary>Where do you deliver, and how long does delivery take?</summary>
                            <div class="buc-faq-answer">
                                <p>Delivery locations, costs, and estimated times depend on your order and destination. Contact BUC to confirm delivery options before ordering.</p>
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
                                <p>Warranty coverage depends on the device and its listing. Check the product details or confirm the applicable warranty with BUC before purchase.</p>
                            </div>
                        </details>
                        <details class="buc-faq-item">
                            <summary>What should I do if I need help with my device?</summary>
                            <div class="buc-faq-answer">
                                <p>Contact BUC with your order information and a description of the issue. The team can explain the support options available for your device.</p>
                            </div>
                        </details>
                        <details class="buc-faq-item">
                            <summary>Can I return or exchange my purchase?</summary>
                            <div class="buc-faq-answer">
                                <p>Return and exchange eligibility depends on BUC’s current policy and the details of your order. Please confirm the terms with BUC before purchasing.</p>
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
        </main>

        <footer class="buc-faq-footer">
            <a class="buc-faq-brand" href="{{ route('home.page') }}" aria-label="BUC Phones home">
                <img src="{{ asset('assets/images/buc-logo.jpg') }}" alt="" width="34" height="34">
                <span>BUC<span class="buc-faq-brand-dot">.</span></span>
            </a>
            <p>Good tech. Good people. That’s BUC.</p>
            <a href="#buc-faq-title">Back to top ↑</a>
        </footer>
    </div>
</body>

</html>
