<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TvShow extends Model
{
    use HasFactory;

    protected $fillable = [
        'tmdb_id',
        'name',
        'original_name',
        'overview',
        'poster_path',
        'backdrop_path',
        'first_air_date',
        'last_air_date',
        'number_of_seasons',
        'number_of_episodes',
        'vote_average',
        'vote_count',
        'popularity',
        'genres',
        'seasons',
        'status',
        'type',
        'is_featured',
        'is_trending',
        'last_synced_at',
    ];

    protected $casts = [
        'first_air_date' => 'date',
        'last_air_date' => 'date',
        'vote_average' => 'float',
        'vote_count' => 'integer',
        'popularity' => 'float',
        'genres' => 'array',
        'seasons' => 'array',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    /**
     * Get the full poster URL
     */
    public function getPosterUrlAttribute()
    {
        if ($this->poster_path) {
            return 'https://image.tmdb.org/t/p/w500' . $this->poster_path;
        }
        return 'https://via.placeholder.com/500x750?text=No+Poster';
    }

    /**
     * Get the full backdrop URL
     */
    public function getBackdropUrlAttribute()
    {
        if ($this->backdrop_path) {
            return 'https://image.tmdb.org/t/p/w1280' . $this->backdrop_path;
        }
        return 'https://via.placeholder.com/1280x720?text=No+Backdrop';
    }

    /**
     * Get formatted air dates
     */
    public function getAirDatesAttribute()
    {
        if ($this->first_air_date && $this->last_air_date) {
            return $this->first_air_date->format('Y') . ' - ' . $this->last_air_date->format('Y');
        } elseif ($this->first_air_date) {
            return $this->first_air_date->format('Y') . ' - Present';
        }
        return 'N/A';
    }

    /**
     * Scope for featured TV shows
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for trending TV shows
     */
    public function scopeTrending($query)
    {
        return $query->where('is_trending', true);
    }

    /**
     * Scope for recent TV shows
     */
    public function scopeRecent($query, $limit = 10)
    {
        return $query->whereNotNull('first_air_date')
                    ->orderBy('first_air_date', 'desc')
                    ->limit($limit);
    }

    /**
     * Scope for popular TV shows
     */
    public function scopePopular($query, $limit = 20)
    {
        return $query->orderBy('popularity', 'desc')
                    ->limit($limit);
    }

    /**
     * Check if TV show needs sync
     */
    public function needsSync($hours = 24)
    {
        if (!$this->last_synced_at) {
            return true;
        }

        return $this->last_synced_at->diffInHours(now()) > $hours;
    }
}
