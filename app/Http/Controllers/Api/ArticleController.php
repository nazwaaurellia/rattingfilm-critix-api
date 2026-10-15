<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\JsonResponse;

class ArticleController extends Controller
{
    /** GET /api/articles  (halaman Journal & Home) */
    public function index(): JsonResponse
    {
        return response()->json(Article::orderBy('id')->get()->map(fn ($a) => $this->toApi($a)));
    }

    /** GET /api/articles/{article}  (halaman Article Detail) */
    public function show(Article $article): JsonResponse
    {
        return response()->json($this->toApi($article));
    }

    private function toApi(Article $a): array
    {
        return [
            'id' => $a->id,
            'title' => $a->title,
            'category' => $a->category,
            'description' => $a->description,
            'read_time' => $a->read_time,
            'image_url' => $a->image_url,
            'content' => $a->content,
        ];
    }
}
