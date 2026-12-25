<nav class="navbar navbar-expand-lg navbar-light buc-nav-preview" style="background-color: white">
    <div class="container-fluid nav-shell px-3 px-xl-4">
        <a class="d-flex text-decoration-none" href="{{ route('home.page') }}" aria-label="buc home">
            <img src="{{ asset('assets/images/buc-logo.jpg') }}" width="100" style="border-radius: 0.5rem;">
            <span class="brand-copy align-items-center">
                <span class="brand-name ps-2">BUC PHONES</span>
                <span class="brand-caption">...loyal to you.</span>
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
                    <a class="nav-link {{ request()->routeIs('iphone') ? 'is-active' : '' }}"
                        href="#">iphone</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('andriod') ? 'is-active' : '' }}"
                        href="#">Andriod</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ipad') ? 'is-active' : '' }}"
                        href="#">ipad</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('MacBook') ? 'is-active' : '' }}"
                        href="#">MacBook</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Watches') ? 'is-active' : '' }}"
                        href="#">Watches</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Audio') ? 'is-active' : '' }}"
                        href="#">Audio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Accessories') ? 'is-active' : '' }}"
                        href="#">Accessories</a>
                </li>
                {{-- <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('fitness', 'vip', 'saloon', 'pool', 'planning', 'rooftop', 'pastry') ? 'is-active' : '' }}"
                        href="#" id="bucPreviewServices" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Services</a>
                    <ul class="dropdown-menu" aria-labelledby="bucPreviewServices">
                        <li><a class="dropdown-item {{ request()->is('fitness') ? 'is-active' : '' }}" href="#">Fitness Center</a></li>
                        <li><a class="dropdown-item {{ request()->is('vip') ? 'is-active' : '' }}" href="#">VIP Lounge</a></li>
                        <li><a class="dropdown-item {{ request()->is('saloon') ? 'is-active' : '' }}" href="#">Saloon</a></li>
                        <li><a class="dropdown-item {{ request()->is('pool') ? 'is-active' : '' }}" href="#">Pool Bar</a></li>
                        <li><a class="dropdown-item {{ request()->is('planning') ? 'is-active' : '' }}" href="#">Catering & event planning</a></li>
                        <li><a class="dropdown-item {{ request()->is('rooftop') ? 'is-active' : '' }}" href="#">Rooftop Lounge</a></li>
                        <li><a class="dropdown-item {{ request()->is('pastry') ? 'is-active' : '' }}" href="#">Pastry & Bread</a></li>
                    </ul>
                </li> --}}
            </ul>

            <ul class="navbar-nav nav-actions">
                <li class="nav-item">
                    <a href="#" class="cart-link position-relative"
                        aria-label="Shopping cart">
                        <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                        @auth
                            {{-- <span class="cart-count">{{ Auth::user()->cartItems->count() }}</span> --}}
                        @endauth
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="cart-heart position-relative"
                        aria-label="Shopping cart">
                        <i class="fa-regular fa-heart" aria-hidden="true"></i>
                        @auth
                            {{-- <span class="cart-count">{{ Auth::user()->cartItems->count() }}</span> --}}
                        @endauth
                    </a>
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
                                {{-- <li><a class="dropdown-item" href="{{ route('eatery.index') }}">Eatery</a></li>
                                <li><a class="dropdown-item" href="{{ route('eaterycategory.index') }}">Eatery Categories</a></li>
                                <li><a class="dropdown-item" href="{{ route('user.index') }}">User List</a></li>
                                <li><a class="dropdown-item" href="{{ route('AdminHistory.index') }}">Order History</a></li>
                                <li><hr class="dropdown-divider"></li> --}}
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
                    <a href="#"
                        class="contact-link {{ request()->is('contact') ? 'active' : '' }}">Contact us</a>
                </li>
            </ul>
        </div>
    </div>
</nav>



