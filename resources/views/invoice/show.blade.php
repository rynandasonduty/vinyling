@extends('layouts.theme')

@section('title', 'Invoice ' . $order->order_number)

@section('content')
    <main class="main">
        <section class="invoice-page section container">
            <div class="invoice-box">
                @if(session('success'))
                    <div class="alert alert-success"
                        style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: .5rem; margin-bottom: 2rem;">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="invoice-header">
                    <h2>Invoice</h2>
                    <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                    <p><strong>Date:</strong> {{ $order->created_at->format('d F Y') }}</p>
                </div>
                <div class="invoice-body">
                    <h3>Items Ordered</h3>
                    <table class="invoice-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->title }}<br><small>{{ $item->artist }}</small></td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>$ {{ number_format($item->price) }}</td>
                                    <td>$ {{ number_format($item->price * $item->quantity) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="invoice-footer">
                    <p><strong>Total Amount:</strong> <span>$ {{ number_format($order->total_amount) }}</span></p>
                    <p>Thank you for your purchase!</p>
                </div>
                <div class="invoice-actions">
                    <a href="{{ route('home') }}" class="button">Back to Home</a>
                    <button onclick="window.print()" class="button button--alt">Print Invoice</button>
                </div>
            </div>
        </section>
    </main>
@endsection