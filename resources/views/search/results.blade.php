@extends('layouts.theme')

@section('title', 'Search Results for "' . e($query) . '"')

@section('content')
    <main class="main">
        <section class="new section" id="search-results">
            <div class="container">
                <h2 class="section__title">
                    Search Results for: "{{ e($query) }}"
                </h2>
                <p class="section__subtitle" style="text-align: center; margin-bottom: 4rem;">
                    Found {{ $results->count() }} result(s).
                </p>

                <div class="product-grid__container">
                    @forelse($results as $vinyl)
                        {{-- Kita gunakan kembali komponen product-card --}}
                        <article class="product-card">
                            <div class="product-card__image-wrapper">
                                <a href="{{ route('vinyl.show', $vinyl->id) }}"><img
                                        src="{{ asset('uploads/' . $vinyl->coverImage) }}" alt="{{ $vinyl->title }}"
                                        class="product-card__image"></a>
                            </div>
                            <div class="product-card__content">
                                <a href="{{ route('vinyl.show', $vinyl->id) }}" class="product-card__link">
                                    <h3 class="product-card__title">{{ $vinyl->title }}</h3>
                                    <p class="product-card__artist">{{ $vinyl->artist }}</p>
                                </a>
                                <div class="product-card__footer">
                                    <span class="product-card__price">${{ number_format($vinyl->price, 2) }}</span>
                                    <form action="{{ route('cart.add', $vinyl->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="button product-card__button" title="Add to Cart"><i
                                                class="ri-shopping-cart-line"></i></button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p style="text-align: center; grid-column: 1 / -1;">No results found for your search. Please try another
                            keyword.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection