<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TMDBService;

class TVController extends Controller
{
    protected $tmdb;

    public function __construct(TMDBService $tmdb)
    {
        $this->tmdb = $tmdb;
    }

    /**
     * Afficher les séries populaires
     */
    public function index(Request $request)
    {
        $page = $request->input('page', 1);

        // Récupérer les séries populaires
        $popularTV = $this->tmdb->getPopularTvShows($page);
        $tvShows = $popularTV['results'] ?? [];
        $totalPages = $popularTV['total_pages'] ?? 1;
        $totalResults = $popularTV['total_results'] ?? 0;

        // Formater les séries
        $formattedTVShows = [];
        foreach ($tvShows as $tv) {
            $formattedTVShows[] = [
                'id' => $tv['id'],
                'name' => $tv['name'],
                'original_name' => $tv['original_name'],
                'overview' => $tv['overview'],
                'poster_url' => $this->tmdb->getImageUrl($tv['poster_path'], 'medium', 'poster'),
                'backdrop_url' => $this->tmdb->getImageUrl($tv['backdrop_path'], 'medium', 'backdrop'),
                'first_air_date' => $tv['first_air_date'],
                'vote_average' => $tv['vote_average'],
                'vote_count' => $tv['vote_count'],
                'genres' => $tv['genre_ids'] ?? [],
            ];
        }

        // Récupérer les genres TV
        $genres = $this->tmdb->getTvGenres();

        return view('tv.index', [
            'tvShows' => $formattedTVShows,
            'genres' => $genres,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
            'pageTitle' => 'Séries TV Populaires'
        ]);
    }

    /**
     * Afficher les séries mieux notées
     */
    public function topRated(Request $request)
    {
        $page = $request->input('page', 1);

        // Récupérer les séries mieux notées
        $topRatedTV = $this->tmdb->getTopRatedTvShows($page);
        $tvShows = $topRatedTV['results'] ?? [];
        $totalPages = $topRatedTV['total_pages'] ?? 1;
        $totalResults = $topRatedTV['total_results'] ?? 0;

        // Formater les séries
        $formattedTVShows = [];
        foreach ($tvShows as $tv) {
            $formattedTVShows[] = [
                'id' => $tv['id'],
                'name' => $tv['name'],
                'original_name' => $tv['original_name'],
                'overview' => $tv['overview'],
                'poster_url' => $this->tmdb->getImageUrl($tv['poster_path'], 'medium', 'poster'),
                'backdrop_url' => $this->tmdb->getImageUrl($tv['backdrop_path'], 'medium', 'backdrop'),
                'first_air_date' => $tv['first_air_date'],
                'vote_average' => $tv['vote_average'],
                'vote_count' => $tv['vote_count'],
                'genres' => $tv['genre_ids'] ?? [],
            ];
        }

        // Récupérer les genres TV
        $genres = $this->tmdb->getTvGenres();

        return view('tv.top-rated', [
            'tvShows' => $formattedTVShows,
            'genres' => $genres,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalResults,
            'pageTitle' => 'Séries TV Mieux Notées'
        ]);
    }

    /**
     * Afficher les détails d'une série
     */
    public function show($id)
    {

             // Chargement du film avec ses liens gratuits
    $movie = Movie::with(['streamingLinks' => function ($query) {
        $query->where('is_free', true)
              ->orderBy('platform')
              ->orderBy('quality', 'desc');
    }])->findOrFail($id);

    // ... ton code existant continue ...

    return view('movies.show', [
        'movie' => $movie,
        // ... tes variables existantes ...
        'free_links' => $movie->streamingLinks, // NOUVEAU
        'has_free_links' => $movie->streamingLinks->isNotEmpty(), // NOUVEAU
    ]);


        // Récupérer les détails de la série
        $tvData = $this->tmdb->getTvShowDetails($id);

        if (isset($tvData['error'])) {
            return redirect()->route('tv.index')
                ->with('error', 'Série non trouvée');
        }

        // Formater les données
        $tvShow = [
            'id' => $tvData['id'],
            'name' => $tvData['name'],
            'original_name' => $tvData['original_name'],
            'overview' => $tvData['overview'],
            'poster_url' => $this->tmdb->getImageUrl($tvData['poster_path'], 'large', 'poster'),
            'backdrop_url' => $this->tmdb->getImageUrl($tvData['backdrop_path'], 'large', 'backdrop'),
            'first_air_date' => $tvData['first_air_date'],
            'last_air_date' => $tvData['last_air_date'] ?? null,
            'number_of_seasons' => $tvData['number_of_seasons'] ?? 0,
            'number_of_episodes' => $tvData['number_of_episodes'] ?? 0,
            'vote_average' => $tvData['vote_average'],
            'vote_count' => $tvData['vote_count'],
            'status' => $tvData['status'] ?? 'Inconnu',
            'type' => $tvData['type'] ?? 'Série',
            'genres' => $tvData['genres'] ?? [],
            'created_by' => array_slice($tvData['created_by'] ?? [], 0, 5),
            'cast' => array_slice($tvData['credits']['cast'] ?? [], 0, 10),
            'crew' => array_slice($tvData['credits']['crew'] ?? [], 0, 5),
            'videos' => $tvData['videos']['results'] ?? [],
            'similar' => array_slice($tvData['similar']['results'] ?? [], 0, 6),
            'seasons' => $tvData['seasons'] ?? [],
        ];

        return view('tv.show', [
            'tvShow' => $tvShow,
            'pageTitle' => $tvShow['name']
        ]);
    }

    /**
     * Rechercher des séries
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $page = $request->input('page', 1);

        if (empty($query)) {
            return redirect()->route('tv.index');
        }

        // Pour l'instant, on redirige vers l'index
        // Tu pourras implémenter la recherche de séries plus tard
        return redirect()->route('tv.index')
            ->with('search_query', $query);
    }

    /**
     * Afficher les séries par genre
     */
    public function byGenre(Request $request, $genreId = null)
    {
        $page = $request->input('page', 1);

        if (!$genreId) {
            return redirect()->route('tv.index');
        }

        // Pour l'instant, on redirige vers l'index
        // Tu pourras implémenter les séries par genre plus tard
        return redirect()->route('tv.index')
            ->with('genre_id', $genreId);
    }
}
