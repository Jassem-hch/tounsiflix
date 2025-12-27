<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FilmSearchService
{
    /**
     * Recherche par description
     */
    public function searchByDescription(string $description)
    {
        try {
            $keywords = $this->extractKeywords($description);
            $localResults = $this->searchLocal($keywords);

            // Limite à 10 résultats pour commencer
            return array_slice($localResults, 0, 10);
        } catch (\Exception $e) {
            Log::error('Erreur recherche: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Recherche par scène
     */
    public function searchByScene(string $sceneDescription)
    {
        return $this->searchByDescription($sceneDescription);
    }

    /**
     * Recherche par acteur
     */
    public function searchByActor(string $actorDescription)
    {
        $keywords = $this->extractKeywords($actorDescription);
        return $this->searchLocal($keywords);
    }

    /**
     * Extraction de mots-clés
     */
    private function extractKeywords(string $text): array
    {
        $text = strtolower($text);
        $stopWords = ['un', 'une', 'le', 'la', 'les', 'des', 'du', 'de', 'avec', 'dans', 'sur', 'pour'];
        $words = str_word_count($text, 1, 'éèêëàâäôöûüç');
        $words = array_diff($words, $stopWords);

        return array_values(array_unique($words));
    }

    /**
     * Recherche dans la base locale
     */
    private function searchLocal(array $keywords): array
    {
        if (empty($keywords)) {
            return [];
        }

        $results = [];

        foreach ($keywords as $keyword) {
            $movies = Movie::where('title', 'like', "%{$keyword}%")
                ->orWhere('original_title', 'like', "%{$keyword}%")
                ->orWhere('overview', 'like', "%{$keyword}%")
                ->limit(5)
                ->get();

            foreach ($movies as $movie) {
                $results[] = [
                    'id' => $movie->id,
                    'tmdb_id' => $movie->tmdb_id,
                    'title' => $movie->title,
                    'year' => $movie->release_date ? substr($movie->release_date, 0, 4) : 'N/A',
                    'overview' => $movie->overview,
                    'poster_url' => $movie->poster_url ?? '',
                    'match_score' => $this->calculateMatchScore($movie, $keywords),
                    'source' => 'local'
                ];
            }
        }

        // Éliminer les doublons
        $uniqueResults = [];
        foreach ($results as $result) {
            $key = $result['id'];
            if (!isset($uniqueResults[$key]) || $result['match_score'] > $uniqueResults[$key]['match_score']) {
                $uniqueResults[$key] = $result;
            }
        }

        // Trier par score
        usort($uniqueResults, function ($a, $b) {
            return $b['match_score'] <=> $a['match_score'];
        });

        return $uniqueResults;
    }

    /**
     * Calcul du score de correspondance
     */
    private function calculateMatchScore($movie, array $keywords): float
    {
        $score = 0;
        $text = strtolower($movie->title . ' ' . $movie->overview);

        foreach ($keywords as $keyword) {
            if (stripos($text, $keyword) !== false) {
                $score += 10;
            }
        }

        return min($score, 100);
    }
}
