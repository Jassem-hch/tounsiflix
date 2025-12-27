<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use Illuminate\Http\Request;
use App\Services\TMDBService;
use App\Models\Movie;
use App\Models\Video;
use App\Models\FilmRequest;
use App\Models\StreamingLink;
use App\Services\YouTubeSimpleService;
use App\Services\FilmSearchService;
use App\Services\TelegramFilmBotService;

class MovieController extends Controller
{
    protected $tmdb;
    protected $youtubeService;
    protected $filmSearchService;
    protected $telegramService;

    public function __construct(TMDBService $tmdb, YouTubeSimpleService $youtubeService)
    {
        $this->tmdb = $tmdb;
        $this->youtubeService = $youtubeService;

        // Vérifier si le service existe avant de l'instancier
        if (class_exists(FilmSearchService::class)) {
            $this->filmSearchService = new FilmSearchService();
        }

        // Initialiser le service Telegram si disponible
        if (class_exists(TelegramFilmBotService::class)) {
            $this->telegramService = new TelegramFilmBotService();
        }
    }

    /**
     * Afficher la page d'accueil avec les films populaires
     */
    public function index(Request $request)
    {
        $page = $request->input('page', 1);

        // Récupérer les films populaires depuis TMDb
        $popularMovies = $this->tmdb->getPopularMovies($page);
        $movies = $popularMovies['results'] ?? [];
        $totalPages = $popularMovies['total_pages'] ?? 1;
        $totalResults = $popularMovies['total_results'] ?? 0;

        // Formater les données des films
        $formattedMovies = [];
        foreach ($movies as $movie) {
            // Vérifier si le film existe dans notre base de données
            $dbMovie = Movie::where('tmdb_id', $movie['id'])->first();

            // Vérification sécurisée de la vidéo
            $hasVideo = false;
            $videoUrl = null;

            if ($dbMovie) {
                $hasVideo = $dbMovie->hasVideo();
                $videoUrl = $dbMovie->video_url;
            }

            $formattedMovies[] = [
                'id' => $movie['id'],
                'db_id' => $dbMovie ? $dbMovie->id : null,
                'title' => $movie['title'],
                'original_title' => $movie['original_title'],
                'overview' => $movie['overview'],
                'poster_url' => $this->tmdb->getImageUrl($movie['poster_path'] ?? '', 'medium', 'poster'),
                'backdrop_url' => $this->tmdb->getImageUrl($movie['backdrop_path'] ?? '', 'medium', 'backdrop'),
                'release_date' => $movie['release_date'] ?? '',
                'vote_average' => $movie['vote_average'] ?? 0,
                'vote_count' => $movie['vote_count'] ?? 0,
                'genres' => $movie['genre_ids'] ?? [],
                'has_video' => $hasVideo,
                'video_url' => $videoUrl,
            ];
        }

        // Récupérer les genres pour le filtre
        $genres = $this->tmdb->getMovieGenres();

        return view('movies.index', [
            'movies' => $formattedMovies,
            'genres' => $genres,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
            'pageTitle' => 'Films Populaires'
        ]);
    }

