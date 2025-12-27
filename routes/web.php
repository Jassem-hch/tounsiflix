<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\TVController;
use App\Http\Controllers\TelegramController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TelegramSearchController;
use App\Http\Controllers\FilmRequestController;
use App\Http\Controllers\Api\FilmSearchController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Page d'accueil principale - Affiche les films populaires
Route::get('/', [MovieController::class, 'index'])->name('homepage');

// Routes pour l'authentification
Auth::routes();

// Routes pour les films
Route::prefix('films')->group(function () {
    // Films par catégorie
    Route::get('/', [MovieController::class, 'index'])->name('movies.index');
    Route::get('/populaires', [MovieController::class, 'index'])->name('movies.popular');
    Route::get('/mieux-notés', [MovieController::class, 'topRated'])->name('movies.top_rated');
    Route::get('/en-salle', [MovieController::class, 'nowPlaying'])->name('movies.now_playing');
    Route::get('/à-venir', [MovieController::class, 'upcoming'])->name('movies.upcoming');

    // Films par plateforme
    Route::get('/gratuits', [MovieController::class, 'freeMovies'])->name('movies.free');
    Route::get('/youtube', [MovieController::class, 'youtubeMovies'])->name('movies.youtube');
    Route::get('/freevee', [MovieController::class, 'freeveeMovies'])->name('movies.freevee');
    Route::get('/crackle', [MovieController::class, 'crackleMovies'])->name('movies.crackle');
    Route::get('/pluto-tv', [MovieController::class, 'plutoTvMovies'])->name('movies.pluto_tv');
    Route::get('/vimeo', [MovieController::class, 'vimeoMovies'])->name('movies.vimeo');
    Route::get('/short-of-the-week', [MovieController::class, 'shortOfTheWeekMovies'])->name('movies.short_of_the_week');
    Route::get('/tunisie', [MovieController::class, 'tunisiaMovies'])->name('movies.tunisia');
    Route::get('/streaming', [MovieController::class, 'streamingMovies'])->name('movies.streaming');

    // Recherche et filtres
    Route::get('/rechercher', [MovieController::class, 'search'])->name('movies.search');
    Route::get('/genre/{genreId}', [MovieController::class, 'byGenre'])->name('movies.byGenre');

    // Recherche intelligente
    Route::get('/recherche-intelligente', [MovieController::class, 'smartSearch'])->name('movies.smart.search');
    Route::get('/aide-communautaire', [MovieController::class, 'communityHelp'])->name('movies.community.help');
    Route::get('/recherche-avancée', [MovieController::class, 'advancedSearch'])->name('movies.advanced.search');

    // Film individuel
    Route::get('/{id}', [MovieController::class, 'show'])->name('movies.show');
    Route::get('/regarder/{id}', [MovieController::class, 'play'])->name('movies.play');

    // Liens Telegram
    Route::get('/{id}/telegram-links', [MovieController::class, 'getTelegramLinks'])
        ->name('movies.telegram.links');

    // Actions utilisateur (authentification requise)
    Route::middleware(['auth'])->group(function () {
        Route::post('/{id}/ajouter-bibliothèque', [MovieController::class, 'addToLibrary'])
            ->name('movies.add_to_library')
            ->where('id', '[0-9]+');
        Route::post('/{id}/ajouter-vidéo', [MovieController::class, 'addVideo'])
            ->name('movies.add_video')
            ->where('id', '[0-9]+');
        Route::get('/ma-bibliothèque', [MovieController::class, 'library'])->name('movies.library');
    });
});

// Routes pour les séries TV
Route::prefix('series')->group(function () {
    Route::get('/', [TVController::class, 'index'])->name('tv.index');
    Route::get('/populaires', [TVController::class, 'popular'])->name('tv.popular');
    Route::get('/mieux-notées', [TVController::class, 'topRated'])->name('tv.top_rated');
    Route::get('/rechercher', [TVController::class, 'search'])->name('tv.search');
    Route::get('/genre/{genreId}', [TVController::class, 'byGenre'])->name('tv.byGenre');
    Route::get('/{id}', [TVController::class, 'show'])->name('tv.show')
        ->where('id', '[0-9]+');
});

// Routes pour la recherche intelligente
Route::prefix('recherche')->group(function () {
    Route::get('/', [MovieController::class, 'smartSearch'])->name('search.dashboard');
    Route::get('/intelligente', [MovieController::class, 'smartSearch'])->name('search.smart');
    Route::get('/guide', [MovieController::class, 'searchGuide'])->name('search.guide');
    Route::get('/statistiques', [MovieController::class, 'searchStats'])->name('search.stats');

    // Recherche AJAX
    Route::post('/avancée', [MovieController::class, 'advancedSearch'])->name('search.advanced');
    Route::get('/ajax', [MovieController::class, 'searchAjax'])->name('search.ajax');
    Route::post('/communauté', [MovieController::class, 'submitCommunityRequest'])->name('search.community.submit');

    // Requêtes communautaires
    Route::get('/requête/{id}', [MovieController::class, 'viewRequest'])->name('search.request.view');
});

