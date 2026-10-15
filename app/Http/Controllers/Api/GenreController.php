<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\JsonResponse;

class GenreController extends Controller
{
    /** GET /api/genres  (halaman Genres) */
    public function index(): JsonResponse
    {
        return response()->json(
            Genre::withCount('movies')->orderBy('name')->get()
                ->map(fn ($g) => [
                    'id' => $g->id,
                    'name' => $g->name,
                    'movies_count' => $g->movies_count,
                ])
        );
    }

    /** GET /api/genres/{genre}/movies  (halaman Genre Movies) */
    public function movies(Genre $genre): JsonResponse
    {
        $movies = $genre->movies()->withStats()->orderBy('title')->get()
            ->map(fn ($m) => $m->toApi());

        return response()->json(['genre' => $genre->name, 'movies' => $movies]);
    }
}