    /**
     * Afficher les films les mieux notés
     */
    public function topRated(Request $request)
    {
        $page = $request->input('page', 1);

        // Récupérer les films mieux notés depuis TMDb
        $topRatedMovies = $this->tmdb->getTopRatedMovies($page);
        $movies = $topRatedMovies['results'] ?? [];
        $totalPages = $topRatedMovies['total_pages'] ?? 1;
        $totalResults = $topRatedMovies['total_results'] ?? 0;

        // Formater les données des films
        $formattedMovies = [];
        foreach ($movies as $movie) {
            // Vérifier si le film existe dans notre base de données
            $dbMovie = Movie::where('tmdb_id', $movie['id'])->first();

            // Vérification sécurisée de la vidéo
            $hasVideo = false;
            $videoUrl = null;

            if ($dbMovie) {
                $hasVideo = $dbMovie->hasVideo();
                $videoUrl = $dbMovie->video_url;
            }

            $formattedMovies[] = [
                'id' => $movie['id'],
                'db_id' => $dbMovie ? $dbMovie->id : null,
                'title' => $movie['title'],
                'original_title' => $movie['original_title'],
                'overview' => $movie['overview'],
                'poster_url' => $this->tmdb->getImageUrl($movie['poster_path'] ?? '', 'medium', 'poster'),
                'backdrop_url' => $this->tmdb->getImageUrl($movie['backdrop_path'] ?? '', 'medium', 'backdrop'),
                'release_date' => $movie['release_date'] ?? '',
                'vote_average' => $movie['vote_average'] ?? 0,
                'vote_count' => $movie['vote_count'] ?? 0,
                'genres' => $movie['genre_ids'] ?? [],
                'has_video' => $hasVideo,
                'video_url' => $videoUrl,
            ];
        }

        // Récupérer les genres pour le filtre
        $genres = $this->tmdb->getMovieGenres();

        return view('movies.index', [
            'movies' => $formattedMovies,
            'genres' => $genres,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
            'pageTitle' => 'Films Mieux Notés'
        ]);
    }

    /**
     * Afficher les films à l'affiche
     */
    public function nowPlaying(Request $request)
    {
        $page = $request->input('page', 1);

        // Récupérer les films à l'affiche depuis TMDb
        $nowPlayingMovies = $this->tmdb->getNowPlayingMovies($page);
        $movies = $nowPlayingMovies['results'] ?? [];
        $totalPages = $nowPlayingMovies['total_pages'] ?? 1;
        $totalResults = $nowPlayingMovies['total_results'] ?? 0;

        // Formater les données des films
        $formattedMovies = [];
        foreach ($movies as $movie) {
            // Vérifier si le film existe dans notre base de données
            $dbMovie = Movie::where('tmdb_id', $movie['id'])->first();

            // Vérification sécurisée de la vidéo
            $hasVideo = false;
            $videoUrl = null;

            if ($dbMovie) {
                $hasVideo = $dbMovie->hasVideo();
                $videoUrl = $dbMovie->video_url;
            }

            $formattedMovies[] = [
                'id' => $movie['id'],
                'db_id' => $dbMovie ? $dbMovie->id : null,
                'title' => $movie['title'],
                'original_title' => $movie['original_title'],
                'overview' => $movie['overview'],
                'poster_url' => $this->tmdb->getImageUrl($movie['poster_path'] ?? '', 'medium', 'poster'),
                'backdrop_url' => $this->tmdb->getImageUrl($movie['backdrop_path'] ?? '', 'medium', 'backdrop'),
                'release_date' => $movie['release_date'] ?? '',
                'vote_average' => $movie['vote_average'] ?? 0,
                'vote_count' => $movie['vote_count'] ?? 0,
                'genres' => $movie['genre_ids'] ?? [],
                'has_video' => $hasVideo,
                'video_url' => $videoUrl,
            ];
        }

        // Récupérer les genres pour le filtre
        $genres = $this->tmdb->getMovieGenres();

        return view('movies.index', [
            'movies' => $formattedMovies,
            'genres' => $genres,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
            'pageTitle' => 'Films à l\'Affiche'
        ]);
    }

