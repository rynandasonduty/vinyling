<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Toko Vinyl</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Katalog Vinyl</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($vinyls as $vinyl)
                <div class="bg-white p-4 rounded shadow">
                    <img src="{{ asset('uploads/' . $vinyl->coverImage) }}" alt="{{ $vinyl->judul }}" class="w-full h-48 object-cover rounded">
                    <h2 class="text-xl font-semibold mt-2">{{ $vinyl->title }}</h2>
                    <p class="text-gray-600">{{ $vinyl->artist }} - {{ $vinyl->genre }}</p>
                    <p class="text-sm text-gray-500">Tahun: {{ $vinyl->releaseYear }}</p>
                    <p class="text-green-600 font-bold mt-1">Rp {{ number_format($vinyl->price, 0, ',', '.') }}</p>
                    <p>{{ asset($vinyl->coverImage) }}</p>
                </div>
            @empty
                <p>Tidak ada data vinyl tersedia.</p>
            @endforelse
        </div>
    </div>
</body>
</html>
