<header class="header" id="header">
    <nav class="nav container">
        <a href="{{ route('home') }}" class="nav__logo">
            <i class="ri-disc-line"></i> Vinyling
        </a>

        <div class="nav__menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="{{ route('home') }}#home" class="nav__link">
                        <i class="ri-home-line"></i> <span>Home</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('home') }}#featured" class="nav__link">
                        <i class="ri-star-line"></i> <span>Featured</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('home') }}#new" class="nav__link">
                        <i class="ri-album-line"></i> <span>Catalog</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('home') }}#testimonial" class="nav__link">
                        <i class="ri-message-3-line"></i> <span>Testimonials</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="nav__actions">
            <i class="ri-search-line search-button" id="search-button"></i>
            <i class="ri-moon-line change-theme" id="theme-button"></i>

            @auth
                <a href="{{ route('cart.index') }}" class="nav__cart-link">
                    <i class="ri-shopping-cart-line"></i>
                </a>
                <div class="nav__dropdown">
                    <button class="nav__dropdown-trigger">
                        <span class="nav__user-name">{{ Auth::user()->name }}</span>
                        <i class="ri-arrow-down-s-line"></i>
                    </button>
                    <div class="nav__dropdown-menu">
                        <a href="{{ route('profile.orders') }}" class="nav__dropdown-item">Riwayat Pesanan</a>
                        <a href="{{ route('profile.edit') }}" class="nav__dropdown-item">Setting</a>

                        <div class="nav__dropdown-divider"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" class="nav__dropdown-item"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </a>
                        </form>
                    </div>
                </div>
            @endauth

            @guest
                {{-- Link untuk tamu --}}
                <div class="nav__auth-links">
                    <a href="{{ route('login') }}" class="nav__auth-link">Log In</a>
                    <a href="{{ route('register') }}" class="button button--small">Register</a>
                </div>
            @endguest
        </div>
    </nav>
</header>