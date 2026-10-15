<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tags' => 'array',
        'rating' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    /**
     * Bentuk JSON untuk front end. Nama pengguna disamarkan kalau
     * profilnya private (sesuai pengaturan Privacy di aplikasi).
     */
    public function toApi(?int $viewerId = null): array
    {
        $isOwn = $viewerId !== null && $this->user_id === $viewerId;

        if ($this->user->private_profile) {
            $username = $isOwn ? 'Private user (you)' : 'Private user';
        } else {
            $username = '@' . $this->user->username;
        }

        return [
            'id' => $this->id,
            'username' => $username,
            'movie_id' => $this->movie_id,
            'movie_title' => $this->movie->title,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'tags' => $this->tags ?? [],
            'is_own' => $isOwn,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
