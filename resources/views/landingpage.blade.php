@extends('layouts.theme')

@section('title', 'Vinyling - Feel the Rhythm')

@section('content')
  <main class="main">
    {{-- BAGIAN 1: HOME & PHILOSOPHY (DIJADIKAN SATU) --}}
    <section class="home section" id="home">
    <div class="home__container container grid">
      <div class="home__data">
      <h1 class="home__title">
        Feel the <u>Rhythm</u>, <br>
        Live the <span style="color: var(--first-color-alt);">Moment</span>.
      </h1>
      <p class="home__description">
        In a world of noise, music is clarity. It dances in our hearts, whispers through time, and reminds us who we
        are.
      </p>
      <a href="#new" class="button">Explore Collection</a>
      </div>
      <div class="home__images">
      <div class="home__swiper swiper">
        <div class="swiper-wrapper">
        <article class="home__article swiper-slide"><img src="{{ asset('Front/assets/img/vinyl1.jpg') }}"
          alt="Vinyl Image" class="home__img"></article>
        <article class="home__article swiper-slide"><img src="{{ asset('Front/assets/img/vinyl2.webp') }}"
          alt="Vinyl Image" class="home__img"></article>
        <article class="home__article swiper-slide"><img src="{{ asset('Front/assets/img/vinyl3.webp') }}"
          alt="Vinyl Image" class="home__img"></article>
        </div>
      </div>
      </div>
    </div>

    <div class="philosophy__container container grid">
      <article class="philosophy__card">
      <i class="ri-music-2-line"></i>
      <h3 class="philosophy__title">Curated with Passion</h3>
      <p class="philosophy__description">Each record is handpicked to ensure quality and a story worth telling.</p>
      </article>
      <article class="philosophy__card">
      <i class="ri-customer-service-2-line"></i>
      <h3 class="philosophy__title">For Music Lovers</h3>
      <p class="philosophy__description">We are a community, here to help you discover the soundtrack of your life.
      </p>
      </article>
      <article class="philosophy__card">
      <i class="ri-medal-2-line"></i>
      <h3 class="philosophy__title">Pristine Quality</h3>
      <p class="philosophy__description">We guarantee every vinyl is in prime condition for an authentic audio
        experience.</p>
      </article>
      <article class="philosophy__card">
      <i class="ri-album-line"></i>
      <h3 class="philosophy__title">The Analog Experience</h3>
      <p class="philosophy__description">Rediscover the intentional, tactile ritual of listening to music.</p>
      </article>
    </div>
    </section>

    {{-- BAGIAN 2: ANNOUNCEMENTS --}}
    <section class="announcements section">
    <div class="announcements__container container swiper">
      <div class="swiper-wrapper">
      <div class="announcements__slide swiper-slide">
        <h2 class="announcements__title">Summer Sale is On!</h2>
        <p class="announcements__description">Enjoy discounts up to 30% for all records from the 80s. Limited time
        offer!</p>
        <a href="#new" class="button button--alt">Shop Now</a>
      </div>
      <div class="announcements__slide swiper-slide">
        <h2 class="announcements__title">New Arrivals This Week</h2>
        <p class="announcements__description">Fresh pressings and rare finds have just landed. Be the first to explore
        the latest additions.</p>
        <a href="#new" class="button button--alt">Discover Now</a>
      </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>
    </section>

    {{-- BAGIAN 3: FEATURED --}}
    <section class="featured section" id="featured">
    <h2 class="section__title">Choice of the Week</h2>
    <div class="featured__container container grid">
      <div class="featured__image">
      <img src="{{ asset('Front/assets/img/vinyl5.webp') }}" alt="Featured Vinyl">
      </div>
      <div class="featured__data">
      <h3 class="featured__artist">Fleetwood Mac</h3>
      <h1 class="featured__album-title">Rumours</h1>
      <p class="featured__description">An icon of the 70s, this album is a masterpiece of songwriting and raw emotion.
        A must-have for any serious collector.</p>
      <div class="featured__price">$29.99</div>
      <a href="#" class="button button--flex">View Details <i class="ri-arrow-right-s-line"></i></a>
      </div>
    </div>
    </section>

    {{-- BAGIAN 4: PRODUCT CATALOG --}}
    <section class="new section" id="new">
    <h2 class="section__title">Product Catalog</h2>
    <div class="filter-bar__container container">
      <form action="{{ route('home') }}" method="GET" class="filter-bar__form">
      <div class="filter-group">
        <label for="genre-filter">Genre</label>
        <select name="genre" id="genre-filter" class="filter__select">
        <option value="">All Genres</option>
        @foreach ($genres as $genre)
      <option value="{{ $genre }}" {{ $selectedGenre == $genre ? 'selected' : '' }}>
        {{ $genre }}
      </option>
      @endforeach
        </select>
      </div>

      <div class="filter-group">
        <label for="sort-filter">Sort By</label>
        <select name="sort" id="sort-filter" class="filter__select">
        <option value="latest" {{ $selectedSort == 'latest' ? 'selected' : '' }}>Newest</option>
        <option value="price_asc" {{ $selectedSort == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
        <option value="price_desc" {{ $selectedSort == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
        <option value="name_asc" {{ $selectedSort == 'name_asc' ? 'selected' : '' }}>Name: A-Z</option>
        <option value="name_desc" {{ $selectedSort == 'name_desc' ? 'selected' : '' }}>Name: Z-A</option>
        </select>
      </div>

      <div class="filter-actions">
        <button type="submit" class="button">Filter</button>
        <a href="{{ route('home') }}" class="button button--secondary">Clear</a>
      </div>
      </form>
    </div>
    <div class="product-grid__container container">
      @forelse($vinyls as $vinyl)
      <article class="product-card">
      <div class="product-card__image-wrapper">
      <a href="{{ route('vinyl.show', $vinyl->id) }}"><img src="{{ asset('uploads/' . $vinyl->coverImage) }}"
        alt="{{ $vinyl->title }}" class="product-card__image"></a>
      </div>
      <div class="product-card__content">
      <a href="{{ route('vinyl.show', $vinyl->id) }}" class="product-card__link">
      <h3 class="product-card__title">{{ $vinyl->title }}</h3>
      {{-- PERUBAHAN: Menambahkan tahun rilis --}}
      <div class="product-card__meta">
        <span class="product-card__artist">{{ $vinyl->artist }}</span>
      </div>
      <div class="product-card__meta">
        <span class="product-card__year">{{ $vinyl->releaseYear }}</span>
      </div>
      </a>
      <div class="product-card__footer">
      <span class="product-card__price">${{ number_format($vinyl->price, 2) }}</span>
      <form action="{{ route('cart.add', $vinyl->id) }}" method="POST">
        @csrf
        <button type="submit" class="button product-card__button" title="Add to Cart">
        <i class="ri-shopping-cart-line"></i>
        </button>
      </form>
      </div>
      </div>
      </article>
    @empty
      <p style="text-align: center; width: 100%;">No vinyl records available at the moment.</p>
    @endforelse
    </div>
    @if(method_exists($vinyls, 'links'))
    <div class="pagination__container">
      {{ $vinyls->links() }}
    </div>
    @endif
    </section>

    {{-- BAGIAN 5: TESTIMONIALS --}}
    <section class="testimonial section" id="testimonial">
    <h2 class="section__title">Customer Opinions</h2>
    <div class="testimonial__container container">
      <div class="testimonial__swiper swiper">
      <div class="swiper-wrapper">
        <article class="testimonial__card swiper-slide">
        <img src="Front/assets/img/testimonial-perfil-1.png" alt="img" class="testimonial__img">

        <h2 class="testimonial__title"> Amanda R</h2>
        <p class="testimonial__description">
          Vinyling benar-benar menghidupkan kembali pengalaman mendengarkan musik dengan cara yang lebih
          intim dan autentik. Desain aplikasinya clean, dan mudah digunakan!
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
          Sebagai penggemar musik klasik dan jazz, saya kagum dengan kualitas audio dan pilihan albumnya.
          Rasanya seperti punya rak vinyl pribadi di rumah, tapi versi digital yang praktis.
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
        <img src="Front/assets/img/renata.jpg" alt="img" class="testimonial__img">

        <h2 class="testimonial__title">Renata Dian</h2>
        <p class="testimonial__description">
          Buat saya yang suka musik lintas genre, Vinyling adalah surga. Dari pop, indie, sampai vinyl
          langka era 70-an—semuanya ada. Apalagi Developer nya pacar saya, tambah
          cinta❤️.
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
          User interface-nya nyaman banget! Nggak cuma enak dilihat, tapi juga ringan dan cepat. Cocok
          banget buat dinikmati sambil kerja atau sekadar santai sore di rumah.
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
@endsection