// Routes pour la recherche Telegram
Route::prefix('telegram')->group(function () {
    Route::get('/recherche', [TelegramSearchController::class, 'index'])->name('telegram.search');
    Route::get('/recherche/ajax', [TelegramSearchController::class, 'search'])->name('telegram.search.ajax');
    Route::get('/canaux', [TelegramSearchController::class, 'channels'])->name('telegram.channels');
    Route::get('/statistiques', [TelegramSearchController::class, 'stats'])->name('telegram.stats');

    // Gestion du bot Telegram (admin)
    Route::middleware(['auth'])->group(function () {
        Route::get('/bot', [TelegramController::class, 'dashboard'])->name('telegram.dashboard');
        Route::get('/configurer', [TelegramController::class, 'setup'])->name('telegram.setup');
        Route::post('/configurer/bot', [TelegramController::class, 'setupBot'])->name('telegram.setup.bot');
        Route::get('/tester', [TelegramController::class, 'test'])->name('telegram.test');
        Route::get('/statut', [TelegramController::class, 'status'])->name('telegram.status');
    });
});

// Routes pour les demandes de films
Route::prefix('demandes')->group(function () {
    Route::get('/', [FilmRequestController::class, 'index'])->name('movies.requests.index');
    Route::get('/nouvelle', [FilmRequestController::class, 'create'])->name('movies.request');
    Route::post('/', [FilmRequestController::class, 'store'])->name('movies.request.submit');
    Route::get('/{id}', [FilmRequestController::class, 'show'])->name('movies.request.view');

    // Actions utilisateur (authentification requise)
    Route::middleware(['auth'])->group(function () {
        Route::get('/mes-demandes', [FilmRequestController::class, 'myRequests'])->name('movies.requests.my');
        Route::post('/{id}/commenter', [FilmRequestController::class, 'comment'])->name('movies.request.comment');
        Route::post('/{id}/résoudre', [FilmRequestController::class, 'solve'])->name('movies.request.solve');
    });
});

// Routes API pour AJAX
Route::prefix('api')->group(function () {
    // Recherche intelligente
    Route::post('/recherche/description', [MovieController::class, 'advancedSearch'])
        ->name('api.search.description');
    Route::post('/recherche/scène', [MovieController::class, 'advancedSearch'])
        ->name('api.search.scene');
    Route::post('/recherche/acteur', [MovieController::class, 'advancedSearch'])
        ->name('api.search.actor');

    // Communauté
    Route::post('/communauté/demande', [MovieController::class, 'submitCommunityRequest'])
        ->name('api.community.ask');

    // Telegram
    Route::post('/telegram/webhook', [TelegramController::class, 'webhook'])
        ->name('api.telegram.webhook');

    // Films
    Route::get('/films/liens-telegram/{id}', [MovieController::class, 'getTelegramLinks'])
        ->name('api.movies.telegram.links');
    Route::get('/recherche-ajax', [MovieController::class, 'searchAjax'])
        ->name('api.search.ajax');
});

// Routes du profil utilisateur
Route::middleware(['auth'])->group(function () {
    Route::prefix('profil')->group(function () {
        Route::get('/', function () {
            return view('profile.index');
        })->name('profile');

        Route::get('/favoris', function () {
            return view('profile.favorites');
        })->name('favorites');

        Route::get('/paramètres', function () {
            return view('profile.settings');
        })->name('profile.settings');
    });
});

// Pages statiques
Route::get('/à-propos', function () {
    return view('static.about', ['pageTitle' => 'À propos de Tounsiflix']);
})->name('about');

Route::get('/contact', function () {
    return view('static.contact', ['pageTitle' => 'Contactez-nous']);
})->name('contact');

Route::get('/aide', function () {
    return view('static.help', ['pageTitle' => 'Aide & FAQ']);
})->name('help');

Route::get('/conditions', function () {
    return view('static.terms', ['pageTitle' => 'Conditions d\'utilisation']);
})->name('terms');

Route::get('/confidentialité', function () {
    return view('static.privacy', ['pageTitle' => 'Politique de confidentialité']);
})->name('privacy');

Route::get('/fonctionnalités', function () {
    return view('static.features', ['pageTitle' => 'Fonctionnalités Tounsiflix']);
})->name('features');

// Route Home par défaut Laravel (redirige vers homepage)
Route::get('/home', function () {
    return redirect()->route('homepage');
})->name('home');

// Routes de test et développement
if (app()->environment('local')) {
    Route::get('/test-tmdb', function() {
        $tmdb = new App\Services\TMDBService();
        $popular = $tmdb->getPopularMovies(1);
        $genres = $tmdb->getMovieGenres();

        return response()->json([
            'success' => true,
            'movies_count' => count($popular['results'] ?? []),
            'genres_count' => count($genres),
            'first_movie' => $popular['results'][0] ?? null,
        ]);
    })->name('test.tmdb');

    Route::get('/test-telegram', function() {
        $telegramService = new App\Services\TelegramFilmBotService();
        $results = $telegramService->searchMovieOnTelegram("Inception", "Inception", "2010");

        return response()->json([
            'success' => true,
            'results' => $results,
            'count' => count($results)
        ]);
    })->name('test.telegram');
}

// Route de secours pour les anciennes URLs
Route::get('/movies/{any}', function ($any) {
    return redirect()->route('movies.index');
})->where('any', '.*');

Route::get('/movie/{id}', function ($id) {
    return redirect()->route('movies.show', $id);
})->where('id', '[0-9]+');

// Route 404 personnalisée
Route::fallback(function () {
    return view('errors.404', ['pageTitle' => 'Page non trouvée']);
});
