<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $guarded = [];

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Muat genre + rata-rata rating + jumlah review. */
    public function scopeWithStats(Builder $query): Builder
    {
        return $query->with('genres')->withAvg('reviews', 'rating')->withCount('reviews');
    }

    /** Bentuk JSON yang dikirim ke front end (sama dengan class Movie di Flutter). */
    public function toApi(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'year' => $this->year,
            'genres' => $this->genres->pluck('name')->values(),
            'duration_minutes' => $this->duration_minutes,
            'rating' => round((float) ($this->reviews_avg_rating ?? 0), 1),
            'review_count' => (int) ($this->reviews_count ?? 0),
            'synopsis' => $this->synopsis,
            'poster_url' => $this->poster_url,
        ];
    }
}
