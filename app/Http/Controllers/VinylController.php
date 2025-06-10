<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vinyl; // Jangan lupa import model Vinyl

class VinylController extends Controller
{
    /**
     * Menampilkan semua vinyl di halaman utama/landing page.
     */
    public function index()
    {
        $vinyls = Vinyl::latest()->get(); // Mengambil data vinyl terbaru
        return view('landingpage', compact('vinyls'));
    }

    /**
     * Menampilkan detail satu vinyl.
     * (Ini akan kita gunakan di Langkah 3)
     */
    public function show($id)
    {
        $vinyl = Vinyl::findOrFail($id);
        return view('vinyl.show', compact('vinyl')); // Arahkan ke view detail
    }
}