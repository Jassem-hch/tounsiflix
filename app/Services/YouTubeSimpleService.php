<?php

namespace App\Services;

use App\Models\Movie;

class YouTubeSimpleService
{
    /**
     * Génère un lien de recherche YouTube
     */
    public function generateSearchLink(Movie $movie, $type = 'movie')
    {
        $baseUrl = 'https://www.youtube.com/results?search_query=';

        // Requêtes optimisées pour YouTube
        $queries = [
            'movie' => [
                urlencode("{$movie->title} full movie free"),
                urlencode("{$movie->title} complete movie"),
                urlencode("{$movie->title} film complet"),
                urlencode("{$movie->title} فيلم كامل"), // Arabe
            ],
            'trailer' => [
                urlencode("{$movie->title} official trailer"),
                urlencode("{$movie->title} bande annonce"),
                urlencode("{$movie->title} تريلر"), // Arabe
            ]
        ];

        // Retourne le premier lien
        return $baseUrl . $queries[$type][0];
    }

    /**
     * Pour certains films connus, on peut avoir des liens directs
     */
    public function getKnownMovieLinks()
    {
        return [
            'The Matrix' => [
                'search' => 'https://www.youtube.com/results?search_query=The+Matrix+full+movie+free',
                'direct' => 'https://www.youtube.com/watch?v=vKQi3bBA1y8'
            ],
            'Pulp Fiction' => [
                'search' => 'https://www.youtube.com/results?search_query=Pulp+Fiction+full+movie+free',
                'direct' => 'https://www.youtube.com/watch?v=s7EdQ4FqbhY'
            ],
            'Forrest Gump' => [
                'search' => 'https://www.youtube.com/results?search_query=Forrest+Gump+full+movie+free',
                'direct' => 'https://www.youtube.com/watch?v=bLvqoHBptjg'
            ],
            'Gladiator' => [
                'search' => 'https://www.youtube.com/results?search_query=Gladiator+full+movie+free',
                'direct' => 'https://www.youtube.com/watch?v=owK1qxDselE'
            ],
            'The Dark Knight' => [
                'search' => 'https://www.youtube.com/results?search_query=The+Dark+Knight+full+movie+free',
                'direct' => 'https://www.youtube.com/watch?v=EXeTwQWrcwY'
            ],
            'Inception' => [
                'search' => 'https://www.youtube.com/results?search_query=Inception+full+movie+free',
                'direct' => 'https://www.youtube.com/watch?v=YoHD9XEInc0'
            ],
            'Interstellar' => [
                'search' => 'https://www.youtube.com/results?search_query=Interstellar+full+movie+free',
                'direct' => 'https://www.youtube.com/watch?v=zSWdZVtXT7E'
            ],
            // Films tunisiens
            'Les Évadés' => [
                'search' => 'https://www.youtube.com/results?search_query=Shawshank+Redemption+full+movie+free',
                'direct' => 'https://www.youtube.com/watch?v=6hB3S9bIaco'
            ],
        ];
    }

    /**
     * Vérifie si on a un lien connu pour ce film
     */
    public function hasKnownLink($movieTitle)
    {
        $knownLinks = $this->getKnownMovieLinks();
        return isset($knownLinks[$movieTitle]);
    }

    /**
     * Get link for movie
     * Accepts either Movie object or string title
     */
    public function getLinkForMovie($movie)
    {
        // Si c'est une chaîne, on la traite comme un titre
        $title = is_string($movie) ? $movie : $movie->title;

        $knownLinks = $this->getKnownMovieLinks();

        if (isset($knownLinks[$title])) {
            return [
                'type' => 'direct',
                'url' => $knownLinks[$title]['direct'],
                'title' => "{$title} - Film Complet",
                'platform' => 'youtube',
                'quality' => 'HD',
                'is_free' => true
            ];
        }

        // Sinon chercher sur YouTube via API
        return $this->searchYouTubeLink($title);
    }

    /**
     * Recherche un lien YouTube pour un film donné
     */
    public function searchYouTubeLink($movieTitle)
    {
        // Si le titre est vide, retourner null
        if (empty($movieTitle)) {
            return null;
        }

        // URL de recherche YouTube basée sur le titre
        $searchUrl = 'https://www.youtube.com/results?search_query=' . urlencode($movieTitle . ' full movie free');

        // Vous pourriez aussi implémenter une vraie API YouTube ici
        // Pour l'instant, on retourne juste un lien de recherche
        return [
            'type' => 'search',
            'url' => $searchUrl,
            'title' => "Rechercher {$movieTitle} sur YouTube",
            'platform' => 'youtube',
            'quality' => 'unknown',
            'is_free' => true
        ];
    }

    /**
     * Récupère les meilleurs résultats YouTube pour un film
     */
    public function getYouTubeResults($movieTitle, $maxResults = 5)
    {
        // Pour l'instant, on retourne un résultat simulé
        // Dans une implémentation réelle, vous utiliseriez l'API YouTube

        $searchUrl = 'https://www.youtube.com/results?search_query=' . urlencode($movieTitle . ' full movie');

        return [
            [
                'type' => 'search',
                'url' => $searchUrl,
                'title' => "Recherche YouTube pour: {$movieTitle}",
                'description' => 'Cliquez pour rechercher ce film sur YouTube',
                'duration' => null,
                'views' => null,
                'upload_date' => null
            ]
        ];
    }

    /**
     * Vérifie la disponibilité d'un film sur YouTube
     */
    public function checkAvailability($movieTitle)
    {
        $knownLinks = $this->getKnownMovieLinks();

        if (isset($knownLinks[$movieTitle])) {
            return [
                'available' => true,
                'type' => 'direct_link',
                'message' => 'Film disponible avec lien direct'
            ];
        }

        // Pour les autres films, on suppose qu'ils pourraient être disponibles
        return [
            'available' => true, // On suppose que c'est disponible via recherche
            'type' => 'search_required',
            'message' => 'Recherche YouTube requise'
        ];
    }
}
