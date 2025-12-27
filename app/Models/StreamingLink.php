<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StreamingLink extends Model
{
    protected $table = 'streaming_links';

    protected $fillable = [
        'movie_id',
        'tv_show_id',
        'platform',
        'url',
        'type',
        'quality',
        'is_free',
        'language',
        'metadata',
        'last_checked'
    ];

    protected $casts = [
        'is_free' => 'boolean',
        'last_checked' => 'datetime',
        'metadata' => 'array'
    ];

    /**
     * Relation avec le film
     */
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    /**
     * Relation avec la série TV
     */
    public function tvShow(): BelongsTo
    {
        return $this->belongsTo(TvShow::class);
    }

    /**
     * Scope pour les liens gratuits
     */
    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    /**
     * Scope pour une plateforme spécifique
     */
    public function scopePlatform($query, $platform)
    {
        return $query->where('platform', $platform);
    }

    /**
     * Vérifie si le lien est valide (moins de 7 jours)
     */
    public function isValid()
    {
        if (!$this->last_checked) {
            return false;
        }
        return $this->last_checked->diffInDays(now()) < 7;
    }
}
