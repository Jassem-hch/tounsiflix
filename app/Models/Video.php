<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Video extends Model
{
    protected $fillable = [
        'title',
        'description',
        'url',
        'trailer_url',
        'thumbnail',
        'duration',
        'quality',
        'videoable_id',
        'videoable_type',
        'is_active',
        'views_count',
        'last_played_at',
    ];

    protected $casts = [
        'duration' => 'integer',
        'is_active' => 'boolean',
        'views_count' => 'integer',
        'last_played_at' => 'datetime',
    ];

    /**
     * Relation polymorphique
     */
    public function videoable()
    {
        return $this->morphTo();
    }

    /**
     * Incrémenter le compteur de vues
     */
    public function incrementViews(): void
    {
        $this->increment('views_count');
        $this->last_played_at = now();
        $this->save();
    }

    /**
     * Get embed URL for iframe
     */
    public function getEmbedUrlAttribute(): string
    {
        // YouTube
        if (Str::contains($this->url, ['youtube.com', 'youtu.be'])) {
            return $this->convertToEmbedUrl($this->url);
        }

        // Vimeo
        if (Str::contains($this->url, 'vimeo.com')) {
            return $this->convertToEmbedUrl($this->url);
        }

        // Pour les vidéos locales
        return $this->url;
    }

    /**
     * Convert video URL to embed URL
     */
    private function convertToEmbedUrl(string $url): string
    {
        // YouTube
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        // Vimeo
        if (preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
            return 'https://player.vimeo.com/video/' . $matches[1];
        }

        return $url;
    }

    /**
     * Vérifier si c'est une URL YouTube
     */
    public function isYouTube(): bool
    {
        return Str::contains($this->url, ['youtube.com', 'youtu.be']);
    }

    /**
     * Vérifier si c'est une URL Vimeo
     */
    public function isVimeo(): bool
    {
        return Str::contains($this->url, 'vimeo.com');
    }

    /**
     * Vérifier si c'est une vidéo locale
     */
    public function isLocal(): bool
    {
        return !$this->isYouTube() && !$this->isVimeo();
    }
}