    /**
     * Afficher les films à venir
     */
    public function upcoming(Request $request)
    {
        $page = $request->input('page', 1);

        // Récupérer les films à venir depuis TMDb
        $upcomingMovies = $this->tmdb->getUpcomingMovies($page);
        $movies = $upcomingMovies['results'] ?? [];
        $totalPages = $upcomingMovies['total_pages'] ?? 1;
        $totalResults = $upcomingMovies['total_results'] ?? 0;

        // Formater les données des films
        $formattedMovies = [];
        foreach ($movies as $movie) {
            // Vérifier si le film existe dans notre base de données
            $dbMovie = Movie::where('tmdb_id', $movie['id'])->first();

            // Vérification sécurisée de la vidéo
            $hasVideo = false;
            $videoUrl = null;

            if ($dbMovie) {
                $hasVideo = $dbMovie->hasVideo();
                $videoUrl = $dbMovie->video_url;
            }

            $formattedMovies[] = [
                'id' => $movie['id'],
                'db_id' => $dbMovie ? $dbMovie->id : null,
                'title' => $movie['title'],
                'original_title' => $movie['original_title'],
                'overview' => $movie['overview'],
                'poster_url' => $this->tmdb->getImageUrl($movie['poster_path'] ?? '', 'medium', 'poster'),
                'backdrop_url' => $this->tmdb->getImageUrl($movie['backdrop_path'] ?? '', 'medium', 'backdrop'),
                'release_date' => $movie['release_date'] ?? '',
                'vote_average' => $movie['vote_average'] ?? 0,
                'vote_count' => $movie['vote_count'] ?? 0,
                'genres' => $movie['genre_ids'] ?? [],
                'has_video' => $hasVideo,
                'video_url' => $videoUrl,
            ];
        }

        // Récupérer les genres pour le filtre
        $genres = $this->tmdb->getMovieGenres();

        return view('movies.index', [
            'movies' => $formattedMovies,
            'genres' => $genres,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
            'pageTitle' => 'Films à Venir'
        ]);
    }

    /**
     * Afficher les films par genre
     */
    public function byGenre(Request $request, $genreId)
    {
        $page = $request->input('page', 1);

        // Récupérer les films du genre
        $moviesData = $this->tmdb->getMoviesByGenre($genreId, $page);
        $movies = $moviesData['results'] ?? [];
        $totalPages = $moviesData['total_pages'] ?? 1;
        $totalResults = $moviesData['total_results'] ?? 0;

        // Formater les films
        $formattedMovies = [];
        foreach ($movies as $movie) {
            // Vérifier si le film existe dans notre base de données
            $dbMovie = Movie::where('tmdb_id', $movie['id'])->first();

            // Vérification sécurisée de la vidéo
            $hasVideo = false;
            $videoUrl = null;

            if ($dbMovie) {
                $hasVideo = $dbMovie->hasVideo();
                $videoUrl = $dbMovie->video_url;
            }

            $formattedMovies[] = [
                'id' => $movie['id'],
                'db_id' => $dbMovie ? $dbMovie->id : null,
                'title' => $movie['title'],
                'original_title' => $movie['original_title'],
                'overview' => $movie['overview'],
                'poster_url' => $this->tmdb->getImageUrl($movie['poster_path'] ?? '', 'medium', 'poster'),
                'backdrop_url' => $this->tmdb->getImageUrl($movie['backdrop_path'] ?? '', 'medium', 'backdrop'),
                'release_date' => $movie['release_date'] ?? '',
                'vote_average' => $movie['vote_average'] ?? 0,
                'vote_count' => $movie['vote_count'] ?? 0,
                'genres' => $movie['genre_ids'] ?? [],
                'has_video' => $hasVideo,
                'video_url' => $videoUrl,
            ];
        }

        // Récupérer tous les genres
        $genres = $this->tmdb->getMovieGenres();

        // Trouver le genre actuel
        $currentGenre = collect($genres)->firstWhere('id', $genreId);

        if (!$currentGenre) {
            return redirect()->route('movies.index')
                ->with('error', 'Genre non trouvé');
        }

        return view('movies.index', [
            'movies' => $formattedMovies,
            'genres' => $genres,
            'currentGenre' => $currentGenre,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
            'genreId' => $genreId,
            'pageTitle' => "Films " . $currentGenre['name']
        ]);
    }

