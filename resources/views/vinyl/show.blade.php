@extends('layouts.app') {{-- Asumsi Anda punya layout utama bernama app.blade.php --}}

@section('title', $vinyl->title . ' - ' . $vinyl->artist) {{-- Judul halaman dinamis --}}

@section('content')
<main class="main">
    <section class="detail-page section container">
        <div class="detail-page__container grid">
            
            {{-- KOLOM KIRI: HANYA GAMBAR --}}
            <div class="detail__image-column">
                <img src="{{ asset('uploads/' . $vinyl->coverImage) }}" alt="Cover of {{ $vinyl->title }}">
            </div>

            {{-- KOLOM KANAN: SEMUA INFORMASI --}}
            <div class="detail__info-column">

                {{-- KITA BUAT SUB-GRID BARU DI SINI --}}
                <div class="detail__primary-info-grid">
                    {{-- Sub-Kolom Kiri untuk Teks --}}
                    <div class="detail__primary-text">
                        <h1 class="detail__title">{{ $vinyl->title }}</h1>
                        <h2 class="detail__artist">by {{ $vinyl->artist }}</h2>
                        <div class="detail__price">
                            <span>Rp {{ number_format($vinyl->price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Sub-Kolom Kanan untuk Aksi --}}
                    <div class="detail__primary-actions">
                        
                        <div class="detail__actions">
                            <div class="quantity-selector">
                                <label for="quantity">Qty:</label>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $vinyl->stockQuantity }}">
                            </div>
                            <form action="#" method="POST">
                                @csrf
                                <button type="submit" class="button detail__button" {{ $vinyl->stockQuantity <= 0 ? 'disabled' : '' }}>
                                    <i class="ri-shopping-cart-line"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                        <div class="detail__stock">
                            @if($vinyl->stockQuantity > 0)
                                <span class="in-stock"><i class="ri-checkbox-circle-line"></i> In Stock ({{ $vinyl->stockQuantity }} available)</span>
                            @else
                                <span class="out-of-stock"><i class="ri-close-circle-line"></i> Out of Stock</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                {{-- Meta Info (Genre, dll) tetap di bawah sub-grid --}}
                {{-- Deskripsi Album --}}
                <div class="detail__description">
                    <h3>About this Album</h3>
                    <p>{{ $vinyl->description }}</p>
                    <p><strong>Genre:</strong> {{ $vinyl->genre }}</p>
                    <p><strong>Release Year:</strong> {{ $vinyl->releaseYear }}</p>
                    <p><strong>Label:</strong> {{ $vinyl->label }}</p>
                </div>

                {{-- Tracklist --}}
                <div class="detail__tracklist">
                    <h3>Tracklist</h3>
                    <p>{!! nl2br(e($vinyl->trackList)) !!}</p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection