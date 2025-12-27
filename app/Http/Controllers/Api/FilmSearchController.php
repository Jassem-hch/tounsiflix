<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FilmRequest;
use App\Models\Movie;
use App\Services\FilmSearchService;
use Illuminate\Http\Request;

class FilmSearchController extends Controller
{
    protected $searchService;

    public function __construct(FilmSearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Recherche par description
     */
    public function searchByDescription(Request $request)
    {
        $request->validate([
            'description' => 'required|string|min:10|max:500'
        ]);

        // Enregistrer la requête
        $filmRequest = FilmRequest::create([
            'user_id' => auth()->id(),
            'description' => $request->description,
            'type' => 'description',
            'status' => 'open'
        ]);

        // Rechercher des résultats
        $results = $this->searchService->searchByDescription($request->description);

        return response()->json([
            'success' => true,
            'request_id' => $filmRequest->id,
            'results' => $results,
            'message' => count($results) > 0
                ? 'Nous avons trouvé ' . count($results) . ' films correspondants'
                : 'Aucun film trouvé, la communauté va vous aider'
        ]);
    }

    /**
     * Obtenir les requêtes récentes
     */
    public function getRecentRequests(Request $request)
    {
        $limit = $request->get('limit', 10);

        $requests = FilmRequest::with(['user', 'solvedFilm'])
            ->where('status', 'open')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($req) {
                return [
                    'id' => $req->id,
                    'description' => $req->description,
                    'type' => $req->type,
                    'created_at' => $req->created_at->diffForHumans(),
                    'user' => $req->user ? $req->user->name : 'Anonyme',
                    'response_count' => $req->response_count,
                    'has_solutions' => !empty($req->community_answers)
                ];
            });

        return response()->json([
            'success' => true,
            'requests' => $requests,
            'total_open' => FilmRequest::where('status', 'open')->count()
        ]);
    }

    /**
     * Soumettre une solution
     */
    public function submitSolution(Request $request)
    {
        $request->validate([
            'request_id' => 'required|exists:film_requests,id',
            'film_title' => 'required|string',
            'film_id' => 'nullable|exists:movies,id',
            'confidence' => 'nullable|integer|min:0|max:100'
        ]);

        $filmRequest = FilmRequest::find($request->request_id);

        $filmRequest->addCommunityAnswer(
            auth()->id(),
            $request->film_title,
            $request->film_id,
            $request->confidence ?? 50
        );

        $filmRequest->increment('response_count');

        return response()->json([
            'success' => true,
            'message' => 'Votre suggestion a été enregistrée!',
            'total_solutions' => count($filmRequest->community_answers ?? [])
        ]);
    }

    /**
     * Marquer une requête comme résolue
     */
    public function markAsSolved(Request $request)
    {
        $request->validate([
            'request_id' => 'required|exists:film_requests,id',
            'film_id' => 'required|exists:movies,id'
        ]);

        $filmRequest = FilmRequest::find($request->request_id);

        if ($filmRequest->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Seule la personne qui a posé la question peut marquer comme résolu'
            ], 403);
        }

        $filmRequest->markAsSolved($request->film_id, auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Requête marquée comme résolue!'
        ]);
    }
}
