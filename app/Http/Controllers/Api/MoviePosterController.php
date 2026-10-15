<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;

class MoviePosterController extends Controller
{
    public function store(Request $request, Movie $movie)
    {
        $request->validate([
            'poster' => 'required|image|max:2048', // maksimal 2 MB
        ]);

        $path = $request->file('poster')->store('posters', 'public');

        $movie->poster_url = asset('storage/' . $path);
        $movie->save();

        return response()->json(['poster_url' => $movie->poster_url]);
    }
}