    /**
     * Rechercher des films
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $page = $request->input('page', 1);

        if (empty($query)) {
            return redirect()->route('movies.index');
        }

        // Rechercher les films
        $searchResults = $this->tmdb->searchMovies($query, $page);
        $movies = $searchResults['results'] ?? [];
        $totalPages = $searchResults['total_pages'] ?? 1;
        $totalResults = $searchResults['total_results'] ?? 0;

        // Formater les films
        $formattedMovies = [];
        foreach ($movies as $movie) {
            // Vérifier si le film existe dans notre base de données
            $dbMovie = Movie::where('tmdb_id', $movie['id'])->first();

            // Vérification sécurisée de la vidéo
            $hasVideo = false;
            $videoUrl = null;

            if ($dbMovie) {
                $hasVideo = $dbMovie->hasVideo();
                $videoUrl = $dbMovie->video_url;
            }

            $formattedMovies[] = [
                'id' => $movie['id'],
                'db_id' => $dbMovie ? $dbMovie->id : null,
                'title' => $movie['title'],
                'original_title' => $movie['original_title'],
                'overview' => $movie['overview'],
                'poster_url' => $this->tmdb->getImageUrl($movie['poster_path'] ?? '', 'medium', 'poster'),
                'backdrop_url' => $this->tmdb->getImageUrl($movie['backdrop_path'] ?? '', 'medium', 'backdrop'),
                'release_date' => $movie['release_date'] ?? '',
                'vote_average' => $movie['vote_average'] ?? 0,
                'vote_count' => $movie['vote_count'] ?? 0,
                'genres' => $movie['genre_ids'] ?? [],
                'has_video' => $hasVideo,
                'video_url' => $videoUrl,
            ];
        }

        // Récupérer les genres pour le filtre
        $genres = $this->tmdb->getMovieGenres();

        return view('movies.index', [
            'movies' => $formattedMovies,
            'genres' => $genres,
            'query' => $query,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
            'pageTitle' => "Résultats pour : " . $query
        ]);
    }

    /**
     * Afficher les détails d'un film avec liens YouTube
     */
    public function show($id)
    {
        // D'abord vérifier si c'est un ID TMDb ou notre ID
        $movie = Movie::with(['video', 'streamingLinks' => function($query) {
            $query->where('is_free', true)
                  ->orderBy('platform')
                  ->orderBy('quality', 'desc');
        }])->where('tmdb_id', $id)->orWhere('id', $id)->first();

        $isTmdbId = false;
        $movieTitle = '';

        if (!$movie) {
            // Le film n'existe pas dans notre DB, chercher dans TMDb
            $movieData = $this->tmdb->getMovieDetails($id);

            if (isset($movieData['error'])) {
                return redirect()->route('movies.index')
                    ->with('error', 'Film non trouvé');
            }

            $isTmdbId = true;
            $movieTitle = $movieData['title'];

            // Créer un objet temporaire pour la vue
            $movie = (object)[
                'id' => $movieData['id'],
                'tmdb_id' => $movieData['id'],
                'title' => $movieData['title'],
                'original_title' => $movieData['original_title'],
                'overview' => $movieData['overview'],
                'poster_path' => $movieData['poster_path'],
                'backdrop_path' => $movieData['backdrop_path'],
                'release_date' => $movieData['release_date'],
                'runtime' => $movieData['runtime'] ?? 0,
                'vote_average' => $movieData['vote_average'],
                'vote_count' => $movieData['vote_count'],
                'genres' => $movieData['genres'] ?? [],
                'cast' => array_slice($movieData['credits']['cast'] ?? [], 0, 10),
                'crew' => array_slice($movieData['credits']['crew'] ?? [], 0, 5),
                'videos' => $movieData['videos']['results'] ?? [],
                'similar' => array_slice($movieData['similar']['results'] ?? [], 0, 6),
                'video' => null,
                'hasVideo' => false,
                'streamingLinks' => collect(),
            ];

            // Ajouter les URLs d'images
            $movie->poster_url = $this->tmdb->getImageUrl($movie->poster_path, 'large', 'poster');
            $movie->backdrop_url = $this->tmdb->getImageUrl($movie->backdrop_path, 'large', 'backdrop');

        } else {
            // Le film existe dans notre DB, formater les données
            $movieTitle = $movie->title;
            $movie->poster_url = $movie->poster_url;
            $movie->backdrop_url = $movie->backdrop_url;
            $movie->hasVideo = $movie->hasVideo();
            $movie->streamingLinks = $movie->streamingLinks;

            // Récupérer les données TMDb à jour si besoin
            if ($movie->needsSync()) {
                $movieData = $this->tmdb->getMovieDetails($movie->tmdb_id);

                if (!isset($movieData['error'])) {
                    $movie->genres = $movieData['genres'] ?? [];
                    $movie->cast = array_slice($movieData['credits']['cast'] ?? [], 0, 10);
                    $movie->crew = array_slice($movieData['credits']['crew'] ?? [], 0, 5);
                    $movie->similar = array_slice($movieData['similar']['results'] ?? [], 0, 6);
                    $movie->videos = $movieData['videos']['results'] ?? [];
                }
            }
        }

        // Récupérer les suggestions (films similaires)
        $suggestions = [];
        if (isset($movie->similar) && !empty($movie->similar)) {
            foreach ($movie->similar as $similar) {
                $dbSimilar = Movie::where('tmdb_id', $similar['id'])->first();
                $suggestions[] = [
                    'id' => $similar['id'],
                    'db_id' => $dbSimilar ? $dbSimilar->id : null,
                    'title' => $similar['title'],
                    'poster_url' => $this->tmdb->getImageUrl($similar['poster_path'] ?? '', 'medium', 'poster'),
                    'has_video' => $dbSimilar ? $dbSimilar->hasVideo() : false,
                ];
            }
        }

        // Passer seulement le titre du film au service YouTube
        $youtubeLink = $this->youtubeService->getLinkForMovie($movieTitle ?: $movie->title);

        return view('movies.show', [
            'movie' => $movie,
            'suggestions' => $suggestions,
            'isTmdbId' => $isTmdbId,
            'pageTitle' => $movieTitle ?: $movie->title,
            'free_links' => $movie->streamingLinks ?? collect(),
            'has_free_links' => isset($movie->streamingLinks) && $movie->streamingLinks->isNotEmpty(),
            'youtube_link' => $youtubeLink,
            'has_youtube_link' => !empty($youtubeLink),
        ]);
    }

