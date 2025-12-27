<?php

namespace App\Console\Commands;

use App\Models\Movie;
use App\Models\StreamingLink;
use App\Services\TubiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class FetchTubiLinks extends Command
{
    protected $signature = 'tubi:fetch
                            {--limit=50 : Nombre de films à traiter}
                            {--start=0 : ID de départ}
                            {--skip-existing : Ignorer les films ayant déjà des liens}
                            {--force : Forcer la recherche même si lien existe}';

    protected $description = 'Recherche et enregistre les liens TUBI pour les films';

    public function handle()
    {
        $limit = (int) $this->option('limit');
        $start = (int) $this->option('start');
        $skipExisting = $this->option('skip-existing');
        $force = $this->option('force');

        $this->info("🎬 Début de la collecte TUBI pour {$limit} films...");
        $this->line("==============================================");

        // Construction de la requête
        $query = Movie::query();

        if ($skipExisting && !$force) {
            $query->whereDoesntHave('streamingLinks', function ($q) {
                $q->where('platform', 'tubi');
            });
        }

        if ($start > 0) {
            $query->where('id', '>=', $start);
        }

        $movies = $query->orderBy('popularity', 'desc')
                       ->take($limit)
                       ->get();

        if ($movies->isEmpty()) {
            $this->error("❌ Aucun film trouvé dans la base de données.");
            return 1;
        }

        $this->info("📊 Films à traiter: " . $movies->count());

        $bar = $this->output->createProgressBar($movies->count());
        $bar->start();

        $stats = [
            'found' => 0,
            'not_found' => 0,
            'errors' => 0,
            'skipped' => 0
        ];

        $tubiService = new TubiService();

        foreach ($movies as $movie) {
            try {
                // Vérifier si le film a déjà un lien TUBI
                $existingLink = $movie->streamingLinks()
                    ->where('platform', 'tubi')
                    ->first();

                if ($existingLink && !$force) {
                    $stats['skipped']++;
                    $this->line("\n⏭️  Skippé (déjà un lien): {$movie->title}");
                } else {
                    // Rechercher sur TUBI
                    $this->line("\n🔍 Recherche: {$movie->title}");

                    $result = $tubiService->findMovie($movie);

                    if ($result) {
                        // Enregistrer ou mettre à jour le lien
                        StreamingLink::updateOrCreate(
                            [
                                'movie_id' => $movie->id,
                                'platform' => 'tubi',
                                'url' => $result['url']
                            ],
                            [
                                'type' => 'movie',
                                'quality' => $result['quality'] ?? 'HD',
                                'is_free' => true,
                                'language' => 'en',
                                'metadata' => json_encode([
                                    'match_score' => $result['match_score'] ?? 0,
                                    'found_title' => $result['title'] ?? '',
                                    'searched_title' => $movie->title
                                ]),
                                'last_checked' => now()
                            ]
                        );

                        $stats['found']++;
                        $this->info("✅ Trouvé: {$result['title']}");
                        $this->line("   📎 Lien: {$result['url']}");
                        $this->line("   ⭐ Score: " . ($result['match_score'] ?? 'N/A'));
                    } else {
                        $stats['not_found']++;
                        $this->warn("❌ Non trouvé: {$movie->title}");
                    }
                }

                // Pause pour éviter le blocage IP
                sleep(rand(1, 3));

            } catch (\Exception $e) {
                $stats['errors']++;
                $this->error("💥 Erreur sur {$movie->title}: " . $e->getMessage());
                Log::error('TUBI fetch error: ' . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();

        // Affichage des statistiques
        $this->newLine(2);
        $this->line("==============================================");
        $this->info("📈 STATISTIQUES DE LA COLLECTE:");
        $this->line("==============================================");
        $this->table(
            ['Métrique', 'Valeur'],
            [
                ['🎬 Films traités', $movies->count()],
                ['✅ Liens trouvés', $stats['found']],
                ['❌ Non trouvés', $stats['not_found']],
                ['⏭️  Skippés', $stats['skipped']],
                ['💥 Erreurs', $stats['errors']],
                ['📊 Taux de réussite', round(($stats['found'] / $movies->count()) * 100, 2) . '%'],
            ]
        );

        // Sauvegarde des statistiques
        $this->saveStats($stats);

        $this->info("🎉 Collecte TUBI terminée avec succès!");

        return 0;
    }

    /**
     * Sauvegarde des statistiques
     */
    private function saveStats($stats)
    {
        $logData = [
            'date' => now()->toDateTimeString(),
            'stats' => $stats,
            'type' => 'tubi_collection'
        ];

        $logFile = storage_path('logs/tubi_collection.json');
        $existingData = [];

        if (file_exists($logFile)) {
            $existingData = json_decode(file_get_contents($logFile), true) ?? [];
        }

        $existingData[] = $logData;
        file_put_contents($logFile, json_encode($existingData, JSON_PRETTY_PRINT));

        $this->info("📝 Statistiques sauvegardées dans: " . $logFile);
    }
}
