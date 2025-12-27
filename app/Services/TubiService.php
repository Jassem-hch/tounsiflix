<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TubiService
{
    protected $baseUrl = 'https://tubitv.com';
    protected $searchUrl = 'https://tubitv.com/search/';
    protected $userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36';

    /**
     * Recherche un film sur TUBI
     */
    public function findMovie(Movie $movie)
    {
        // Essais de recherche multiples
        $searchAttempts = [
            $this->searchByTitle($movie->title),
            $this->searchByTitleAndYear($movie->title, $movie->release_date),
        ];

        if ($movie->original_title) {
            $searchAttempts[] = $this->searchByOriginalTitle($movie->original_title);
        }

        foreach ($searchAttempts as $result) {
            if ($result) {
                return $result;
            }
        }

        return null;
    }

    /**
     * Recherche par titre
     */
    private function searchByTitle($title)
    {
        if (!$title) return null;

        $searchQuery = urlencode($this->cleanTitle($title));
        $url = $this->searchUrl . $searchQuery;

        try {
            $html = Http::withHeaders([
                'User-Agent' => $this->userAgent,
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            ])->timeout(15)->get($url)->body();

            return $this->parseTubiResponse($html, $title);

        } catch (\Exception $e) {
            Log::error('TUBI search error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Recherche par titre et année
     */
    private function searchByTitleAndYear($title, $releaseDate)
    {
        if (!$title || !$releaseDate) return null;

        $year = date('Y', strtotime($releaseDate));
        $searchQuery = urlencode($this->cleanTitle($title) . ' ' . $year);
        $url = $this->searchUrl . $searchQuery;

        try {
            $html = Http::withHeaders([
                'User-Agent' => $this->userAgent,
            ])->timeout(15)->get($url)->body();

            return $this->parseTubiResponse($html, $title);

        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Recherche par titre original
     */
    private function searchByOriginalTitle($originalTitle)
    {
        return $this->searchByTitle($originalTitle);
    }

    /**
     * Nettoie le titre
     */
    private function cleanTitle($title)
    {
        $title = preg_replace('/[^\w\s]/', ' ', $title);
        $title = preg_replace('/\s+/', ' ', $title);
        return trim($title);
    }

    /**
     * Parse la réponse HTML
     */
    private function parseTubiResponse($html, $searchTitle)
    {
        // Recherche des liens de films
        preg_match_all('/href="(\/movies\/\d+)[^"]*"[^>]*>([^<]+)<\/a>/', $html, $matches);

        if (empty($matches[1])) {
            return null;
        }

        $bestMatch = null;
        $bestScore = 0;

        for ($i = 0; $i < count($matches[1]); $i++) {
            $foundTitle = trim($matches[2][$i]);
            $score = $this->calculateTitleSimilarity($searchTitle, $foundTitle);

            if ($score > $bestScore && $score > 70) {
                $bestScore = $score;
                $bestMatch = [
                    'url' => $this->baseUrl . $matches[1][$i],
                    'title' => $foundTitle,
                    'match_score' => $score,
                    'quality' => $this->extractQuality($html),
                ];
            }
        }

        return $bestMatch;
    }

    /**
     * Calcule la similarité entre titres
     */
    private function calculateTitleSimilarity($title1, $title2)
    {
        $title1 = strtolower($title1);
        $title2 = strtolower($title2);

        $commonWords = ['the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for'];
        $title1 = str_replace($commonWords, '', $title1);
        $title2 = str_replace($commonWords, '', $title2);

        similar_text($title1, $title2, $percentage);
        return $percentage;
    }

    /**
     * Extrait la qualité
     */
    private function extractQuality($html)
    {
        if (stripos($html, 'HD') !== false) {
            return 'HD';
        }

        return 'SD';
    }
}