    /**
     * Afficher la page de lecture vidéo
     */
    public function play($id)
    {
        // Chercher le film par ID TMDb ou notre ID
        $movie = Movie::where('tmdb_id', $id)->orWhere('id', $id)->first();

        if (!$movie) {
            return redirect()->route('movies.show', $id)
                           ->with('error', 'Film non trouvé dans notre bibliothèque');
        }

        if (!$movie->hasVideo()) {
            return redirect()->route('movies.show', $movie->tmdb_id)
                           ->with('error', 'Cette vidéo n\'est pas disponible pour le moment.');
        }

        // Incrémenter les vues
        if ($movie->video) {
            $movie->video->incrementViews();
        }

        // Récupérer les suggestions
        $suggestions = $movie->relatedMovies(6);

        return view('movies.play', [
            'movie' => $movie,
            'suggestions' => $suggestions,
            'pageTitle' => 'Regarder : ' . $movie->title
        ]);
    }

    /**
     * Ajouter un film à notre base de données depuis TMDb
     */
    public function addToLibrary($tmdbId)
    {
        // Vérifier si le film existe déjà
        $existingMovie = Movie::where('tmdb_id', $tmdbId)->first();

        if ($existingMovie) {
            return redirect()->route('movies.show', $existingMovie->id)
                           ->with('info', 'Ce film est déjà dans votre bibliothèque.');
        }

        // Récupérer les données du film depuis TMDb
        $movieData = $this->tmdb->getMovieDetails($tmdbId);

        if (isset($movieData['error'])) {
            return redirect()->route('movies.show', $tmdbId)
                           ->with('error', 'Impossible de récupérer les données du film.');
        }

        // Créer le film dans notre base de données
        $movie = Movie::create([
            'tmdb_id' => $movieData['id'],
            'title' => $movieData['title'],
            'original_title' => $movieData['original_title'],
            'overview' => $movieData['overview'],
            'poster_path' => $movieData['poster_path'] ?? null,
            'backdrop_path' => $movieData['backdrop_path'] ?? null,
            'release_date' => $movieData['release_date'] ?? null,
            'vote_average' => $movieData['vote_average'] ?? 0,
            'vote_count' => $movieData['vote_count'] ?? 0,
            'popularity' => $movieData['popularity'] ?? 0,
            'media_type' => 'movie',
            'genres' => array_column($movieData['genres'] ?? [], 'id'),
            'last_synced_at' => now(),
        ]);

        return redirect()->route('movies.show', $movie->id)
                       ->with('success', 'Film ajouté à votre bibliothèque !');
    }

