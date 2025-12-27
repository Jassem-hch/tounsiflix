<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Support\Facades\Cache;

class ShortOfTheWeekService
{
    private $baseUrl = 'https://www.shortoftheweek.com';
    private $region = 'global';

    /**
     * Vérifie si un court-métrage est disponible sur Short of the Week
     */
    public function checkMovieAvailability(Movie $movie)
    {
        // Court-métrages connus
        $knownShorts = $this->getKnownShorts();

        foreach ($knownShorts as $title => $data) {
            if ($this->compareTitles($movie->title, $title)) {
                return [
                    'available' => true,
                    'direct_url' => $data['url'],
                    'type' => 'direct',
                    'platform' => 'short_of_the_week',
                    'quality' => $data['quality'],
                    'year' => $data['year'],
                    'is_free' => true,
                    'region' => $this->region,
                    'requires_vpn' => false,
                    'category' => $data['category'] ?? 'short film',
                    'duration' => $data['duration'] ?? 'short',
                    'awards' => $data['awards'] ?? []
                ];
            }
        }

        return [
            'available' => false,
            'search_url' => $this->getSearchUrl($movie),
            'type' => 'search',
            'platform' => 'short_of_the_week',
            'quality' => 'HD',
            'is_free' => true,
            'region' => $this->region,
            'requires_vpn' => false,
            'duration' => 'short'
        ];
    }

    /**
     * Courts-métrages connus
     */
    private function getKnownShorts()
    {
        return [
            'The Last Farm' => [
                'title' => 'The Last Farm',
                'url' => 'https://www.shortoftheweek.com/2006/03/27/the-last-farm/',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2006,
                'category' => 'Drama',
                'duration' => '17min',
                'awards' => ['Oscar Nominee']
            ],
            'Instead of Abracadabra' => [
                'title' => 'Instead of Abracadabra',
                'url' => 'https://www.shortoftheweek.com/2010/02/08/instead-of-abracadabra/',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2010,
                'category' => 'Comedy',
                'duration' => '22min',
                'awards' => ['Oscar Nominee']
            ],
            'The Confession' => [
                'title' => 'The Confession',
                'url' => 'https://www.shortoftheweek.com/2011/03/21/the-confession/',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2011,
                'category' => 'Drama',
                'duration' => '26min',
                'awards' => ['Oscar Nominee']
            ],
            'Tuba Atlantic' => [
                'title' => 'Tuba Atlantic',
                'url' => 'https://www.shortoftheweek.com/2011/03/28/tuba-atlantic/',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2011,
                'category' => 'Comedy-Drama',
                'duration' => '25min',
                'awards' => ['Oscar Nominee']
            ],
            'Curfew' => [
                'title' => 'Curfew',
                'url' => 'https://www.shortoftheweek.com/2012/10/15/curfew/',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2012,
                'category' => 'Drama',
                'duration' => '19min',
                'awards' => ['Oscar Winner']
            ],
            'Helium' => [
                'title' => 'Helium',
                'url' => 'https://www.shortoftheweek.com/2014/02/03/helium/',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2014,
                'category' => 'Fantasy',
                'duration' => '23min',
                'awards' => ['Oscar Winner']
            ],
            'The Phone Call' => [
                'title' => 'The Phone Call',
                'url' => 'https://www.shortoftheweek.com/2014/02/17/the-phone-call/',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2014,
                'category' => 'Drama',
                'duration' => '21min',
                'awards' => ['Oscar Winner']
            ],
            'Stutterer' => [
                'title' => 'Stutterer',
                'url' => 'https://www.shortoftheweek.com/2015/10/26/stutterer/',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2015,
                'category' => 'Drama',
                'duration' => '12min',
                'awards' => ['Oscar Winner']
            ],
            'Silent Nights' => [
                'title' => 'Silent Nights',
                'url' => 'https://www.shortoftheweek.com/2016/11/14/silent-nights/',
                'direct' => true,
                'quality' => 'HD',
                'year' => 2016,
                'category' => 'Drama',
                'duration' => '30min',
                'awards' => ['Oscar Nominee']
            ],
            'The Neighbors\' Window' => [
                'title' => 'The Neighbors\' Window',
                'url' => 'https://www.shortoftheweek.com/2019/08/12/the-neighbors-window/',
                'direct' => true,
                'quality' => '4K',
                'year' => 2019,
                'category' => 'Drama',
                'duration' => '20min',
                'awards' => ['Oscar Winner']
            ],
            'Two Distant Strangers' => [
                'title' => 'Two Distant Strangers',
                'url' => 'https://www.shortoftheweek.com/2020/11/23/two-distant-strangers/',
                'direct' => true,
                'quality' => '4K',
                'year' => 2020,
                'category' => 'Drama',
                'duration' => '29min',
                'awards' => ['Oscar Winner']
            ],
            'The Long Goodbye' => [
                'title' => 'The Long Goodbye',
                'url' => 'https://www.shortoftheweek.com/2020/11/30/the-long-goodbye/',
                'direct' => true,
                'quality' => '4K',
                'year' => 2020,
                'category' => 'Drama',
                'duration' => '12min',
                'awards' => ['Oscar Nominee']
            ],
            'Robin Robin' => [
                'title' => 'Robin Robin',
                'url' => 'https://www.shortoftheweek.com/2021/11/24/robin-robin/',
                'direct' => true,
                'quality' => '4K',
                'year' => 2021,
                'category' => 'Animation',
                'duration' => '32min',
                'awards' => ['Oscar Nominee']
            ],
            'The Windshield Wiper' => [
                'title' => 'The Windshield Wiper',
                'url' => 'https://www.shortoftheweek.com/2021/05/10/the-windshield-wiper/',
                'direct' => true,
                'quality' => '4K',
                'year' => 2021,
                'category' => 'Animation',
                'duration' => '15min',
                'awards' => ['Oscar Winner']
            ],
            'An Irish Goodbye' => [
                'title' => 'An Irish Goodbye',
                'url' => 'https://www.shortoftheweek.com/2022/03/14/an-irish-goodbye/',
                'direct' => true,
                'quality' => '4K',
                'year' => 2022,
                'category' => 'Comedy-Drama',
                'duration' => '23min',
                'awards' => ['Oscar Winner']
            ]
        ];
    }

