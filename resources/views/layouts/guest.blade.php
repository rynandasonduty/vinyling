<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Vinyling') }}</title>

    {{-- PENAMBAHAN: Aset Tema Kustom Anda --}}
    <link rel="shortcut icon" href="{{ asset('Front/assets/img/disc-line.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">
    <link rel="stylesheet" href="{{ asset('Front/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Front/assets/css/styles.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    {{-- PENAMBAHAN: Navigasi Master --}}
    @include('layouts.partials._main-nav')

    {{-- PENAMBAHAN: Wrapper <main> dari tema --}}
        <main class="main">
            {{-- Menggunakan struktur asli dari Breeze, tapi di dalam main-wrapper kita --}}
            <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
                {{-- Logo asli Breeze bisa kita sembunyikan atau biarkan --}}
                <div>
                    <a href="/">
                        <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                    </a>
                </div>

                <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                    {{-- $slot adalah tempat di mana form login/register/dll akan muncul --}}
                    {{ $slot }}
                </div>
            </div>
        </main>

        {{-- PENAMBAHAN: Footer --}}
        @include('layouts.partials._footer')

        {{-- Tombol Scroll-to-Top --}}
        <a href="#" class="scrollup" id="scroll-up"><i class="ri-arrow-up-line"></i></a>

        {{-- PENAMBAHAN: Scripts Tema --}}
        <script src="{{ asset('Front/assets/js/scrollreveal.min.js') }}"></script>
        <script src="{{ asset('Front/assets/js/swiper-bundle.min.js') }}"></script>
        <script src="{{ asset('Front/assets/js/main.js') }}"></script>
</body>

</html>