<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="shortcut icon" href="{{ asset('Front/assets/img/disc-line.png') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">

    <link rel="stylesheet" href="{{ asset('Front/assets/css/swiper-bundle.min.css') }}">

    <link rel="stylesheet" href="{{ asset('Front/assets/css/styles.css') }}">

    <title>Vinyling - Feel the Rhythm</title>
</head>
<body>
   
    @include('layouts.partials._main-nav')

    <div class="search" id="search-content">
        <form action="" class="search__form">
            <i class="ri-search-line search__icon"></i>
            <input type="search" placeholder="What are you looking for?" class="search__input">
        </form>
        <i class="ri-close-line search__close" id="search-close"></i>
    </div>

    <div class="login grid" id="login-content">
        <i class="ri-close-line login__close" id="login-close"></i>
        <div class="navbarmenu">
            @if (Route::has('login'))
                <div class="button">
                    @auth
                        <a href="{{ url('/home') }}" style="color: white">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" style="color: white">Login</a>
                </div>
                @if (Route::has('register'))
                    <div class="button">
                        <a href="{{ route('register') }}" style="color: white">Register</a>
                    </div>
                @endif
            @endauth
            @endif
        </div>  
    </div>

    <main class="main">
        <section class="home section" id="home">
            <div class="home__container container grid">
                <div class="home__data">
                    <h1 class="home__title">
                        Feel the <u>Rhythm</u>, <br>
                        Live the <span style="color: var(--first-color-alt);">Moment</span>.
                    </h1>
                    <p class="home__description">
                        In a world of noise, music is clarity. It dances in our hearts, whispers through time, and reminds us who we are.
                    </p>
                    <a href="#new" class="button">Explore Collection</a>
                </div>

                <div class="home__images">
                    <div class="home__swiper swiper">
                        <div class="swiper-wrapper">
                            <article class="home__article swiper-slide"><img src="{{ asset('Front/assets/img/vinyl1.jpg') }}" alt="Vinyl Image" class="home__img"></article>
                            <article class="home__article swiper-slide"><img src="{{ asset('Front/assets/img/vinyl2.webp') }}" alt="Vinyl Image" class="home__img"></article>
                            <article class="home__article swiper-slide"><img src="{{ asset('Front/assets/img/vinyl3.webp') }}" alt="Vinyl Image" class="home__img"></article>
                        </div>
                    </div>
                </div>
            </div>

            <div class="philosophy__container container grid">
                <article class="philosophy__card">
                    <i class="ri-music-2-line"></i>
                    <h3 class="philosophy__title">Curated with Passion</h3>
                    <p class="philosophy__description">Each record in our collection is handpicked to ensure quality and a story worth telling.</p>
                </article>
                <article class="philosophy__card">
                    <i class="ri-customer-service-2-line"></i>
                    <h3 class="philosophy__title">For Music Lovers</h3>
                    <p class="philosophy__description">We are a community, here to help you discover the soundtrack of your life.</p>
                </article>
                <article class="philosophy__card">
                    <i class="ri-medal-2-line"></i>
                    <h3 class="philosophy__title">Pristine Quality</h3>
                    <p class="philosophy__description">We guarantee every vinyl is in prime condition for an authentic audio experience.</p>
                </article>
                <article class="philosophy__card">
                    <i class="ri-album-line"></i>
                    <h3 class="philosophy__title">The Analog Experience</h3>
                    <p class="philosophy__description">Rediscover the intentional, tactile ritual of listening to music in its purest physical form.</p>
                </article>
            </div>
        </section>

        <section class="announcements section">
            <div class="announcements__container container swiper">
                <div class="swiper-wrapper">
                    <div class="announcements__slide swiper-slide">
                        <h2 class="announcements__title">Summer Sale is On!</h2>
                        <p class="announcements__description">Enjoy discounts up to 30% for all records from the 80s. Limited time offer!</p>
                        <a href="#new" class="button button--alt">Shop Now</a>
                    </div>
                    <div class="announcements__slide swiper-slide">
                        <h2 class="announcements__title">New Arrivals This Week</h2>
                        <p class="announcements__description">Fresh pressings and rare finds have just landed. Be the first to explore the latest additions to our collection.</p>
                        <a href="#new" class="button button--alt">Discover Now</a>
                    </div>
                    <div class="announcements__slide swiper-slide">
                        <h2 class="announcements__title">Listening Party Event</h2>
                        <p class="announcements__description">Join us this Saturday for an exclusive listening party featuring classic jazz albums. Limited spots available!</p>
                        <a href="#" class="button button--alt">Learn More</a>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </section>

        <section class="featured section" id="featured">
            <h2 class="section__title">Choice of the Week</h2>
            <div class="featured__container container grid">
                <div class="featured__image">
                    <img src="{{ asset('Front/assets/img/vinyl5.webp') }}" alt="Featured Vinyl">
                </div>
                <div class="featured__data">
                    <h3 class="featured__artist">Fleetwood Mac</h3>
                    <h1 class="featured__album-title">Rumours</h1>
                    <p class="featured__description">An icon of the 70s, this album is a masterpiece of songwriting and raw emotion. A must-have for any serious collector.</p>
                    <div class="featured__price">Rp 450.000</div>
                    <a href="#" class="button button--flex">View Details <i class="ri-arrow-right-s-line"></i></a>
                </div>
            </div>
        </section>

        <section class="new section" id="new">
            <h2 class="section__title">Product Catalog</h2>
            <div class="product-grid__container container"> 
                @forelse($vinyls as $vinyl)
                    <article class="product-card">
                        <div class="product-card__image-wrapper">
                            <a href="{{ route('vinyl.show', $vinyl->id) }}"><img src="{{ asset('uploads/' . $vinyl->coverImage) }}" alt="{{ $vinyl->title }}" class="product-card__image"></a>
                        </div>
                        <div class="product-card__content">
                            <a href="{{ route('vinyl.show', $vinyl->id) }}" class="product-card__link">
                                <h3 class="product-card__title">{{ $vinyl->title }}</h3>
                                <p class="product-card__artist">{{ $vinyl->artist }}</p>
                            </a>
                            <div class="product-card__footer">
                                <span class="product-card__price">Rp {{ number_format($vinyl->price, 0, ',', '.') }}</span>
                                <button class="button product-card__button"><i class="ri-shopping-cart-line"></i></button>
                            </div>
                        </div>
                    </article>
                @empty
                    <p style="text-align: center; width: 100%;">No vinyl records available at the moment.</p>
                @endforelse
            </div>
        </section>

         <!--==================== TESTIMONIAL ====================-->
         <section class="testimonial section" id="testimonial">
            <h2 class="section__title">
               Customer Opinions
            </h2>

            <div class="testimonial__container container">
               <div class="testimonial__swiper swiper">
                  <div class="swiper-wrapper">
                     <article class="testimonial__card swiper-slide">
                        <img src="Front/assets/img/testimonial-perfil-1.png" alt="img" class="testimonial__img">

                        <h2 class="testimonial__title"> Amanda R</h2>
                        <p class="testimonial__description">
                           Vinyling benar-benar menghidupkan kembali pengalaman mendengarkan musik dengan cara yang lebih intim dan autentik. Desain aplikasinya clean, dan mudah digunakan!
                        </p>

                        <div class="testimonial__stars">
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-half-fill"></i>
                        </div>
                     </article>

                     <article class="testimonial__card swiper-slide">
                        <img src="Front/assets/img/testimonial-perfil-2.png" alt="img" class="testimonial__img">

                        <h2 class="testimonial__title">Rian Ady</h2>
                        <p class="testimonial__description">
                           Sebagai penggemar musik klasik dan jazz, saya kagum dengan kualitas audio dan pilihan albumnya. Rasanya seperti punya rak vinyl pribadi di rumah, tapi versi digital yang praktis.
                        </p>

                        <div class="testimonial__stars">
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-half-fill"></i>
                        </div>
                     </article>

                     <article class="testimonial__card swiper-slide">
                        <img src="Front/assets/img/testimonial-perfil-3.png" alt="img" class="testimonial__img">

                        <h2 class="testimonial__title">Renata Dian</h2>
                        <p class="testimonial__description">
                           Buat saya yang suka musik lintas genre, Vinyling adalah surga. Dari pop, indie, sampai vinyl langka era 70-an—semuanya ada. Harganya pun ramah di kantong.
                        </p>

                        <div class="testimonial__stars">
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-half-fill"></i>
                        </div>
                     </article>

                     <article class="testimonial__card swiper-slide">
                        <img src="Front/assets/img/testimonial-perfil-4.png" alt="img" class="testimonial__img">

                        <h2 class="testimonial__title">Windy Putri</h2>
                        <p class="testimonial__description">
                           User interface-nya nyaman banget! Nggak cuma enak dilihat, tapi juga ringan dan cepat. Cocok banget buat dinikmati sambil kerja atau sekadar santai sore di rumah.
                        </p>

                        <div class="testimonial__stars">
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-fill"></i>
                           <i class="ri-star-half-fill"></i>
                        </div>
                     </article>
                  </div>
               </div>
            </div>
         </section>
      </main>

      <!--==================== FOOTER ====================-->
      <footer class="footer">
         <div class="footer__container container grid">
            <div>
               <a href="#" class="footer__logo">
                  <i class="ri-disc-line"></i> Vinyling
               </a>

               <p class="footer__description">
                  Step into a new era of music discovery with Vinyling<br> 
                  your gateway to a rich collection of timeless sounds.<br>
                  From classic hits to underground gems, enjoy curated music <br> 
                  experiences through a sleek, intuitive platform designed <br>
                  for true audiophiles. Rediscover the art of listening with <br>
                  affordable access and exceptional quality.
               </p>
            </div>

            <div class="footer__data grid">
               <div>
                  <h3 class="footer__title">About</h3>

                  <ul class="footer__links">
                     <li>
                        <a href="#" class="footer__link">Profile</a>
                     </li>

                     <li>
                        <a href="#" class="footer__link">FAQs</a>
                     </li>

                     <li>
                        <a href="#" class="footer__link">Privacy policy</a>
                     </li>
                     
                     <li>
                        <a href="#" class="footer__link">Terms of services</a>
                     </li>
                  </ul>
               </div>

               <!-- <div>
                  <h3 class="footer__title">Company</h3>

                  <ul class="footer__links">
                     <li>
                        <a href="#" class="footer__link">Blogs</a>
                     </li>

                     <li>
                        <a href="#" class="footer__link">Community</a>
                     </li>

                     <li>
                        <a href="#" class="footer__link">Our team</a>
                     </li>

                     <li>
                        <a href="#" class="footer__link">Help center</a>
                     </li>
                  </ul>
               </div> -->

               <div>
                  <h3 class="footer__title">Contact</h3>

                  <ul class="footer__links">
                     <li>
                        <address class="footer__info">
                           Surabaya <br>
                           East Java, Indonesia 
                        </address>
                     </li>

                     <li>
                        <address class="footer__info">
                           vinyling@mail.com <br>
                           +6285708429518
                        </address>
                     </li>
                  </ul>
               </div>

               <div>
                  <h3 class="footer__title">Social</h3>

                  <div class="footer__social">
                     <a href="https://www.facebook.com/" target="_blank" class="footer__social-link">
                        <i class="ri-facebook-circle-line"></i>
                     </a>

                     <a href="https://www.facebook.com/" target="_blank" class="footer__social-link">
                        <i class="ri-instagram-line"></i>
                     </a>

                     <a href="https://twitter.com/" target="_blank" class="footer__social-link">
                        <i class="ri-twitter-x-line"></i>
                     </a>
                  </div>
               </div>
            </div>
         </div>

         <span class="footer__copy">
            &#169; All Rights Reserved By Vinyling
         </span>
      </footer>

   <a href="#" class="scrollup" id="scroll-up"><i class="ri-arrow-up-line"></i></a>
    <script src="{{ asset('Front/assets/js/scrollreveal.min.js') }}"></script>
    <script src="{{ asset('Front/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('Front/assets/js/main.js') }}"></script>
   </body>
</html>