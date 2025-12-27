<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class TMDBService
{
    protected $apiKey;
    protected $baseUrl;
    protected $imageUrl;

    public function __construct()
    {
        $this->apiKey = config('tmdb.api_key');
        $this->baseUrl = config('tmdb.base_url');
        $this->imageUrl = config('tmdb.image_url');
    }

    /**
     * Make a request to TMDB API using file_get_contents (sans problèmes SSL)
     */
    protected function makeRequest($endpoint, $params = [])
    {
        $defaultParams = [
            'language' => config('tmdb.default_language', 'fr-FR'),
            'page' => 1,
            'api_key' => $this->apiKey,
        ];

        $allParams = array_merge($defaultParams, $params);

        $queryString = http_build_query($allParams);
        $url = $this->baseUrl . $endpoint . '?' . $queryString;

        // Configuration pour contourner les problèmes SSL
        $contextOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
            'http' => [
                'header' => "Accept: application/json\r\n",
                'timeout' => 30
            ]
        ];

        $context = stream_context_create($contextOptions);

        try {
            $response = file_get_contents($url, false, $context);

            if ($response === false) {
                throw new \Exception("Impossible de récupérer les données de l'API TMDB");
            }

            return json_decode($response, true);

        } catch (\Exception $e) {
            \Log::error('TMDB API Error', [
                'endpoint' => $endpoint,
                'url' => $url,
                'error' => $e->getMessage()
            ]);

            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get cached data or make fresh request
     */
    protected function getCachedOrFresh($cacheKey, $callback, $duration = 3600)
    {
        if (config('app.debug') === false) {
            return Cache::remember($cacheKey, $duration, $callback);
        }

        return $callback();
    }

    /**
     * Build complete image URL
     */
    public function getImageUrl($path, $size = 'original', $type = 'poster')
    {
        if (!$path) {
            return 'https://via.placeholder.com/300x450?text=No+Image';
        }

        $sizes = config("tmdb.{$type}_sizes");
        $sizeKey = $sizes[$size] ?? $sizes['original'];

        return $this->imageUrl . '/' . $sizeKey . $path;
    }

    /**
     * MOVIES - Récupérer les films populaires
     */
    public function getPopularMovies($page = 1)
    {
        $cacheKey = "tmdb.movies.popular.page{$page}";

        return $this->getCachedOrFresh($cacheKey, function() use ($page) {
            return $this->makeRequest('/movie/popular', ['page' => $page]);
        });
    }

    /**
     * MOVIES - Récupérer les films mieux notés
     */
    public function getTopRatedMovies($page = 1)
    {
        $cacheKey = "tmdb.movies.top_rated.page{$page}";

        return $this->getCachedOrFresh($cacheKey, function() use ($page) {
            return $this->makeRequest('/movie/top_rated', ['page' => $page]);
        });
    }

    /**
     * MOVIES - Récupérer les films à l'affiche
     */
    public function getNowPlayingMovies($page = 1)
    {
        $cacheKey = "tmdb.movies.now_playing.page{$page}";

        return $this->getCachedOrFresh($cacheKey, function() use ($page) {
            return $this->makeRequest('/movie/now_playing', ['page' => $page]);
        });
    }

    /**
     * MOVIES - Récupérer les films à venir
     */
    public function getUpcomingMovies($page = 1)
    {
        $cacheKey = "tmdb.movies.upcoming.page{$page}";

        return $this->getCachedOrFresh($cacheKey, function() use ($page) {
            return $this->makeRequest('/movie/upcoming', ['page' => $page]);
        });
    }

    /**
     * MOVIES - Récupérer les détails d'un film
     */
    public function getMovieDetails($movieId)
    {
        $cacheKey = "tmdb.movie.{$movieId}.details";

        return $this->getCachedOrFresh($cacheKey, function() use ($movieId) {
            return $this->makeRequest("/movie/{$movieId}", [
                'append_to_response' => 'videos,credits,similar'
            ]);
        });
    }

    /**
     * MOVIES - Récupérer les films par genre
     */
    public function getMoviesByGenre($genreId, $page = 1)
    {
        $cacheKey = "tmdb.movies.genre.{$genreId}.page{$page}";

        return $this->getCachedOrFresh($cacheKey, function() use ($genreId, $page) {
            return $this->makeRequest('/discover/movie', [
                'with_genres' => $genreId,
                'page' => $page,
                'sort_by' => 'popularity.desc'
            ]);
        });
    }

    /**
     * SEARCH - Rechercher des films
     */
    public function searchMovies($query, $page = 1)
    {
        $cacheKey = "tmdb.search.movies." . md5($query . $page);

        return $this->getCachedOrFresh($cacheKey, function() use ($query, $page) {
            return $this->makeRequest('/search/movie', [
                'query' => $query,
                'page' => $page
            ]);
        });
    }

    /**
     * SEARCH - Recherche multi (films, séries, personnes)
     */
    public function multiSearch($query, $page = 1)
    {
        $cacheKey = "tmdb.search.multi." . md5($query . $page);

        return $this->getCachedOrFresh($cacheKey, function() use ($query, $page) {
            return $this->makeRequest('/search/multi', [
                'query' => $query,
                'page' => $page
            ]);
        });
    }

    /**
     * GENRES - Récupérer les genres de films
     */
    public function getMovieGenres()
    {
        $cacheKey = "tmdb.genres.movies";

        $data = $this->getCachedOrFresh($cacheKey, function() {
            return $this->makeRequest('/genre/movie/list');
        }, 86400);

        return $data['genres'] ?? [];
    }

    /**
     * TV - Récupérer les séries populaires
     */
    public function getPopularTvShows($page = 1)
    {
        $cacheKey = "tmdb.tv.popular.page{$page}";

        return $this->getCachedOrFresh($cacheKey, function() use ($page) {
            return $this->makeRequest('/tv/popular', ['page' => $page]);
        });
    }

    /**
     * TV - Récupérer les séries mieux notées
     */
    public function getTopRatedTvShows($page = 1)
    {
        $cacheKey = "tmdb.tv.top_rated.page{$page}";

        return $this->getCachedOrFresh($cacheKey, function() use ($page) {
            return $this->makeRequest('/tv/top_rated', ['page' => $page]);
        });
    }

    /**
     * TV - Récupérer les détails d'une série
     */
    public function getTvShowDetails($tvId)
    {
        $cacheKey = "tmdb.tv.{$tvId}.details";

        return $this->getCachedOrFresh($cacheKey, function() use ($tvId) {
            return $this->makeRequest("/tv/{$tvId}", [
                'append_to_response' => 'videos,credits,similar'
            ]);
        });
    }

    /**
     * GENRES - Récupérer les genres de séries
     */
    public function getTvGenres()
    {
        $cacheKey = "tmdb.genres.tv";

        $data = $this->getCachedOrFresh($cacheKey, function() {
            return $this->makeRequest('/genre/tv/list');
        }, 86400);

        return $data['genres'] ?? [];
    }

    /**
     * Helper methods
     */

    public function getPosterUrl($path, $size = 'medium')
    {
        return $this->getImageUrl($path, $size, 'poster');
    }

    public function getBackdropUrl($path, $size = 'medium')
    {
        return $this->getImageUrl($path, $size, 'backdrop');
    }

    /**
     * TEST - Vérifier la connexion
     */
    public function testConnection()
    {
        $result = $this->makeRequest('/movie/popular', ['page' => 1, 'language' => 'fr-FR']);
        return !isset($result['error']) && isset($result['results']);
    }
}
