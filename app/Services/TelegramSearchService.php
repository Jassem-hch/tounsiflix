<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\TelegramResult;

class TelegramSearchService
{
    protected $botToken;
    protected $apiUrl = 'https://api.telegram.org/bot';

    public function __construct()
    {
        $this->botToken = config('telegram.bot_token');
        $this->apiUrl .= $this->botToken;
    }

    /**
     * Rechercher des films sur Telegram
     */
    public function searchMovies($query, $limit = 10)
    {
        $results = [];

        // 1. Rechercher dans les messages des canaux
        $channelResults = $this->searchInChannels($query);
        $results = array_merge($results, $channelResults);

        // 2. Rechercher dans les groupes
        $groupResults = $this->searchInGroups($query);
        $results = array_merge($results, $groupResults);

        // 3. Rechercher via l'API de recherche Telegram (si disponible)
        $apiResults = $this->searchViaApi($query);
        $results = array_merge($results, $apiResults);

        // Limiter et trier les résultats
        $results = array_slice($results, 0, $limit);

        // Sauvegarder dans la base de données
        $this->saveResults($query, $results);

        return $results;
    }

    /**
     * Rechercher dans les canaux configurés
     */
    protected function searchInChannels($query)
    {
        $results = [];
        $channels = config('telegram.search_channels');

        foreach ($channels as $channel) {
            try {
                // Récupérer les messages récents du channel
                $response = Http::get($this->apiUrl . '/getChatHistory', [
                    'chat_id' => $channel,
                    'limit' => 50,
                ]);

                if ($response->successful()) {
                    $messages = $response->json()['result'] ?? [];

                    foreach ($messages as $message) {
                        if ($this->isMovieMessage($message, $query)) {
                            $results[] = $this->formatMessage($message, $channel);
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error('Erreur recherche canal Telegram: ' . $e->getMessage());
            }
        }

        return $results;
    }

    /**
     * Vérifier si un message contient un film
     */
    protected function isMovieMessage($message, $query)
    {
        $text = strtolower($message['text'] ?? '');
        $caption = strtolower($message['caption'] ?? '');
        $content = $text . ' ' . $caption;

        $searchQuery = strtolower($query);
        $queryWords = explode(' ', $searchQuery);

        // Vérifier si le message contient les mots-clés de recherche
        foreach ($queryWords as $word) {
            if (strlen($word) > 2 && strpos($content, $word) !== false) {
                return true;
            }
        }

        // Vérifier les mots-clés de films
        $keywords = config('telegram.keywords');
        foreach ($keywords as $keyword) {
            if (strpos($content, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Formater un message pour l'affichage
     */
    protected function formatMessage($message, $source)
    {
        $text = $message['text'] ?? $message['caption'] ?? '';
        $link = '';

        // Extraire les liens du message
        if (preg_match_all('/https?:\/\/[^\s]+/', $text, $matches)) {
            $link = $matches[0][0] ?? '';
        }

        // Extraire le titre du film
        $title = $this->extractTitle($text);

        // Extraire la qualité
        $quality = $this->extractQuality($text);

        // Extraire la langue
        $language = $this->extractLanguage($text);

        return [
            'title' => $title,
            'description' => substr($text, 0, 200) . '...',
            'link' => $link,
            'source' => $source,
            'quality' => $quality,
            'language' => $language,
            'date' => date('Y-m-d H:i:s', $message['date'] ?? time()),
            'telegram_message_id' => $message['message_id'] ?? null,
        ];
    }

    /**
     * Extraire le titre du film
     */
    protected function extractTitle($text)
    {
        // Patterns pour détecter les titres de films
        $patterns = [
            '/(.*?)\s*(?:1080p|720p|480p|HD|Full HD|4K)/i',
            '/(.*?)\s*(?:فيلم|movie|film|سينما)/i',
            '/🎬\s*(.*?)\n/',
            '/📽️\s*(.*?)\n/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                return trim($matches[1]);
            }
        }

        // Prendre les premiers 50 caractères comme titre
        return substr($text, 0, 50);
    }

    /**
     * Extraire la qualité
     */
    protected function extractQuality($text)
    {
        if (preg_match('/(1080p|720p|480p|HD|Full HD|4K|BluRay)/i', $text, $matches)) {
            return strtoupper($matches[1]);
        }
        return 'UNKNOWN';
    }

    /**
     * Extraire la langue
     */
    protected function extractLanguage($text)
    {
        if (strpos($text, 'عربي') !== false || strpos($text, 'arabic') !== false) {
            return 'ar';
        } elseif (strpos($text, 'انجليزي') !== false || strpos($text, 'english') !== false) {
            return 'en';
        } elseif (strpos($text, 'فرنسي') !== false || strpos($text, 'french') !== false) {
            return 'fr';
        } elseif (strpos($text, 'مدبلج') !== false || strpos($text, 'dubbed') !== false) {
            return 'dubbed';
        }
        return 'multi';
    }

    /**
     * Rechercher via l'API de recherche globale
     */
    protected function searchViaApi($query)
    {
        // Cette méthode utilise des APIs tierces ou web scraping
        // car Telegram n'a pas d'API de recherche publique

        $results = [];

        // Option 1: Utiliser un service de scraping
        $results = array_merge($results, $this->scrapeTelegramSearch($query));

        // Option 2: Utiliser des APIs tierces
        $results = array_merge($results, $this->useThirdPartyApi($query));

        return $results;
    }

    /**
     * Scraper les résultats de recherche Telegram
     */
    protected function scrapeTelegramSearch($query)
    {
        $results = [];

        // URLs de recherche Telegram (web version)
        $searchUrls = [
            'https://t.me/s/' . urlencode($query),
            'https://telegram.me/s/' . urlencode($query),
        ];

        foreach ($searchUrls as $url) {
            try {
                $html = Http::get($url)->body();

                // Extraire les messages (simplifié)
                preg_match_all('/<div class="tgme_widget_message_text".*?>(.*?)<\/div>/s', $html, $matches);

                foreach ($matches[1] as $messageHtml) {
                    $text = strip_tags($messageHtml);
                    if ($this->isMovieMessage(['text' => $text], $query)) {
                        $results[] = [
                            'title' => $this->extractTitle($text),
                            'description' => substr($text, 0, 150) . '...',
                            'link' => $this->extractLink($messageHtml),
                            'source' => 'telegram_search',
                            'quality' => $this->extractQuality($text),
                            'language' => $this->extractLanguage($text),
                        ];
                    }
                }
            } catch (\Exception $e) {
                Log::error('Erreur scraping Telegram: ' . $e->getMessage());
            }
        }

        return $results;
    }

    /**
     * Utiliser une API tierce
     */
    protected function useThirdPartyApi($query)
    {
        // Exemple avec une API tierce (à adapter)
        try {
            $response = Http::get('https://api.telegram-search.com/search', [
                'query' => $query,
                'type' => 'channel',
                'limit' => 20,
            ]);

            if ($response->successful()) {
                return $response->json()['results'] ?? [];
            }
        } catch (\Exception $e) {
            Log::error('Erreur API tierce Telegram: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Sauvegarder les résultats
     */
    protected function saveResults($query, $results)
    {
        foreach ($results as $result) {
            TelegramResult::updateOrCreate([
                'telegram_message_id' => $result['telegram_message_id'],
                'query' => $query,
            ], [
                'title' => $result['title'],
                'description' => $result['description'],
                'link' => $result['link'],
                'source' => $result['source'],
                'quality' => $result['quality'],
                'language' => $result['language'],
                'data' => json_encode($result),
            ]);
        }
    }

    /**
     * Générer un lien d'affiliation sécurisé
     */
    public function generateSecureLink($originalLink)
    {
        // Créer un lien proxy pour la sécurité
        return route('telegram.proxy', [
            'url' => base64_encode($originalLink),
            'token' => hash('sha256', $originalLink . config('app.key')),
        ]);
    }
}
