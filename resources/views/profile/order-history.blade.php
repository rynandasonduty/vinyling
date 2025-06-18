@extends('layouts.theme')

@section('title', 'Riwayat Pesanan - Vinyling')

@section('content')
    <main class="main">
        <section class="profile-page section container">
            <h1 class="section__title">Riwayat Pesanan Saya</h1>
            <p class="section__subtitle" style="text-align: center; margin-bottom: 4rem;">
                Berikut adalah daftar semua pembelian yang pernah Anda lakukan.
            </p>

            <div class="orders-container">
                @if($orders->count() > 0)
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td data-label="Order Number">{{ $order->order_number }}</td>
                                    <td data-label="Tanggal">{{ $order->created_at->format('d M Y') }}</td>
                                    <td data-label="Total">$ {{ number_format($order->total_amount) }}</td>
                                    <td data-label="Status"><span
                                            class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td data-label="Aksi">
                                        <a href="{{ route('invoice.show', $order) }}" class="button button--small">Lihat Invoice</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Link Pagination --}}
                    <div class="pagination__container" style="margin-top: 3rem;">
                        {{ $orders->links() }}
                    </div>

                @else
                    <div class="cart-empty">
                        <h2>Belum Ada Pesanan</h2>
                        <p>Anda belum melakukan pembelian apapun. Mari temukan musik yang hebat!</p>
                        <a href="{{ route('home') }}#new" class="button">Mulai Berbelanja</a>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection