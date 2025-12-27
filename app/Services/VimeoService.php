<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Support\Facades\Cache;

class VimeoService
{
    private $baseUrl = 'https://vimeo.com';
    private $region = 'global';

    /**
     * Vérifie si un film/court-métrage est disponible sur Vimeo Staff Picks
     */
    public function checkMovieAvailability(Movie $movie)
    {
        // Vimeo a surtout des courts-métrages et films indépendants
        $knownContent = $this->getKnownContent();

        foreach ($knownContent as $title => $data) {
            if ($this->compareTitles($movie->title, $title)) {
                return [
                    'available' => true,
                    'direct_url' => $data['url'],
                    'type' => 'direct',
                    'platform' => 'vimeo_staff_picks',
                    'quality' => $data['quality'],
                    'year' => $data['year'],
                    'is_free' => true,
                    'region' => $this->region,
                    'requires_vpn' => false,
                    'category' => $data['category'] ?? 'short film',
                    'duration' => $data['duration'] ?? 'short'
                ];
            }
        }

        return [
            'available' => false,
            'search_url' => $this->getSearchUrl($movie),
            'type' => 'search',
            'platform' => 'vimeo_staff_picks',
            'quality' => 'HD',
            'is_free' => true,
            'region' => $this->region,
            'requires_vpn' => false,
            'duration' => 'various'
        ];
    }

    /**
     * Contenu connu sur Vimeo Staff Picks
     */
    private function getKnownContent()
    {
        return [
            'The Neighbors\' Window' => [
                'title' => 'The Neighbors\' Window',
                'url' => 'https://vimeo.com/371184184',
                'direct' => true,
                'quality' => '4K',
                'year' => 2019,
                'category' => 'Oscar-winning Short',
                'duration' => '20min'
            ],
            'Paperman' => [
                'title' => 'Paperman',
                'url' => 'https://vimeo.com/152985022',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2012,
                'category' => 'Animated Short',
                'duration' => '7min'
            ],
            'The Black Hole' => [
                'title' => 'The Black Hole',
                'url' => 'https://vimeo.com/19790669',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2008,
                'category' => 'Sci-Fi Short',
                'duration' => '3min'
            ],
            'World of Tomorrow' => [
                'title' => 'World of Tomorrow',
                'url' => 'https://vimeo.com/117498078',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2015,
                'category' => 'Animated Short',
                'duration' => '17min'
            ],
            'The Lost Thing' => [
                'title' => 'The Lost Thing',
                'url' => 'https://vimeo.com/15425416',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2010,
                'category' => 'Oscar-winning Short',
                'duration' => '15min'
            ],
            'Validation' => [
                'title' => 'Validation',
                'url' => 'https://vimeo.com/1330060',
                'direct' => true,
                'quality' => 'SD',
                'year' => 2007,
                'category' => 'Comedy Short',
                'duration' => '16min'
            ],
            'The Gunfighter' => [
                'title' => 'The Gunfighter',
                'url' => 'https://vimeo.com/100477478',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2014,
                'category' => 'Comedy Short',
                'duration' => '9min'
            ],
            'The Maker' => [
                'title' => 'The Maker',
                'url' => 'https://vimeo.com/38101676',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2011,
                'category' => 'Animated Short',
                'duration' => '5min'
            ],
            'Post-it Love' => [
                'title' => 'Post-it Love',
                'url' => 'https://vimeo.com/6969586',
                'direct' => true,
                'quality' => 'SD',
                'year' => 2009,
                'category' => 'Romance Short',
                'duration' => '3min'
            ],
            'Cargo' => [
                'title' => 'Cargo',
                'url' => 'https://vimeo.com/63843224',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2013,
                'category' => 'Zombie Short',
                'duration' => '7min'
            ],
            'The Oceanmaker' => [
                'title' => 'The Oceanmaker',
                'url' => 'https://vimeo.com/115995170',
                'direct' => true,
                'quality' => '4K',
                'year' => 2014,
                'category' => 'Animated Short',
                'duration' => '10min'
            ],
            'Broken' => [
                'title' => 'Broken',
                'url' => 'https://vimeo.com/73083280',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2013,
                'category' => 'Drama Short',
                'duration' => '12min'
            ],
            'The Raven' => [
                'title' => 'The Raven',
                'url' => 'https://vimeo.com/43837368',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2012,
                'category' => 'Horror Short',
                'duration' => '8min'
            ],
            'I, Pet Goat II' => [
                'title' => 'I, Pet Goat II',
                'url' => 'https://vimeo.com/46304267',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2012,
                'category' => 'Animated Short',
                'duration' => '8min'
            ],
            'Alike' => [
                'title' => 'Alike',
                'url' => 'https://vimeo.com/194276412',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2016,
                'category' => 'Animated Short',
                'duration' => '8min'
            ]
        ];
    }

    /**
     * URL de recherche
     */
    private function getSearchUrl(Movie $movie)
    {
        $searchTerm = urlencode($movie->title . ' short film');
        return "https://vimeo.com/search?q={$searchTerm}";
    }

    /**
     * Compare les titres
     */
    private function compareTitles($title1, $title2)
    {
        return strtolower(trim($title1)) === strtolower(trim($title2));
    }

    /**
     * Génère un lien pour un film
     */
    public function getLinkForMovie(Movie $movie)
    {
        $availability = $this->checkMovieAvailability($movie);

        if ($availability['available']) {
            return [
                'type' => 'direct',
                'url' => $availability['direct_url'],
                'title' => "Regarder {$movie->title} sur Vimeo Staff Picks",
                'platform' => 'vimeo_staff_picks',
                'quality' => $availability['quality'],
                'is_free' => true,
                'region' => $this->region,
                'requires_vpn' => false,
                'icon' => 'fab fa-vimeo-v',
                'color' => '#1ab7ea',
                'category' => $availability['category'] ?? 'short film',
                'duration' => $availability['duration'] ?? 'short'
            ];
        }

        return [
            'type' => 'search',
            'url' => $availability['search_url'],
            'title' => "Rechercher {$movie->title} sur Vimeo",
            'platform' => 'vimeo_staff_picks',
            'quality' => 'HD',
            'is_free' => true,
            'region' => $this->region,
            'requires_vpn' => false,
            'icon' => 'fab fa-vimeo-v',
            'color' => '#1ab7ea'
        ];
    }

    /**
     * Récupère tout le contenu Vimeo connu
     */
    public function getAllVimeoContent()
    {
        return $this->getKnownContent();
    }

    /**
     * Vérifie la disponibilité en Tunisie
     */
    public function isAvailableInTunisia()
    {
        return true; // Vimeo est disponible en Tunisie
    }

    /**
     * Récupère les Staff Picks du jour
     */
    public function getStaffPicks()
    {
        return [
            [
                'title' => 'Staff Pick: Best of Week',
                'url' => 'https://vimeo.com/channels/staffpicks',
                'description' => 'Les meilleures vidéos sélectionnées par Vimeo'
            ],
            [
                'title' => 'Short Films',
                'url' => 'https://vimeo.com/categories/shorts',
                'description' => 'Meilleurs courts-métrages'
            ],
            [
                'title' => 'Documentary',
                'url' => 'https://vimeo.com/categories/documentary',
                'description' => 'Documentaires primés'
            ],
            [
                'title' => 'Animation',
                'url' => 'https://vimeo.com/categories/animation',
                'description' => 'Animation créative'
            ]
        ];
    }
}
