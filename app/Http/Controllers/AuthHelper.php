<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class AuthHelper
{
    /**
     * Obtenir l'ID utilisateur de manière sécurisée
     */
    public static function getUserId(): ?int
    {
        return Auth::id() ?? null;
    }

    /**
     * Vérifier si un ID utilisateur est disponible
     */
    public static function hasUserId(): bool
    {
        return Auth::check() && Auth::id() !== null;
    }
}
