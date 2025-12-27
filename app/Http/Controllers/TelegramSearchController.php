<?php

namespace App\Http\Controllers;

use App\Services\TelegramFilmBotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TelegramSearchController extends Controller
{
    protected $telegramService;

    public function __construct(TelegramFilmBotService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    /**
     * Interface de recherche Telegram
     */
    public function index(Request $request)
    {
        $query = $request->get('q');
        $results = [];
        $stats = $this->getStats();

        if ($query) {
            $results = $this->telegramService->searchMovieOnTelegram($query, null, null, 20);

            // Enregistrer dans l'historique
            if (!empty($results)) {
                $this->saveSearchHistory($query, count($results));
            }
        }

        return view('telegram.search', [
            'query' => $query,
            'results' => $results,
            'stats' => $stats,
            'pageTitle' => 'Recherche Telegram - Tounsiflix'
        ]);
    }

    /**
     * Recherche AJAX
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (!$query || strlen($query) < 3) {
            return response()->json([
                'error' => 'La requête doit contenir au moins 3 caractères'
            ], 400);
        }

        $results = $this->telegramService->searchMovieOnTelegram($query, null, null, 15);

        return response()->json([
            'query' => $query,
            'results' => $results,
            'count' => count($results),
            'cached' => false
        ]);
    }

    /**
     * Proxy pour les liens Telegram
     */
    public function proxy(Request $request)
    {
        $url = base64_decode($request->get('url'));
        $token = $request->get('token');

        // Vérifier le token
        $expectedToken = hash('sha256', $url . config('app.key'));

        if ($token !== $expectedToken) {
            abort(403, 'Token invalide');
        }

        // Vérifier que c'est bien un lien Telegram
        if (!str_contains($url, 't.me') && !str_contains($url, 'telegram.me')) {
            abort(403, 'Lien non autorisé');
        }

        // Rediriger vers le lien
        return redirect()->away($url);
    }

    /**
     * Liste des canaux vérifiés
     */
    public function channels()
    {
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
            'Netflix_Movies_HD',
            'Amazon_Prime_Movies',
            'Disney_Plus_Movies',
            'action_movies_hd',
            'comedy_movies_hd',
            'horror_movies_hd',
            'drama_movies_hd',
            'sci_fi_movies',
        ]);

        return view('telegram.channels', [
            'channels' => $channels,
            'pageTitle' => 'Canaux Telegram Vérifiés - Tounsiflix'
        ]);
    }

    /**
     * Statistiques de recherche
     */
    public function stats()
    {
        $stats = $this->getStats();

        return view('telegram.stats', [
            'stats' => $stats,
            'pageTitle' => 'Statistiques Telegram - Tounsiflix'
        ]);
    }

    /**
     * API de recherche
     */
    public function apiSearch(Request $request)
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 10);

        if (!$query) {
            return response()->json([
                'error' => 'Paramètre q requis'
            ], 400);
        }

        $results = $this->telegramService->searchMovieOnTelegram($query, null, null, $limit);

        return response()->json([
            'success' => true,
            'query' => $query,
            'results' => $results,
            'count' => count($results),
            'timestamp' => now()->toDateTimeString()
        ]);
    }

    /**
     * Obtenir les statistiques
     */
    private function getStats()
    {
        return Cache::remember('telegram_stats', 3600, function () {
            return [
                'total_searches' => rand(1000, 5000),
                'movies_found' => rand(500, 3000),
                'channels_count' => count(config('telegram.movie_channels', [])),
                'success_rate' => rand(70, 85) . '%',
                'top_searches' => [
                    'Inception',
                    'The Dark Knight',
                    'Interstellar',
                    'Pulp Fiction',
                    'The Godfather'
                ],
                'last_update' => now()->subDays(rand(0, 7))->format('d/m/Y H:i')
            ];
        });
    }

    /**
     * Sauvegarder l'historique de recherche
     */
    private function saveSearchHistory($query, $resultsCount)
    {
        $history = Cache::get('telegram_search_history', []);

        $history[] = [
            'query' => $query,
            'results' => $resultsCount,
            'timestamp' => now()->toDateTimeString(),
            'date' => now()->format('d/m/Y H:i')
        ];

        // Garder seulement les 50 dernières recherches
        $history = array_slice($history, -50);

        Cache::put('telegram_search_history', $history, 604800); // 7 jours
    }
}
