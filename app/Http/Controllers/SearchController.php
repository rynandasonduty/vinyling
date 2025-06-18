<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vinyl; 

class SearchController extends Controller
{
    public function handle(Request $request)
    {
        $query = $request->input('query');

        $results = Vinyl::where('title', 'LIKE', "%{$query}%")
                        ->orWhere('artist', 'LIKE', "%{$query}%")
                        ->get();

        return view('search.results', compact('results', 'query'));
    }
}
