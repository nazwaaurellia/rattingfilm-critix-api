<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * GET /api/reviews  (daftar review publik di Home)
     * Query opsional: limit. Review milik user yang menonaktifkan
     * "Show my reviews" tidak ikut ditampilkan.
     */
    public function index(Request $request): JsonResponse
    {
        $viewerId = $request->user('sanctum')?->id;

        $query = Review::with(['user', 'movie'])
            ->whereHas('user', fn ($u) => $u->where('show_reviews', true))
            ->latest();

        if ($limit = (int) $request->query('limit')) {
            $query->limit($limit);
        }

        return response()->json($query->get()->map(fn (Review $r) => $r->toApi($viewerId)));
    }

    /** GET /api/movies/{movie}/reviews  (review di Movie Detail) */
    public function byMovie(Request $request, Movie $movie): JsonResponse
    {
        $viewerId = $request->user('sanctum')?->id;

        $reviews = Review::with(['user', 'movie'])
            ->where('movie_id', $movie->id)
            ->whereHas('user', fn ($u) => $u->where('show_reviews', true))
            ->latest()
            ->get()
            ->map(fn (Review $r) => $r->toApi($viewerId));

        return response()->json($reviews);
    }

    /**
     * POST /api/movies/{movie}/reviews  (halaman Write Review)
     * Kalau user sudah pernah mereview film ini, review lamanya diganti.
     */
    public function store(Request $request, Movie $movie): JsonResponse
    {
        $data = $this->validated($request);
        $user = $request->user();

        $review = Review::updateOrCreate(
            ['user_id' => $user->id, 'movie_id' => $movie->id],
            [
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
                'tags' => $data['tags'] ?? [],
            ]
        );

        return response()->json(
            $review->load(['user', 'movie'])->toApi($user->id),
            $review->wasRecentlyCreated ? 201 : 200
        );
    }

    /** PUT /api/reviews/{review}  (review milik sendiri) */
    public function update(Request $request, Review $review): JsonResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403, 'Not your review.');
        $data = $this->validated($request);

        $review->update([
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'tags' => $data['tags'] ?? [],
        ]);

        return response()->json($review->load(['user', 'movie'])->toApi($request->user()->id));
    }

    /** DELETE /api/reviews/{review}  (review milik sendiri) */
    public function destroy(Request $request, Review $review): JsonResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403, 'Not your review.');
        $review->delete();

        return response()->json(['message' => 'Review deleted.']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'rating' => ['required', 'numeric', 'between:0.5,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:50'],
        ]);
    }
}
