<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Vinyling'))</title>

    {{-- Aset Tema Kustom --}}
    <link rel="shortcut icon" href="{{ asset('Front/assets/img/disc-line.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">
    <link rel="stylesheet" href="{{ asset('Front/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Front/assets/css/styles.css') }}">

    {{-- Vite diperlukan untuk fungsi dropdown navigasi --}}
    @vite(['resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    {{-- Memuat Navigasi Master --}}
    @include('layouts.partials._main-nav')

    {{-- Pop-up untuk Search dan Login (dibuat global) --}}
    <div class="search" id="search-content">
        <form action="{{ route('search') }}" method="GET" class="search__form">
            <i class="ri-search-line search__icon"></i>
            <input type="search" name="query" placeholder="Search for artists or titles..." class="search__input"
                required>
        </form>
        <i class="ri-close-line search__close" id="search-close"></i>
    </div>

    <div class="login grid" id="login-content">
        <i class="ri-close-line login__close" id="login-close"></i>
        <div class="navbarmenu">
            {{-- Bagian ini mungkin sudah tidak relevan karena login/register sudah ada di navbar utama --}}
            {{-- Namun, kita biarkan jika ada fungsi JS yang bergantung padanya --}}
        </div>
    </div>

    {{-- Tempat di mana konten dari setiap halaman akan disuntikkan --}}
    @yield('content')

    {{-- Memuat Footer dari file partial --}}
    @include('layouts.partials._footer')

    {{-- Tombol Scroll-to-Top --}}
    <a href="#" class="scrollup" id="scroll-up"><i class="ri-arrow-up-line"></i></a>

    {{-- Aset JavaScript dari Tema Kustom --}}
    <script src="{{ asset('Front/assets/js/scrollreveal.min.js') }}"></script>
    <script src="{{ asset('Front/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('Front/assets/js/main.js') }}"></script>
</body>

</html>