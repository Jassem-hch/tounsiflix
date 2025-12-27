<?php

namespace App\Console\Commands;

use App\Models\Movie;
use App\Models\StreamingLink;
use App\Services\YouTubeService;
use Illuminate\Console\Command;

class FetchYouTubeLinks extends Command
{
    protected $signature = 'youtube:fetch
                            {--limit=10 : Nombre de films à traiter}
                            {--type=movie : Type (movie ou trailer)}
                            {--skip-existing : Ignorer les films avec liens YouTube}';

    protected $description = 'Recherche des films gratuits sur YouTube';

    public function handle()
    {
        $limit = $this->option('limit');
        $type = $this->option('type');
        $skipExisting = $this->option('skip-existing');

        $this->info("🎬 Recherche YouTube ({$type}) pour {$limit} films...");

        // Construction de la requête
        $query = Movie::query();

        if ($skipExisting) {
            $query->whereDoesntHave('streamingLinks', function ($q) use ($type) {
                $q->where('platform', 'youtube')
                  ->where('type', $type);
            });
        }

        $movies = $query->inRandomOrder()
                       ->take($limit)
                       ->get();

        $youtubeService = new YouTubeService();
        $stats = ['found' => 0, 'trailers' => 0, 'failed' => 0];

        $bar = $this->output->createProgressBar($movies->count());

        foreach ($movies as $movie) {
            try {
                if ($type === 'movie') {
                    $result = $youtubeService->findFreeMovie($movie);

                    if ($result) {
                        $this->saveLink($movie, $result);
                        $stats['found']++;
                        $this->line("\n✅ Film: {$result['title']}");
                    } else {
                        $stats['failed']++;
                    }
                } else {
                    $trailers = $youtubeService->findTrailers($movie);

                    foreach ($trailers as $trailer) {
                        $this->saveLink($movie, $trailer);
                        $stats['trailers']++;
                    }

                    if (count($trailers) > 0) {
                        $this->line("\n🎥 {$movie->title}: " . count($trailers) . " bande(s)-annonce(s)");
                    }
                }

                // Pause importante pour YouTube API limits
                sleep(2);

            } catch (\Exception $e) {
                $this->error("Erreur: " . $e->getMessage());
                $stats['failed']++;
            }

            $bar->advance();
        }

        $bar->finish();

        $this->newLine(2);
        $this->info("📊 Résultats YouTube:");
        $this->table(
            ['Type', 'Count'],
            [
                ['Films complets', $stats['found']],
                ['Bandes-annonces', $stats['trailers']],
                ['Non trouvés', $stats['failed']],
            ]
        );

        return 0;
    }

    private function saveLink($movie, $data)
    {
        StreamingLink::updateOrCreate(
            [
                'movie_id' => $movie->id,
                'platform' => 'youtube',
                'type' => $data['type'],
                'url' => $data['url']
            ],
            [
                'quality' => $data['quality'] ?? 'HD',
                'is_free' => true,
                'language' => $data['language'] ?? 'en',
                'metadata' => json_encode([
                    'title' => $data['title'],
                    'channel' => $data['channel'] ?? '',
                    'thumbnail' => $data['thumbnail'] ?? ''
                ]),
                'last_checked' => now()
            ]
        );
    }
}
