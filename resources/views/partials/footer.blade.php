<!-- Footer starts -->
<section class="">
    <footer class="storefront-tech-footer">
        <div class="storefront-tech-footer__inner">
            <div class="storefront-tech-footer__main">
                <div class="storefront-tech-footer__brand-block">
                    <a class="storefront-tech-footer__brand" href="{{ route('home.page') }}" aria-label="BUC home">
                        <img src="{{ asset('assets/images/buc-logo.jpg') }}" alt="" width="42" height="42">
                        <span>BUC<span>.</span></span>
                    </a>
                    <p>Great tech shouldn't cost a fortune. We inspect, clean and certify every device, then back it with a 12-Month BUC Warranty.</p>
                    <a class="storefront-tech-footer__contact" href="{{ route('contact.page') }}">
                        Need a hand choosing? <span>Talk to us <span aria-hidden="true">↗</span></span>
                    </a>
                </div>

                <nav class="storefront-tech-footer__links" aria-label="Explore">
                    <h2>Shop</h2>
                    <a href="{{ route('store.page') }}">Browse phones</a>
                    <a href="{{ route('store.page', ['brand' => 'apple']) }}#storeProducts">Apple phones</a>
                    <a href="{{ route('store.page', ['brand' => 'samsung']) }}#storeProducts">Samsung phones</a>
                    <a href="{{ route('home.page') }}#why-buc">Why BUC?</a>
                </nav>

                <nav class="storefront-tech-footer__links" aria-label="Help and information">
                    <h2>Help</h2>
                    <a href="{{ route('contact.page') }}">Contact us</a>
                    <a href="{{ route('faq.preview') }}">Frequently asked questions</a>
                    <a href="{{ route('store.page') }}">Browse devices</a>
                </nav>
            </div>

            <div class="storefront-tech-footer__bottom">
                <p>&copy; {{ date('Y') }} BUC Phones. All rights reserved.</p>
                <a href="{{ route('home.page') }}#top">Back to top <span aria-hidden="true">↑</span></a>
            </div>
        </div>
    </footer>
</section>
<!-- footer ends -->