    /**
     * Ajouter une vidéo à un film
     */
    public function addVideo(Request $request, $id)
    {
        $request->validate([
            'url' => 'required|url',
            'quality' => 'required|in:SD,HD,Full HD,4K',
            'duration' => 'required|integer|min:1',
        ]);

        $movie = Movie::findOrFail($id);

        // Vérifier si une vidéo existe déjà
        if ($movie->video) {
            return redirect()->route('movies.show', $movie->id)
                           ->with('error', 'Ce film a déjà une vidéo.');
        }

        // Créer la vidéo
        $video = $movie->video()->create([
            'title' => $movie->title . ' - Full Movie',
            'description' => $movie->overview,
            'url' => $request->url,
            'trailer_url' => $request->trailer_url,
            'thumbnail' => $movie->poster_url,
            'duration' => $request->duration,
            'quality' => $request->quality,
            'is_active' => true,
        ]);

        return redirect()->route('movies.show', $movie->id)
                       ->with('success', 'Vidéo ajoutée avec succès !');
    }

    /**
     * Afficher notre bibliothèque de films (avec vidéos)
     */
    public function library(Request $request)
    {
        $query = Movie::query();

        // Filtre par recherche
        if ($request->has('q')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'LIKE', '%' . $request->q . '%')
                  ->orWhere('original_title', 'LIKE', '%' . $request->q . '%');
            });
        }

        // Filtre par genre
        if ($request->has('genre')) {
            $query->whereJsonContains('genres', (int)$request->genre);
        }

        // Filtre par année
        if ($request->has('year')) {
            $query->whereYear('release_date', $request->year);
        }

        // Filtrer seulement les films avec vidéos
        if ($request->boolean('with_videos')) {
            $query->whereHas('video');
        }

        // Tri
        $sort = $request->get('sort', 'created_at');
        $order = $request->get('order', 'desc');

        $query->orderBy($sort, $order);

        $movies = $query->with('video')->paginate(20);

        // Récupérer les genres TMDb pour le filtre
        $genres = $this->tmdb->getMovieGenres();

        return view('movies.library', [
            'movies' => $movies,
            'genres' => $genres,
            'pageTitle' => 'Ma Bibliothèque de Films'
        ]);
    }

    /**
     * Afficher les films avec liens de streaming gratuits
     */
    public function freeMovies(Request $request)
    {
        // Films avec liens gratuits
        $query = Movie::whereHas('streamingLinks', function($q) {
            $q->where('is_free', true);
        });

        // Filtres
        if ($request->has('platform')) {
            $query->whereHas('streamingLinks', function($q) use ($request) {
                $q->where('platform', $request->platform)
                  ->where('is_free', true);
            });
        }

        if ($request->has('quality')) {
            $query->whereHas('streamingLinks', function($q) use ($request) {
                $q->where('quality', $request->quality)
                  ->where('is_free', true);
            });
        }

        // Tri par popularité par défaut
        $query->orderBy('popularity', 'desc');

        $movies = $query->with(['streamingLinks' => function($q) {
            $q->where('is_free', true);
        }])->paginate(24);

        // Statistiques
        $stats = [
            'total_free_movies' => $movies->total(),
            'platforms' => StreamingLink::select('platform')
                ->where('is_free', true)
                ->distinct()
                ->pluck('platform')
                ->toArray(),
        ];

        return view('movies.free', [
            'movies' => $movies,
            'stats' => $stats,
            'pageTitle' => 'Films Gratuits'
        ]);
    }

    /**
     * Afficher les films disponibles sur YouTube
     */
    public function youtubeMovies(Request $request)
    {
        // Tous les films
        $query = Movie::query();

        // Filtres
        if ($request->has('q')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('original_title', 'like', '%' . $request->q . '%');
            });
        }

        // Tri par popularité
        $query->orderBy('popularity', 'desc');

        $movies = $query->paginate(24);

        return view('movies.youtube', [
            'movies' => $movies,
            'youtubeService' => $this->youtubeService,
            'pageTitle' => 'Films sur YouTube'
        ]);
    }

    // Les autres méthodes existantes
    public function plutoTvMovies(Request $request)
    {
        return view('movies.pluto-tv', ['pageTitle' => 'Films sur Pluto TV']);
    }

    public function vimeoMovies(Request $request)
    {
        return view('movies.vimeo', ['pageTitle' => 'Films sur Vimeo']);
    }

    public function shortOfTheWeekMovies(Request $request)
    {
        return view('movies.short-of-the-week', ['pageTitle' => 'Courts métrages']);
    }

    public function tunisiaMovies(Request $request)
    {
        return view('movies.tunisia', ['pageTitle' => 'Films Tunisiens']);
    }

    public function freeveeMovies(Request $request)
    {
        return view('movies.freevee', ['pageTitle' => 'Films sur Freevee']);
    }

    public function crackleMovies(Request $request)
    {
        return view('movies.crackle', ['pageTitle' => 'Films sur Crackle']);
    }

    public function streamingMovies(Request $request)
    {
        return view('movies.streaming', ['pageTitle' => 'Films en Streaming']);
    }

    /**
     * ==============================================
     * NOUVELLES MÉTHODES POUR LA RECHERCHE INTELLIGENTE
     * ==============================================
     */

    /**
     * Recherche intelligente de films
     */
    public function smartSearch(Request $request)
    {
        return view('films.smart-search', [
            'pageTitle' => 'Recherche Intelligente - Trouvez n\'importe quel film'
        ]);
    }

    /**
     * Recherche avancée AJAX
     */
    public function advancedSearch(Request $request)
    {
        $query = $request->input('query');
        $type = $request->input('type', 'description');

        // Vérifier si le service existe
        if (!$this->filmSearchService) {
            return response()->json([
                'success' => false,
                'message' => 'Le service de recherche n\'est pas disponible'
            ], 500);
        }

        try {
            switch ($type) {
                case 'scene':
                    $results = $this->filmSearchService->searchByScene($query);
                    break;
                case 'actor':
                    $results = $this->filmSearchService->searchByActor($query);
                    break;
                default:
                    $results = $this->filmSearchService->searchByDescription($query);
            }

            return response()->json([
                'success' => true,
                'results' => $results,
                'count' => count($results)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Interface d'aide communautaire
     */
    public function communityHelp()
    {
        // Vérifier si le modèle FilmRequest existe
        if (!class_exists(FilmRequest::class)) {
            $recentRequests = [];
        } else {
            $recentRequests = FilmRequest::latest()
                ->where('status', 'open')
                ->take(10)
                ->get();
        }

        return view('films.community', [
            'requests' => $recentRequests,
            'pageTitle' => 'Aide Communautaire - Trouvez des films ensemble'
        ]);
    }

    /**
     * Voir une requête spécifique
     */
    public function viewRequest($id)
    {
        // Vérifier si le modèle existe
        if (!class_exists(FilmRequest::class)) {
            return redirect()->route('movies.community')
                ->with('error', 'Le système de requêtes n\'est pas encore configuré.');
        }

        $request = FilmRequest::with(['user', 'solvedFilm'])
            ->findOrFail($id);

        return view('films.request', [
            'request' => $request,
            'pageTitle' => 'Requête : ' . substr($request->description, 0, 50) . '...'
        ]);
    }

    /**
     * Recherche AJAX (pour la barre de recherche intelligente)
     */
    public function searchAjax(Request $request)
    {
        $query = $request->input('q');

        if (empty($query) || strlen($query) < 3) {
            return response()->json([
                'success' => false,
                'message' => 'La requête doit contenir au moins 3 caractères'
            ]);
        }

        // Vérifier si le service existe
        if (!$this->filmSearchService) {
            return response()->json([
                'success' => false,
                'message' => 'Le service de recherche n\'est pas disponible'
            ], 500);
        }

        try {
            $results = $this->filmSearchService->searchByDescription($query);

            return response()->json([
                'success' => true,
                'results' => $results,
                'count' => count($results)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Soumettre une demande d'aide à la communauté
     */
    public function submitCommunityRequest(Request $request)
    {
        $request->validate([
            'description' => 'required|string|min:10|max:500',
            'type' => 'required|in:description,scene,actor,mood'
        ]);

        // Vérifier si le modèle existe
        if (!class_exists(FilmRequest::class)) {
            return response()->json([
                'success' => false,
                'message' => 'Le système de requêtes n\'est pas encore configuré.'
            ], 500);
        }

        try {
            $filmRequest = FilmRequest::create([
          'user_id' => AuthHelper::getUserId(),
                'description' => $request->description,
                'type' => $request->type,
                'status' => 'open'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Votre demande a été envoyée à la communauté!',
                'request_id' => $filmRequest->id
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi de la demande: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher les statistiques de recherche
     */
    public function searchStats()
    {
        $stats = [
            'searches_today' => 0,
            'success_rate' => 0,
            'most_searched' => []
        ];

        return view('films.stats', [
            'stats' => $stats,
            'pageTitle' => 'Statistiques de recherche'
        ]);
    }

    /**
     * Guide d'utilisation de la recherche intelligente
     */
    public function searchGuide()
    {
        return view('films.guide', [
            'pageTitle' => 'Guide d\'utilisation - Comment trouver n\'importe quel film'
        ]);
    }

    /**
     * Obtenir les liens Telegram pour un film
     */
    public function getTelegramLinks(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);

        // Vérifier si le service est disponible
        if (!$this->telegramService && !class_exists(TelegramFilmBotService::class)) {
            return response()->json([
                'success' => false,
                'message' => 'Service Telegram non disponible'
            ], 500);
        }

        // Utiliser le service existant ou en créer un nouveau
        $telegramService = $this->telegramService ?? new TelegramFilmBotService();

        $links = $telegramService->searchMovieOnTelegram(
            $movie->title,
            $movie->original_title,
            $movie->release_date ? date('Y', strtotime($movie->release_date)) : null,
            5
        );

        return response()->json([
            'success' => true,
            'links' => $links,
            'count' => count($links),
            'has_links' => !empty($links),
            'bot_available' => $telegramService->isConfigured(),
            'bot_info' => $telegramService->isConfigured() ? $telegramService->getBotInfo() : null
        ]);
    }
}
