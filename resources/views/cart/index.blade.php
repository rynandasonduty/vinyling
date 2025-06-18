@extends('layouts.theme')

@section('title', 'Your Shopping Cart - Vinyling')

@section('content')
    <main class="main">
        <section class="cart-page section container">
            <h1 class="section__title">Your Cart</h1>

            @if(session('success'))
                <div class="alert alert-success"
                    style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: .5rem; margin-bottom: 2rem;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($cart && $cart->items->count() > 0)
                <div class="cart__container grid">
                    <div class="cart__items">
                        @php $subtotal = 0; @endphp
                        @foreach ($cart->items as $item)
                            <div class="cart-item">
                                <img src="{{ asset('uploads/' . $item->vinyl->coverImage) }}" alt="{{ $item->vinyl->title }}"
                                    class="cart-item__img">
                                <div class="cart-item__details">
                                    <h3 class="cart-item__title">{{ $item->vinyl->title }}</h3>
                                    <p class="cart-item__artist">{{ $item->vinyl->artist }}</p>
                                    <span class="cart-item__price">$ {{ number_format($item->vinyl->price) }}</span>
                                </div>
                                <div class="cart-item__actions">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="cart-item__form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                            max="{{ $item->vinyl->stockQuantity }}">
                                        <button type="submit" class="button--link">Update</button>
                                    </form>
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="cart-item__form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button--link-danger"><i
                                                class="ri-delete-bin-line"></i></button>
                                    </form>
                                </div>
                                <div class="cart-item__subtotal">
                                    @php
                                        $itemSubtotal = $item->vinyl->price * $item->quantity;
                                        $subtotal += $itemSubtotal;
                                    @endphp
                                    $ {{ number_format($itemSubtotal) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="cart__summary">
                        <h2>Order Summary</h2>
                        <div class="summary-line">
                            <span>Subtotal</span>
                            <span>$ {{ number_format($subtotal) }}</span>
                        </div>
                        <div class="summary-line total">
                            <span>Total</span>
                            <span>$ {{ number_format($subtotal) }}</span>
                        </div>

                        {{-- Form Checkout akan mengarah ke langkah berikutnya --}}
                        <form action="{{ route('checkout.store') }}" method="POST" style="margin-top: 2rem;">
                            @csrf
                            <button type="submit" class="button" style="width: 100%; text-align:center;">
                                Proceed to Checkout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="cart-empty">
                    <h2>Your cart is empty.</h2>
                    <p>Looks like you haven't added anything to your cart yet.</p>
                    <a href="{{ route('home') }}#new" class="button">Continue Shopping</a>
                </div>
            @endif
        </section>
    </main>
@endsection