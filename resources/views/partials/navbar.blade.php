<nav class="navbar navbar-expand-lg navbar-light buc-nav-preview">
    <div class="container-fluid nav-shell px-3 px-xl-4">
        <a class="d-flex text-decoration-none" href="{{ route('home.page') }}" aria-label="buc home">
            <img src="{{ asset('assets/images/buc-logo.jpg') }}" width="100" alt="BUC Phones logo">
            <span class="brand-copy align-items-center">
                <span class="brand-name ps-2">BUC PHONES</span>
                <span class="brand-caption">Good tech. Better value.</span>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#bucPreviewNavigation" aria-controls="bucPreviewNavigation"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="bucPreviewNavigation">
            <ul class="navbar-nav mx-auto my-3 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'is-active' : '' }}"
                        href="{{ route('home.page') }}" @if (request()->is('/')) aria-current="page" @endif>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('store.page') ? 'is-active' : '' }}"
                        href="{{ route('store.page') }}">Store</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('store.page', ['brand' => 'apple']) }}#storeProducts">Apple</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('store.page', ['brand' => 'samsung']) }}#storeProducts">Samsung</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('faq.preview') ? 'is-active' : '' }}"
                        href="{{ route('faq.preview') }}">FAQs</a>
                </li>
            </ul>

            <ul class="navbar-nav nav-actions">
                <li class="nav-item">
                    <button type="button" class="cart-link position-relative" data-bs-toggle="offcanvas"
                        data-bs-target="#bucShoppingDrawer" data-store-drawer-tab="cart"
                        aria-controls="bucShoppingDrawer" aria-label="Open shopping cart">
                        <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                        <span class="cart-count" data-store-cart-count hidden>0</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="cart-heart position-relative" data-bs-toggle="offcanvas"
                        data-bs-target="#bucShoppingDrawer" data-store-drawer-tab="wishlist"
                        aria-controls="bucShoppingDrawer" aria-label="Open saved favourites">
                        <i class="fa-regular fa-heart" aria-hidden="true"></i>
                        <span class="cart-count" data-store-wishlist-count hidden>0</span>
                    </button>
                </li>

                @guest
                    @if (Route::has('login'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a></li>
                    @endif
                    @if (Route::has('register'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a></li>
                    @endif
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-toggle" href="#" id="bucPreviewAccount"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-regular fa-user me-1" aria-hidden="true"></i>{{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bucPreviewAccount">
                            @if (Auth::user()->role === 'admin')
                                <li><a class="dropdown-item" href="{{ route('brand.index') }}">Brand</a></li>
                                {{-- <li><a class="dropdown-item" href="{{ route('eaterycategory.index') }}">Eatery Categories</a></li>
                                <li><a class="dropdown-item" href="{{ route('user.index') }}">User List</a></li> --}}
                                <li><a class="dropdown-item" href="">Order History</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item" type="submit">{{ __('Logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest

                <li class="nav-item">
                    <a href="{{ route('contact.page') }}"
                        class="contact-link {{ request()->routeIs('contact.page') ? 'active' : '' }}">Contact us</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
