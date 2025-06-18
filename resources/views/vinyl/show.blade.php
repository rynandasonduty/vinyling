{{-- resources/views/vinyl/show.blade.php --}}
@extends('layouts.theme')

@section('title', $vinyl->title . ' - Vinyling')

@section('content')
    <main class="main">
        <section class="detail-page section container">
            <div class="detail-page__container grid">
                <div class="detail__image-column">
                    <img src="{{ asset('uploads/' . $vinyl->coverImage) }}" alt="Cover of {{ $vinyl->title }}">
                </div>
                <div class="detail__info-column">
                    <div class="detail__primary-info-grid">
                        <div class="detail__primary-text">
                            <h1 class="detail__title">{{ $vinyl->title }}</h1>
                            <h2 class="detail__artist">by {{ $vinyl->artist }}</h2>
                            <div class="detail__price">
                                <span>${{ number_format($vinyl->price, 2) }}</span>
                            </div>
                        </div>
                        <div class="detail__primary-actions">
                            <div class="detail__stock">
                                @if($vinyl->stockQuantity > 0)
                                    <span class="in-stock"><i class="ri-checkbox-circle-line"></i> In Stock
                                        ({{ $vinyl->stockQuantity }} available)</span>
                                @else
                                    <span class="out-of-stock"><i class="ri-close-circle-line"></i> Out of Stock</span>
                                @endif
                            </div>
                            <div class="detail__actions">
                                <div class="quantity-selector">
                                    <label for="quantity">Qty:</label>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1"
                                        max="{{ $vinyl->stockQuantity }}">
                                </div>
                                <form action="{{ route('cart.add', $vinyl->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" id="form_quantity" value="1">
                                    <button type="submit" class="button detail__button" {{ $vinyl->stockQuantity <= 0 ? 'disabled' : '' }}>
                                        <i class="ri-shopping-cart-line"></i> Add to Cart
                                    </button>
                                </form>
                                <script>
                                    document.getElementById('quantity').addEventListener('change', function () {
                                        document.getElementById('form_quantity').value = this.value;
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                    <div class="detail__description">
                        <h3>About this Album</h3>
                        <p>{{ $vinyl->description }}</p>
                        <p><strong>Genre:</strong> {{ $vinyl->genre }}</p>
                        <p><strong>Release Year:</strong> {{ $vinyl->releaseYear }}</p>
                        <p><strong>Label:</strong> {{ $vinyl->label }}</p>
                    </div>
                    <div class="detail__tracklist">
                        <h3>Tracklist</h3>
                        <p>{!! nl2br(e($vinyl->trackList)) !!}</p>
                    </div>
                </div>
            </div>
            <div class="detail__reviews-section">
                <h3 class="section__title" style="margin-bottom: 2rem;">Customer Reviews</h3>

                {{-- Tampilkan formulir HANYA jika pengguna sudah login --}}
                @auth
                    <div class="review-form-container">
                        <h4>Leave a Review</h4>
                        <form action="{{ route('reviews.store', $vinyl->id) }}" method="POST">
                            @csrf
                            <div class="form-group star-rating">
                                <input type="radio" id="5-stars" name="rating" value="5" required /><label for="5-stars"><i
                                        class="ri-star-s-fill"></i></label>
                                <input type="radio" id="4-stars" name="rating" value="4" /><label for="4-stars"><i
                                        class="ri-star-s-fill"></i></label>
                                <input type="radio" id="3-stars" name="rating" value="3" /><label for="3-stars"><i
                                        class="ri-star-s-fill"></i></label>
                                <input type="radio" id="2-stars" name="rating" value="2" /><label for="2-stars"><i
                                        class="ri-star-s-fill"></i></label>
                                <input type="radio" id="1-star" name="rating" value="1" /><label for="1-star"><i
                                        class="ri-star-s-fill"></i></label>
                            </div>
                            <div class="form-group">
                                <textarea name="comment" rows="4" placeholder="Share your thoughts on this album..."
                                    class="form__input" required></textarea>
                            </div>
                            <button type="submit" class="button">Submit Review</button>
                        </form>
                    </div>
                @endauth

                {{-- Tampilkan pesan untuk tamu agar login --}}
                @guest
                    <div class="review-login-prompt">
                        <p><a href="{{ route('login') }}">Log in</a> to leave a review.</p>
                    </div>
                @endguest

                <div class="reviews-list">
                    @if ($vinyl->reviews->count() > 0)
                        @foreach ($vinyl->reviews as $review)
                            <div class="review-card">
                                <div class="review-card__header">
                                    <span class="review-card__author">{{ $review->user->name }}</span>
                                    <span class="review-card__date">{{ $review->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="review-card__rating">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i class="ri-star-s-fill {{ $i < $review->rating ? 'is-active' : '' }}"></i>
                                    @endfor
                                </div>
                                <p class="review-card__comment">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    @else
                        <p>No reviews yet. Be the first to share your thoughts!</p>
                    @endif
                </div>
            </div>
        </section>
    </main>
@endsection