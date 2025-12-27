<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Movie extends Model
{
    /**
     * Les attributs qui doivent être castés.
     *
     * @var array
     */
    protected $casts = [
        'last_synced_at' => 'datetime',
        'release_date' => 'date',
        'genres' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Vérifier si le film a une vidéo (version sécurisée)
     */
    public function hasVideo(): bool
    {
        try {
            // Vérification directe pour éviter les problèmes de relation
            return \App\Models\Video::where('videoable_id', $this->id)
                        ->where('videoable_type', self::class)
                        ->exists();
        } catch (\Exception $e) {
            Log::error('Error in hasVideo for movie ' . $this->id . ': ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Relation polymorphique avec les vidéos
     */
    public function video()
    {
        return $this->morphOne(\App\Models\Video::class, 'videoable');
    }

    /**
     * Getter pour l'URL de la vidéo (version sécurisée)
     */
    public function getVideoUrlAttribute(): ?string
    {
        try {
            $video = \App\Models\Video::where('videoable_id', $this->id)
                         ->where('videoable_type', self::class)
                         ->first();

            return $video ? $video->url : null;
        } catch (\Exception $e) {
            Log::error('Error getting video URL for movie ' . $this->id . ': ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Relation avec les liens de streaming
     */
    public function streamingLinks()
    {
        return $this->hasMany(\App\Models\StreamingLink::class);
    }

    /**
     * Obtenir les attributs dynamiques pour les URLs d'images
     */
    public function getPosterUrlAttribute(): ?string
    {
        if (!$this->poster_path) {
            return null;
        }

        try {
            $tmdb = app(\App\Services\TMDBService::class);
            return $tmdb->getImageUrl($this->poster_path, 'medium', 'poster');
        } catch (\Exception $e) {
            Log::error('Error getting poster URL for movie ' . $this->id . ': ' . $e->getMessage());
            return null;
        }
    }

    public function getBackdropUrlAttribute(): ?string
    {
        if (!$this->backdrop_path) {
            return null;
        }

        try {
            $tmdb = app(\App\Services\TMDBService::class);
            return $tmdb->getImageUrl($this->backdrop_path, 'medium', 'backdrop');
        } catch (\Exception $e) {
            Log::error('Error getting backdrop URL for movie ' . $this->id . ': ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Vérifier si le film a besoin d'être synchronisé
     */
    public function needsSync(): bool
    {
        if (!$this->last_synced_at) {
            return true;
        }

        // Vérifier si c'est déjà un objet Carbon, sinon le convertir
        $lastSynced = $this->last_synced_at;

        if (!$lastSynced instanceof \Carbon\Carbon) {
            try {
                $lastSynced = \Carbon\Carbon::parse($lastSynced);
            } catch (\Exception $e) {
                Log::error('Error parsing last_synced_at for movie ' . $this->id . ': ' . $e->getMessage());
                return true; // En cas d'erreur, on considère qu'il faut synchroniser
            }
        }

        return $lastSynced->diffInDays(now()) > 7;
    }

    /**
     * Obtenir les films similaires
     */
    public function relatedMovies($limit = 6)
    {
        try {
            if (empty($this->genres)) {
                return collect();
            }

            return Movie::where('id', '!=', $this->id)
                ->where(function($query) {
                    $genres = (array) $this->genres;
                    foreach ($genres as $genre) {
                        $query->orWhereJsonContains('genres', $genre);
                    }
                })
                ->limit($limit)
                ->get();
        } catch (\Exception $e) {
            Log::error('Error getting related movies: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Récupérer les liens Telegram pour ce film (renommé pour éviter confusion avec accesseur)
     */
    public function fetchTelegramLinks($limit = 3): array
    {
        try {
            if (!class_exists(\App\Services\TelegramFilmBotService::class)) {
                return [];
            }

            $telegramService = app(\App\Services\TelegramFilmBotService::class);

            if (!method_exists($telegramService, 'searchMovieOnTelegram')) {
                return [];
            }

            $year = $this->release_date ? date('Y', strtotime($this->release_date)) : null;

            $links = $telegramService->searchMovieOnTelegram(
                $this->title,
                $this->original_title,
                $year,
                $limit
            );

            return is_array($links) ? $links : [];

        } catch (\Exception $e) {
            Log::error('Telegram links error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Vérifier si le film est disponible sur Telegram
     */
    public function hasTelegramLinks(): bool
    {
        try {
            return !empty($this->fetchTelegramLinks(1));
        } catch (\Exception $e) {
            Log::error('Error checking Telegram links: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Accesseur pour le meilleur lien Telegram
     */
    public function getBestTelegramLinkAttribute()
    {
        try {
            $links = $this->fetchTelegramLinks(5);

            if (empty($links) || !is_array($links)) {
                return null;
            }

            // Prioriser les liens par qualité
            usort($links, function ($a, $b) {
                $qualityOrder = ['4K' => 5, '1080p' => 4, '720p' => 3, 'HD' => 2, 'SD' => 1];

                $qualityA = $qualityOrder[$a['quality'] ?? ''] ?? 0;
                $qualityB = $qualityOrder[$b['quality'] ?? ''] ?? 0;

                // Si même qualité, prioriser le plus récent
                if ($qualityA == $qualityB) {
                    $dateA = strtotime($a['date'] ?? '2000-01-01');
                    $dateB = strtotime($b['date'] ?? '2000-01-01');
                    return $dateB - $dateA;
                }

                return $qualityB - $qualityA;
            });

            return $links[0] ?? null;
        } catch (\Exception $e) {
            Log::error('Error getting best Telegram link: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Récupérer les canaux Telegram
     */
    public function fetchTelegramChannels(): array
    {
        try {
            $links = $this->fetchTelegramLinks(10);

            if (empty($links) || !is_array($links)) {
                return [];
            }

            $channels = [];

            foreach ($links as $link) {
                if (isset($link['channel']) && !empty($link['channel'])) {
                    $channel = $link['channel'];

                    if (!in_array($channel, $channels)) {
                        $channels[] = $channel;
                    }
                }
            }

            return array_slice($channels, 0, 5);
        } catch (\Exception $e) {
            Log::error('Error getting Telegram channels: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Accesseur pour les liens Telegram (alias pour compatibilité)
     */
    public function getTelegramLinksAttribute()
    {
        return $this->fetchTelegramLinks();
    }

    /**
     * Méthode magique pour les attributs dynamiques
     */
    public function __get($key)
    {
        // Gérer les attributs personnalisés
        if ($key === 'video_url') {
            return $this->getVideoUrlAttribute();
        }

        if ($key === 'poster_url') {
            return $this->getPosterUrlAttribute();
        }

        if ($key === 'backdrop_url') {
            return $this->getBackdropUrlAttribute();
        }

        if ($key === 'telegram_links') {
            return $this->fetchTelegramLinks();
        }

        return parent::__get($key);
    }

    public function __isset($key)
    {
        if (in_array($key, ['video_url', 'poster_url', 'backdrop_url', 'telegram_links', 'best_telegram_link'])) {
            return true;
        }

        return parent::__isset($key);
    }
}
