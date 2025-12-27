<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FilmRequest extends Model
{
    protected $fillable = [
        'user_id',
        'description',
        'type',
        'status',
        'solved_film_id',
        'community_answers',
        'telegram_message_id'
    ];

    protected $casts = [
        'community_answers' => 'array',
        'solved_at' => 'datetime'
    ];

    const STATUS_OPEN = 'open';
    const STATUS_SOLVED = 'solved';
    const STATUS_PENDING = 'pending';

    const TYPE_DESCRIPTION = 'description';
    const TYPE_SCENE = 'scene';
    const TYPE_ACTOR = 'actor';
    const TYPE_MOOD = 'mood';

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec le film résolu
     */
    public function solvedFilm(): BelongsTo
    {
        return $this->belongsTo(Movie::class, 'solved_film_id');
    }

    /**
     * Marquer comme résolu
     */
    public function markAsSolved($filmId, $solverId = null)
    {
        $this->update([
            'status' => self::STATUS_SOLVED,
            'solved_film_id' => $filmId,
            'solved_by' => $solverId,
            'solved_at' => now()
        ]);
    }

    /**
     * Ajouter une réponse de la communauté
     */
    public function addCommunityAnswer($userId, $filmTitle, $filmId = null, $confidence = 0)
    {
        $answers = $this->community_answers ?? [];

        $answers[] = [
            'user_id' => $userId,
            'film_title' => $filmTitle,
            'film_id' => $filmId,
            'confidence' => $confidence,
            'created_at' => now()->toDateTimeString(),
            'upvotes' => 0,
            'downvotes' => 0
        ];

        $this->update(['community_answers' => $answers]);
    }

    /**
     * Récupérer les requêtes non résolues
     */
    public static function getUnsolvedRequests($limit = 10)
    {
        return self::where('status', self::STATUS_OPEN)
                  ->orderBy('created_at', 'desc')
                  ->limit($limit)
                  ->get();
    }

    /**
     * Calculer le taux de résolution
     */
    public static function getResolutionRate()
    {
        $total = self::count();
        $solved = self::where('status', self::STATUS_SOLVED)->count();

        return $total > 0 ? round(($solved / $total) * 100, 2) : 0;
    }
}