    /**
     * URL de recherche
     */
    private function getSearchUrl(Movie $movie)
    {
        $searchTerm = urlencode($movie->title);
        return "https://www.shortoftheweek.com/search/?q={$searchTerm}";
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
                'title' => "Regarder {$movie->title} sur Short of the Week",
                'platform' => 'short_of_the_week',
                'quality' => $availability['quality'],
                'is_free' => true,
                'region' => $this->region,
                'requires_vpn' => false,
                'icon' => 'fas fa-star',
                'color' => '#FF6B35',
                'category' => $availability['category'] ?? 'short film',
                'duration' => $availability['duration'] ?? 'short',
                'awards' => $availability['awards'] ?? []
            ];
        }

        return [
            'type' => 'search',
            'url' => $availability['search_url'],
            'title' => "Rechercher {$movie->title} sur Short of the Week",
            'platform' => 'short_of_the_week',
            'quality' => 'HD',
            'is_free' => true,
            'region' => $this->region,
            'requires_vpn' => false,
            'icon' => 'fas fa-star',
            'color' => '#FF6B35'
        ];
    }

    /**
     * Récupère tous les courts-métrages connus
     */
    public function getAllShorts()
    {
        return $this->getKnownShorts();
    }

    /**
     * Vérifie la disponibilité en Tunisie
     */
    public function isAvailableInTunisia()
    {
        return true; // Site web accessible en Tunisie
    }

    /**
     * Récupère les courts-métrages du jour
     */
    public function getDailyShorts()
    {
        return [
            [
                'title' => 'Short of the Day',
                'url' => 'https://www.shortoftheweek.com/',
                'description' => 'Court-métrage du jour'
            ],
            [
                'title' => 'Oscar Winners',
                'url' => 'https://www.shortoftheweek.com/channels/oscar-winners/',
                'description' => 'Courts-métrages primés aux Oscars'
            ],
            [
                'title' => 'Animation',
                'url' => 'https://www.shortoftheweek.com/channels/animation/',
                'description' => 'Meilleure animation'
            ],
            [
                'title' => 'Comedy',
                'url' => 'https://www.shortoftheweek.com/channels/comedy/',
                'description' => 'Courts-métrages comiques'
            ]
        ];
    }
}
