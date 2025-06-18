<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vinyl;

class VinylController extends Controller
{
    /**
     * Menampilkan daftar produk dengan filter dan sorting.
     */
    public function index(Request $request)
    {
        // Mulai query dasar
        $query = Vinyl::query();

        // 1. Logika untuk Filter berdasarkan Genre
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        // 2. Logika untuk Mengurutkan (Sorting)
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('title', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('title', 'desc');
                    break;
                default:
                    $query->latest(); // Default: urutkan dari yang terbaru
            }
        } else {
            $query->latest(); // Default jika tidak ada pilihan sort
        }

        // Ambil semua genre unik dari database untuk ditampilkan di dropdown filter
        $genres = Vinyl::select('genre')->distinct()->orderBy('genre')->pluck('genre');

        // Eksekusi query dengan pagination
        $vinyls = $query->paginate(12)->appends($request->query());

        // Kirim data ke view
        return view('landingpage', [
            'vinyls' => $vinyls,
            'genres' => $genres,
            'selectedGenre' => $request->genre, // Untuk mengingat pilihan filter
            'selectedSort' => $request->sort,   // Untuk mengingat pilihan sort
        ]);
    }

    /**
     * Menampilkan detail satu produk.
     */
    public function show($id)
    {
        $vinyl = Vinyl::with(['reviews.user'])->findOrFail($id);
        return view('vinyl.show', compact('vinyl'));
    }
}