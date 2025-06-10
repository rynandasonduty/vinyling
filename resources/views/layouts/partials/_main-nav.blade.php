<header class="header" id="header">
    <nav class="nav container">
        <a href="{{ route('home') }}" class="nav__logo">
            <i class="ri-disc-line"></i> Vinyling
        </a>
        
        <div class="nav__menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="{{ route('home') }}#home" class="nav__link active-link">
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

            {{-- LOGIKA OTENTIKASI PENGGUNA DIMULAI DI SINI --}}
            @auth
                {{-- Jika pengguna LOGIN, tampilkan dropdown nama --}}
                <div class="nav__auth-dropdown">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-700 bg-gray-100 hover:text-gray-900 focus:outline-none transition ease-in-out duration-150">
                                <div class="nav__user-name">{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <i class="ri-arrow-down-s-line"></i>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @endauth

            @guest
                {{-- Jika pengguna adalah TAMU, tampilkan link Login & Register --}}
                <div class="nav__auth-links">
                    <a href="{{ route('login') }}" class="nav__auth-link">Log In</a>
                    <a href="{{ route('register') }}" class="button button--small">Register</a>
                </div>
            @endguest
        </div>
    </nav>
</header>