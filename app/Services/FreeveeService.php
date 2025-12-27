<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Services\TMDBService;
use App\Services\TubiService;
use App\Services\YouTubeSimpleService;
use App\Services\FreeveeService;
use App\Services\CrackleService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    private $tmdb;
    private $tubiService;
    private $youtubeService;
    private $freeveeService;
    private $crackleService;

    public function __construct(TMDBService $tmdb)
    {
        $this->tmdb = $tmdb;
        $this->tubiService = new TubiService();
        $this->youtubeService = new YouTubeSimpleService();
        $this->freeveeService = new FreeveeService();
        $this->crackleService = new CrackleService();
    }

    public function show($id)
    {
        $isTmdbId = is_numeric($id);

        if ($isTmdbId) {
            // Récupérer depuis TMDB
            $movie = $this->tmdb->getMovieDetails($id);

            if (!$movie) {
                return redirect()->route('movies.index')->with('error', 'Film non trouvé.');
            }

            // Récupérer les suggestions
            $suggestions = $this->tmdb->getMovieRecommendations($id);
        } else {
            // Récupérer depuis la base de données
            $movie = Movie::find($id);

            if (!$movie) {
                return redirect()->route('movies.index')->with('error', 'Film non trouvé.');
            }

            // Récupérer les suggestions depuis TMDB
            $suggestions = [];
            if ($movie->tmdb_id) {
                $suggestions = $this->tmdb->getMovieRecommendations($movie->tmdb_id);
            }
        }

        // Récupérer les liens de streaming
        $free_links = $movie->streamingLinks ?? collect();

        // Générer les liens pour chaque plateforme
        $youtube_link = $this->youtubeService->getLinkForMovie($movie);
        $freevee_link = $this->freeveeService->getLinkForMovie($movie);
        $crackle_link = $this->crackleService->getLinkForMovie($movie);

        // Vérifier la disponibilité sur Tubi
        $has_tubi_link = false;
        if ($free_links->isNotEmpty()) {
            foreach ($free_links as $link) {
                if ($link->platform === 'tubi') {
                    $has_tubi_link = true;
                    break;
                }
            }
        }

        return view('movies.show', [
            'movie' => $movie,
            'suggestions' => $suggestions,
            'isTmdbId' => $isTmdbId,
            'pageTitle' => $movie->title,

            // Liens de streaming
            'free_links' => $free_links,
            'has_free_links' => $free_links->isNotEmpty(),
            'has_tubi_link' => $has_tubi_link,

            // Liens des plateformes
            'youtube_link' => $youtube_link,
            'freevee_link' => $freevee_link,
            'crackle_link' => $crackle_link,
            'has_youtube_link' => true,
            'has_freevee_link' => true,
            'has_crackle_link' => true,
        ]);
    }

    /**
     * Afficher les films disponibles sur YouTube
     */
    public function youtubeMovies(Request $request)
    {
        $query = Movie::query();

        if ($request->has('q')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('original_title', 'like', '%' . $request->q . '%');
            });
        }

        $query->orderBy('popularity', 'desc');
        $movies = $query->paginate(24);

        return view('movies.youtube', [
            'movies' => $movies,
            'youtubeService' => $this->youtubeService,
            'pageTitle' => 'Films sur YouTube'
        ]);
    }

    /**
     * Afficher les films disponibles sur Freevee
     */
    public function freeveeMovies(Request $request)
    {
        $query = Movie::query();

        if ($request->has('q')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('original_title', 'like', '%' . $request->q . '%');
            });
        }

        // Récupérer tous les films connus sur Freevee
        $freeveeMovies = $this->freeveeService->getAllFreeveeMovies();
        $freeveeTitles = array_keys($freeveeMovies);

        // Filtrer les films disponibles sur Freevee
        $query->whereIn('title', $freeveeTitles);
        $query->orderBy('popularity', 'desc');

        $movies = $query->paginate(24);

        return view('movies.freevee', [
            'movies' => $movies,
            'freeveeService' => $this->freeveeService,
            'pageTitle' => 'Films sur Amazon Freevee',
            'freeveeMovies' => $freeveeMovies
        ]);
    }

    /**
     * Afficher les films disponibles sur Crackle
     */
    public function crackleMovies(Request $request)
    {
        $query = Movie::query();

        if ($request->has('q')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('original_title', 'like', '%' . $request->q . '%');
            });
        }

        // Récupérer tous les films connus sur Crackle
        $crackleMovies = $this->crackleService->getAllCrackleMovies();
        $crackleTitles = array_keys($crackleMovies);

        // Filtrer les films disponibles sur Crackle
        $query->whereIn('title', $crackleTitles);
        $query->orderBy('popularity', 'desc');

        $movies = $query->paginate(24);

        return view('movies.crackle', [
            'movies' => $movies,
            'crackleService' => $this->crackleService,
            'pageTitle' => 'Films sur Crackle',
            'crackleMovies' => $crackleMovies
        ]);
    }

    /**
     * Tous les films streaming
     */
    public function streamingMovies(Request $request)
    {
        $query = Movie::query();

        if ($request->has('q')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('original_title', 'like', '%' . $request->q . '%');
            });
        }

        // Filtrer par plateforme
        if ($request->has('platform')) {
            $platform = $request->platform;

            if ($platform === 'youtube') {
                // Tous les films ont YouTube
            } elseif ($platform === 'freevee') {
                $freeveeMovies = $this->freeveeService->getAllFreeveeMovies();
                $freeveeTitles = array_keys($freeveeMovies);
                $query->whereIn('title', $freeveeTitles);
            } elseif ($platform === 'crackle') {
                $crackleMovies = $this->crackleService->getAllCrackleMovies();
                $crackleTitles = array_keys($crackleMovies);
                $query->whereIn('title', $crackleTitles);
            } elseif ($platform === 'tubi') {
                // Pour Tubi, on vérifie les liens en base
                $query->whereHas('streamingLinks', function($q) {
                    $q->where('platform', 'tubi');
                });
            }
        }

        $query->orderBy('popularity', 'desc');
        $movies = $query->paginate(24);

        return view('movies.streaming', [
            'movies' => $movies,
            'youtubeService' => $this->youtubeService,
            'freeveeService' => $this->freeveeService,
            'crackleService' => $this->crackleService,
            'pageTitle' => 'Films Streaming Gratuits',
            'selectedPlatform' => $request->platform ?? 'all'
        ]);
    }
}
