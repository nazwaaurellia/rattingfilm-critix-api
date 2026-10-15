<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * GET /api/movies
     * Query opsional: q (cari judul/genre), genre (nama genre),
     * sort (top | latest | title), limit
     */
    public function index(Request $request): JsonResponse
    {
        $query = Movie::withStats();

        if ($q = trim((string) $request->query('q', ''))) {
            $query->where(function ($w) use ($q) {
                $w->where('title', 'ilike', "%{$q}%")
                  ->orWhereHas('genres', fn ($g) => $g->where('name', 'ilike', "%{$q}%"));
            });
        }

        if ($genre = $request->query('genre')) {
            $query->whereHas('genres', fn ($g) => $g->where('name', $genre));
        }

        match ($request->query('sort')) {
            'top' => $query->orderByDesc('reviews_avg_rating'),
            'latest' => $query->orderByDesc('year'),
            default => $query->orderBy('title'),
        };

        if ($limit = (int) $request->query('limit')) {
            $query->limit($limit);
        }

        return response()->json($query->get()->map(fn ($m) => $m->toApi()));
    }

    /** GET /api/movies/{movie}  (halaman Movie Detail) */
    public function show(Movie $movie): JsonResponse
    {
        $movie = Movie::withStats()->findOrFail($movie->id);

        return response()->json($movie->toApi());
    }

    /** POST /api/movies  (admin) */
    public function store(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);
        $data = $this->validated($request);

        $movie = Movie::create(collect($data)->except('genres')->all());
        $this->syncGenres($movie, $data['genres']);

        return response()->json(Movie::withStats()->find($movie->id)->toApi(), 201);
    }

    /** PUT /api/movies/{movie}  (admin) */
    public function update(Request $request, Movie $movie): JsonResponse
    {
        $this->authorizeAdmin($request);
        $data = $this->validated($request);

        $movie->update(collect($data)->except('genres')->all());
        $this->syncGenres($movie, $data['genres']);

        return response()->json(Movie::withStats()->find($movie->id)->toApi());
    }

    /** DELETE /api/movies/{movie}  (admin) */
    public function destroy(Request $request, Movie $movie): JsonResponse
    {
        $this->authorizeAdmin($request);
        $movie->delete();

        return response()->json(['message' => 'Movie deleted.']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'between:1888,2100'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:1000'],
            'synopsis' => ['required', 'string'],
            'poster_url' => ['nullable', 'url', 'max:500'],
            'genres' => ['required', 'array', 'min:1'],
            'genres.*' => ['string', 'max:50'],
        ]);
    }

    private function syncGenres(Movie $movie, array $names): void
    {
        $ids = collect($names)
            ->map(fn ($n) => Genre::firstOrCreate(['name' => $n])->id)
            ->all();
        $movie->genres()->sync($ids);
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()->is_admin, 403, 'Admin only.');
    }
}
