<?php

return [
    /*
    |--------------------------------------------------------------------------
    | TMDB API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for The Movie Database (TMDB) API.
    | Obtenez vos clés sur : https://www.themoviedb.org/settings/api
    |
    */

    'api_key' => env('TMDB_API_KEY'),

    'access_token' => env('TMDB_ACCESS_TOKEN'),

    'base_url' => env('TMDB_BASE_URL', 'https://api.themoviedb.org/3'),

    'image_url' => env('TMDB_IMAGE_URL', 'https://image.tmdb.org/t/p'),

    /*
    |--------------------------------------------------------------------------
    | Image Sizes
    |--------------------------------------------------------------------------
    |
    | Available image sizes for posters and backdrops.
    | w92, w154, w185, w342, w500, w780, original
    |
    */
    'poster_sizes' => [
        'small' => 'w92',
        'medium' => 'w185',
        'large' => 'w342',
        'xlarge' => 'w500',
        'original' => 'original'
    ],

    'backdrop_sizes' => [
        'small' => 'w300',
        'medium' => 'w780',
        'large' => 'w1280',
        'original' => 'original'
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Language
    |--------------------------------------------------------------------------
    */
    'default_language' => 'fr-FR',

    /*
    |--------------------------------------------------------------------------
    | Cache Settings
    |--------------------------------------------------------------------------
    */
    'cache' => [
        'enabled' => true,
        'duration' => 3600, // 1 hour in seconds
    ],

    /*
    |--------------------------------------------------------------------------
    | API Endpoints
    |--------------------------------------------------------------------------
    */
    'endpoints' => [
        'movies' => [
            'popular' => '/movie/popular',
            'top_rated' => '/movie/top_rated',
            'now_playing' => '/movie/now_playing',
            'upcoming' => '/movie/upcoming',
            'details' => '/movie/{id}',
            'videos' => '/movie/{id}/videos',
            'credits' => '/movie/{id}/credits',
            'similar' => '/movie/{id}/similar',
            'search' => '/search/movie',
        ],
        'tv' => [
            'popular' => '/tv/popular',
            'top_rated' => '/tv/top_rated',
            'on_the_air' => '/tv/on_the_air',
            'airing_today' => '/tv/airing_today',
            'details' => '/tv/{id}',
            'videos' => '/tv/{id}/videos',
            'credits' => '/tv/{id}/credits',
            'similar' => '/tv/{id}/similar',
            'search' => '/search/tv',
        ],
        'genres' => [
            'movie_list' => '/genre/movie/list',
            'tv_list' => '/genre/tv/list',
        ],
    ],
];
