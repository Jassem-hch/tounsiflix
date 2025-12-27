<?php

namespace App\Services;

use App\Models\Movie;
use App\Models\FilmRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramFilmBotService
{
    private $botToken;
    private $apiUrl;

    public function __construct()
    {
        // Token du bot Telegram
        $this->botToken = env('TELEGRAM_BOT_TOKEN', '');
        $this->apiUrl = "https://api.telegram.org/bot{$this->botToken}/";
    }

    /**
     * Gérer le webhook Telegram
     */
    public function handleWebhook(array $data): array
    {
        try {
            $message = $data['message'] ?? null;

            if (!$message) {
                return ['ok' => false, 'error' => 'No message'];
            }

            $chatId = $message['chat']['id'] ?? null;
            $text = $message['text'] ?? '';
            $userId = $message['from']['id'] ?? null;
            $username = $message['from']['username'] ?? 'Utilisateur';

            if (!$chatId) {
                return ['ok' => false, 'error' => 'No chat ID'];
            }

            // Traiter les commandes
            if (strpos($text, '/') === 0) {
                return $this->handleCommand($chatId, $text, $userId, $username);
            }

            // Recherche de film par description
            if (strlen($text) > 10) {
                return $this->handleFilmSearch($chatId, $text, $userId);
            }

            // Message par défaut
            return $this->sendMessage($chatId, "Décrivez un film que vous cherchez, même vaguement !");

        } catch (\Exception $e) {
            Log::error('Telegram webhook error: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Gérer les commandes Telegram
     */
    private function handleCommand($chatId, $command, $userId, $username): array
    {
        $command = strtolower(trim($command));

        switch ($command) {
            case '/start':
                $message = "🎬 *Bienvenue sur Tounsiflix Bot!*\n\n";
                $message .= "Je peux vous aider à trouver n'importe quel film!\n\n";
                $message .= "*Commandes disponibles:*\n";
                $message .= "• /start - Démarrer le bot\n";
                $message .= "• /help - Aide et instructions\n";
                $message .= "• /search - Rechercher un film\n";
                $message .= "• /latest - Derniers films ajoutés\n";
                $message .= "• /stats - Statistiques du bot\n\n";
                $message .= "*Comment utiliser:*\n";
                $message .= "Décrivez simplement un film que vous cherchez!\n";
                $message .= "Exemple: \"film où un homme perd sa mémoire\"";
                break;

            case '/help':
                $message = "🤖 *Comment utiliser le bot:*\n\n";
                $message .= "1. Décrivez ce dont vous vous souvenez\n";
                $message .= "2. Même si c'est vague!\n";
                $message .= "3. Je vais chercher des correspondances\n\n";
                $message .= "*Exemples:*\n";
                $message .= "• \"film avec un vieux qui vole des ballons\"\n";
                $message .= "• \"film français sur un pianiste\"\n";
                $message .= "• \"avec l'acteur de Matrix\"";
                break;

            case '/search':
                $message = "🔍 *Recherche de film*\n\n";
                $message .= "Décrivez le film que vous cherchez:\n";
                $message .= "• Un acteur\n• Une scène\n• Le thème\n• Tout ce dont vous vous souvenez!";
                break;

            case '/latest':
                $latestMovies = $this->getLatestMovies(5);
                $message = "🎥 *Derniers films ajoutés:*\n\n";
                foreach ($latestMovies as $movie) {
                    $message .= "• {$movie['title']} ({$movie['year']})\n";
                }
                break;

            case '/stats':
                $stats = $this->getBotStats();
                $message = "📊 *Statistiques du bot:*\n\n";
                $message .= "• Utilisateurs: {$stats['users']}\n";
                $message .= "• Recherches: {$stats['searches']}\n";
                $message .= "• Films trouvés: {$stats['found']}\n";
                $message .= "• Taux de réussite: {$stats['success_rate']}%";
                break;

            default:
                $message = "Commande non reconnue. Tapez /help pour voir les commandes disponibles.";
        }

        return $this->sendMessage($chatId, $message);
    }

    /**
     * Rechercher un film par description
     */
    private function handleFilmSearch($chatId, $description, $userId): array
    {
        // Envoyer un message d'attente
        $this->sendMessage($chatId, "🔍 *Recherche en cours...*");

        try {
            // Recherche dans la base de données
            $keywords = $this->extractKeywords($description);
            $results = $this->searchMoviesByKeywords($keywords);

            if (empty($results)) {
                // Enregistrer la requête pour la communauté
                $this->saveCommunityRequest($description, $userId);

                $message = "🤔 *Aucun film trouvé directement*\n\n";
                $message .= "Mais ne vous inquiétez pas!\n";
                $message .= "Votre recherche a été enregistrée et la communauté va vous aider.\n\n";
                $message .= "*Conseil:* Essayez d'être plus précis ou essayez:\n";
                $message .= "• Le nom d'un acteur\n";
                $message .= "• L'année approximative\n";
                $message .= "• Le pays d'origine";
            } else {
                $message = "🎬 *Résultats trouvés:*\n\n";

                foreach (array_slice($results, 0, 3) as $index => $movie) {
                    $message .= ($index + 1) . ". *{$movie['title']}* ({$movie['year']})\n";
                    $message .= "   📊 Correspondance: {$movie['score']}%\n";

                    if (!empty($movie['where_to_watch'])) {
                        $message .= "   📺 Disponible sur: {$movie['where_to_watch']}\n";
                    }

                    $message .= "\n";
                }

                if (count($results) > 3) {
                    $message .= "\n💡 *Conseil:* Soyez plus précis pour des résultats plus pertinents.";
                }
            }

            return $this->sendMessage($chatId, $message);

        } catch (\Exception $e) {
            Log::error('Film search error: ' . $e->getMessage());
            return $this->sendMessage($chatId, "❌ Une erreur est survenue. Veuillez réessayer.");
        }
    }

    /**
     * Extraire les mots-clés d'une description
     */
    private function extractKeywords(string $text): array
    {
        $text = strtolower($text);

        // Liste des mots à ignorer
        $stopWords = [
            'un', 'une', 'le', 'la', 'les', 'des', 'du', 'de', 'à', 'au', 'aux',
            'avec', 'dans', 'sur', 'pour', 'par', 'est', 'sont', 'était', 'étaient',
            'film', 'films', 'cinéma', 'movie', 'movies'
        ];

        // Extraire les mots
        $words = str_word_count($text, 1, 'éèêëàâäôöûüç');

        // Filtrer les mots courts et les stop words
        $keywords = array_filter($words, function($word) use ($stopWords) {
            return strlen($word) > 2 && !in_array($word, $stopWords);
        });

        return array_values(array_unique($keywords));
    }

    /**
     * Rechercher des films par mots-clés
     */
    private function searchMoviesByKeywords(array $keywords): array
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
                $score = $this->calculateMatchScore($movie, $keywords);

                if ($score > 20) { // Seuil minimum
                    $results[] = [
                        'id' => $movie->id,
                        'title' => $movie->title,
                        'year' => $movie->release_date ? substr($movie->release_date, 0, 4) : 'N/A',
                        'score' => round($score),
                        'where_to_watch' => $this->getWhereToWatch($movie)
                    ];
                }
            }
        }

        // Trier par score
        usort($results, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Éliminer les doublons
        $uniqueResults = [];
        foreach ($results as $result) {
            $key = $result['id'];
            if (!isset($uniqueResults[$key]) || $result['score'] > $uniqueResults[$key]['score']) {
                $uniqueResults[$key] = $result;
            }
        }

        return array_values($uniqueResults);
    }

    /**
     * Calculer le score de correspondance
     */
    private function calculateMatchScore(Movie $movie, array $keywords): float
    {
        $score = 0;
        $text = strtolower($movie->title . ' ' . $movie->overview);

        foreach ($keywords as $keyword) {
            // Correspondance exacte dans le titre = score élevé
            if (stripos($movie->title, $keyword) !== false) {
                $score += 30;
            }
            // Correspondance dans l'overview
            if (stripos($text, $keyword) !== false) {
                $score += 10;
            }
        }

        return min($score, 100);
    }

    /**
     * Où regarder le film
     */
    private function getWhereToWatch(Movie $movie): string
    {
        $sources = [];

        if (method_exists($movie, 'hasVideo') && $movie->hasVideo()) {
            $sources[] = 'Tounsiflix';
        }

        // Vérifier les liens de streaming
        if (method_exists($movie, 'streamingLinks') && $movie->streamingLinks()->where('is_free', true)->exists()) {
            $sources[] = 'Gratuit';
        }

        // Toujours YouTube
        $sources[] = 'YouTube';

        return implode(', ', $sources);
    }

    /**
     * Sauvegarder une requête pour la communauté
     */
    private function saveCommunityRequest(string $description, $userId = null): void
    {
        try {
            if (class_exists(FilmRequest::class)) {
                FilmRequest::create([
                    'description' => $description,
                    'user_id' => $userId,
                    'type' => 'description',
                    'status' => 'open'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Save community request error: ' . $e->getMessage());
        }
    }

    /**
     * Obtenir les derniers films
     */
    private function getLatestMovies(int $limit = 5): array
    {
        try {
            $movies = Movie::latest()
                ->limit($limit)
                ->get(['title', 'release_date'])
                ->map(function($movie) {
                    return [
                        'title' => $movie->title,
                        'year' => $movie->release_date ? substr($movie->release_date, 0, 4) : 'N/A'
                    ];
                })
                ->toArray();

            return $movies ?: [];
        } catch (\Exception $e) {
            Log::error('Get latest movies error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtenir les statistiques du bot
     */
    public function getBotStats(): array
    {
        try {
            // Statistiques simulées pour le moment
            return [
                'users' => rand(50, 200),
                'searches' => rand(100, 500),
                'found' => rand(80, 400),
                'success_rate' => rand(70, 85)
            ];
        } catch (\Exception $e) {
            Log::error('Get bot stats error: ' . $e->getMessage());
            return [
                'users' => 0,
                'searches' => 0,
                'found' => 0,
                'success_rate' => 0
            ];
        }
    }

    /**
     * Envoyer un message Telegram
     */
    private function sendMessage($chatId, $text, $parseMode = 'Markdown'): array
    {
        try {
            if (empty($this->botToken)) {
                Log::error('Telegram bot token not configured');
                return ['ok' => false, 'error' => 'Bot token not configured'];
            }

            $response = Http::post($this->apiUrl . 'sendMessage', [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => $parseMode,
                'disable_web_page_preview' => true
            ]);

            $result = $response->json();
            return is_array($result) ? $result : ['ok' => false, 'error' => 'Invalid response'];
        } catch (\Exception $e) {
            Log::error('Send Telegram message error: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Configurer le webhook Telegram
     */
    public function setupWebhook(string $webhookUrl): array
    {
        try {
            if (empty($this->botToken)) {
                return ['ok' => false, 'error' => 'Bot token not configured'];
            }

            $response = Http::post($this->apiUrl . 'setWebhook', [
                'url' => $webhookUrl
            ]);

            $result = $response->json();
            return is_array($result) ? $result : ['ok' => false, 'error' => 'Invalid response'];
        } catch (\Exception $e) {
            Log::error('Setup webhook error: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Obtenir les informations du bot
     */
    public function getBotInfo(): array
    {
        try {
            if (empty($this->botToken)) {
                return ['ok' => false, 'error' => 'Bot token not configured'];
            }

            $response = Http::get($this->apiUrl . 'getMe');
            $data = $response->json();

            // Vérifier si $data est un tableau valide
            if ($data !== null && is_array($data) && isset($data['ok']) && $data['ok']) {
                return [
                    'username' => $data['result']['username'] ?? '',
                    'name' => $data['result']['first_name'] ?? '',
                    'id' => $data['result']['id'] ?? 0
                ];
            }

            return ['ok' => false, 'error' => 'Invalid bot info response'];
        } catch (\Exception $e) {
            Log::error('Get bot info error: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Vérifier si le bot est configuré
     */
    public function isConfigured(): bool
    {
        return !empty($this->botToken);
    }

    /**
     * Tester la connexion au bot
     */
    public function testConnection(): array
    {
        try {
            if (!$this->isConfigured()) {
                return ['success' => false, 'message' => 'Bot not configured'];
            }

            $info = $this->getBotInfo();

            if (isset($info['ok']) && $info['ok'] === false) {
                return ['success' => false, 'message' => 'Bot connection failed'];
            }

            return [
                'success' => true,
                'message' => 'Bot connected successfully',
                'bot' => $info
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }



     public function searchMovieOnTelegram(string $title, ?string $originalTitle = null, ?string $year = null, int $limit = 5): array
    {
        try {
            $searchQueries = $this->generateSearchQueries($title, $originalTitle, $year);
            $allResults = [];

            foreach ($searchQueries as $query) {
                $results = $this->searchTelegramChannels($query);
                $allResults = array_merge($allResults, $results);

                // Limiter pour éviter trop de requêtes
                if (count($allResults) >= $limit * 3) break;
            }

            // Filtrer et trier
            $filteredResults = $this->filterAndSortResults($allResults, $title);

            return array_slice($filteredResults, 0, $limit);

        } catch (\Exception $e) {
            Log::error('Search movie on Telegram error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Générer les requêtes de recherche
     */
    private function generateSearchQueries(string $title, ?string $originalTitle, ?string $year): array
    {
        $queries = [];
        $cleanTitle = $this->cleanTitle($title);

        // Requêtes françaises
        $queries[] = "{$cleanTitle} film complet";
        $queries[] = "{$cleanTitle} full movie";
        $queries[] = "{$cleanTitle} streaming";
        $queries[] = "{$cleanTitle} VF";
        $queries[] = "{$cleanTitle} VOSTFR";

        // Requêtes arabes
        $queries[] = "فيلم {$cleanTitle} كامل";
        $queries[] = "{$cleanTitle} فيلم";
        $queries[] = "{$cleanTitle} مدبلج";

        // Avec année
        if ($year) {
            $queries[] = "{$cleanTitle} {$year}";
            $queries[] = "{$cleanTitle} {$year} film";
            $queries[] = "{$cleanTitle} {$year} full movie";
        }

        // Titre original
        if ($originalTitle && $originalTitle !== $title) {
            $cleanOriginal = $this->cleanTitle($originalTitle);
            $queries[] = "{$cleanOriginal} full movie";
            $queries[] = "{$cleanOriginal} film complet";
            $queries[] = "فيلم {$cleanOriginal} كامل";
        }

        // Qualités
        $qualities = ['HD', '720p', '1080p', '4K', 'BluRay'];
        foreach ($qualities as $quality) {
            $queries[] = "{$cleanTitle} {$quality}";
            $queries[] = "{$cleanTitle} full movie {$quality}";
            $queries[] = "فيلم {$cleanTitle} {$quality}";
        }

        return array_unique($queries);
    }

    /**
     * Nettoyer le titre
     */
    private function cleanTitle(string $title): string
    {
        // Supprimer les caractères spéciaux
        $title = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $title);
        // Supprimer les espaces multiples
        $title = preg_replace('/\s+/', ' ', $title);
        return trim($title);
    }

    /**
     * Rechercher dans les canaux Telegram
     */
    private function searchTelegramChannels(string $query): array
    {
        $results = [];

        // Canaux configurés (vous pouvez les mettre dans config/telegram.php)
        $channels = config('telegram.movie_channels', [
            'Freemovies_Hd',
            'movie_collection',
            'cinema_world_hd',
            'full_movies_hd',
            'hollywood_movies_hd',
            'arabic_movies_hd',
            'french_movies_hd',
            'animation_movies_hd',
            'classic_movies_hd',
            'series_movies_hd',
        ]);

        foreach ($channels as $channel) {
            $channelName = strpos($channel, '@') === 0 ? $channel : "@{$channel}";

            // Pour l'instant, simulation réaliste
            // Dans la vraie vie: scraping web ou API
            $channelResults = $this->simulateChannelSearch($channelName, $query);
            $results = array_merge($results, $channelResults);

            // Limiter pour éviter trop d'appels
            if (count($results) >= 20) break;
        }

        return $results;
    }

    /**
     * Simulation de recherche (à remplacer par vraie API)
     */
    private function simulateChannelSearch(string $channel, string $query): array
    {
        // Simuler un délai de recherche
        usleep(100000); // 0.1 seconde

        $results = [];
        $channelName = str_replace('@', '', $channel);

        // Générer 0-3 résultats aléatoires pour la simulation
        $resultCount = rand(0, 3);

        for ($i = 0; $i < $resultCount; $i++) {
            $qualities = ['720p', '1080p', '4K', 'HD', 'SD'];
            $quality = $qualities[array_rand($qualities)];

            $languages = ['VF', 'VOSTFR', 'VO', 'مدبلج', 'عربي'];
            $language = $languages[array_rand($languages)];

            $results[] = [
                'title' => "Résultat depuis {$channelName}",
                'channel' => $channel,
                'channel_name' => $channelName,
                'link' => "https://t.me/{$channelName}/" . rand(1000, 9999),
                'quality' => $quality,
                'language' => $language,
                'size' => rand(700, 5000) . 'MB',
                'date' => date('Y-m-d H:i:s', time() - rand(0, 30 * 24 * 3600)), // Derniers 30 jours
                'type' => ['streaming', 'download'][rand(0, 1)],
                'trust_score' => rand(70, 100),
            ];
        }

        return $results;
    }

    /**
     * Filtrer et trier les résultats
     */
    private function filterAndSortResults(array $results, string $originalTitle): array
    {
        if (empty($results)) return [];

        // Éliminer les doublons basés sur le lien
        $uniqueResults = [];
        foreach ($results as $result) {
            $key = md5($result['link'] ?? $result['title']);
            if (!isset($uniqueResults[$key])) {
                $uniqueResults[$key] = $result;
            }
        }
        $results = array_values($uniqueResults);

        // Trier par score de qualité
        usort($results, function ($a, $b) use ($originalTitle) {
            $scoreA = $this->calculateResultScore($a, $originalTitle);
            $scoreB = $this->calculateResultScore($b, $originalTitle);

            return $scoreB <=> $scoreA;
        });

        return $results;
    }

    /**
     * Calculer le score d'un résultat
     */
    private function calculateResultScore(array $result, string $originalTitle): int
    {
        $score = 0;

        // Score basé sur la qualité
        $qualityScores = ['4K' => 100, '1080p' => 80, '720p' => 60, 'HD' => 40, 'SD' => 20];
        $score += $qualityScores[$result['quality']] ?? 10;

        // Score basé sur l'ancienneté (plus récent = mieux)
        if (isset($result['date'])) {
            $daysAgo = (time() - strtotime($result['date'])) / (24 * 3600);
            if ($daysAgo < 7) $score += 30; // Moins d'une semaine
            elseif ($daysAgo < 30) $score += 20; // Moins d'un mois
            elseif ($daysAgo < 90) $score += 10; // Moins de 3 mois
        }

        // Score de confiance
        $score += $result['trust_score'] ?? 50;

        // Bonus pour streaming
        if (isset($result['type']) && $result['type'] === 'streaming') {
            $score += 15;
        }

        // Vérifier correspondance avec le titre
        $titleMatch = stripos($result['title'], $originalTitle) !== false;
        if ($titleMatch) $score += 25;

        return $score;
    }

    /**
     * Générer le lien direct vers le bot pour ce film
     */
    public function generateBotLinkForMovie(string $title): string
    {
        $botUsername = env('TELEGRAM_BOT_USERNAME', 'tounsffix_bot');
        $encodedTitle = urlencode($title);

        return "https://t.me/{$botUsername}?start=search_{$encodedTitle}";
    }

    /**
     * Vérifier la disponibilité rapide
     */
    public function checkQuickAvailability(string $title): bool
    {
        // Vérification rapide en cache
        $cacheKey = 'telegram_availability_' . md5(strtolower($title));

        return cache()->remember($cacheKey, 3600, function () use ($title) {
            $quickQueries = [
                "{$title} film complet",
                "{$title} full movie",
                "فيلم {$title} كامل"
            ];

            foreach ($quickQueries as $query) {
                $results = $this->searchTelegramChannels($query);
                if (!empty($results)) {
                    return true;
                }
            }

            return false;
        });
    }
}

