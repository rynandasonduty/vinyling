<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vinyl;

class ReviewController extends Controller
{
    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request, Vinyl $vinyl)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        // updateOrCreate akan membuat review baru atau mengupdate jika sudah ada
        $vinyl->reviews()->updateOrCreate(
            [
                'user_id' => auth()->id(), // Kunci untuk mencari
            ],
            [
                'rating' => $request->rating, // Data yang akan diisi/diupdate
                'comment' => $request->comment,
            ]
        );

        return back()->with('success', 'Thank you! Your review has been submitted.');
    }
}

