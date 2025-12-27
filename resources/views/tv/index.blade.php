<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} - Tounsiflix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #141414;
            color: #fff;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
        .navbar {
            background-color: #141414;
            border-bottom: 1px solid #333;
            padding: 15px 0;
        }
        .tv-card {
            background-color: #1a1a1a;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            height: 100%;
            border: 1px solid #333;
        }
        .tv-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            border-color: #00a8ff;
        }
        .tv-poster {
            width: 100%;
            height: 350px;
            object-fit: cover;
            transition: transform 0.5s;
        }
        .tv-card:hover .tv-poster {
            transform: scale(1.05);
        }
        .tv-info {
            padding: 15px;
        }
        .tv-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #fff;
        }
        .tv-year {
            color: #999;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .tv-rating {
            color: #f5c518;
            font-weight: bold;
            font-size: 14px;
        }
        .tv-header {
            background: linear-gradient(135deg, #00a8ff 0%, #0097e6 100%);
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 40px;
            text-align: center;
        }
        .tv-badge {
            background-color: #333;
            color: #fff;
            margin-right: 5px;
            margin-bottom: 5px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            border: 1px solid #444;
        }
        .season-badge {
            background-color: #00a8ff;
            color: white;
            font-weight: bold;
        }
        .episode-count {
            color: #999;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('homepage') }}">
                <h2 class="mb-0" style="color: #e50914;">
                    <i class="fas fa-film"></i> TOUNSIFLIX
                </h2>
            </a>

            <!-- Menu TV -->
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('movies.index') }}">
                    <i class="fas fa-film"></i> Films
                </a>
                <a class="nav-link active" href="{{ route('tv.index') }}">
                    <i class="fas fa-tv"></i> Séries TV
                </a>
                <a class="nav-link" href="{{ route('tv.top_rated') }}">
                    <i class="fas fa-star"></i> Top Séries
                </a>
            </div>

            <!-- Menu utilisateur -->
            <div class="navbar-nav ms-auto">
                @auth
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                            <a class="dropdown-item" href="{{ route('profile') }}">
                                <i class="fas fa-user"></i> Mon Profil
                            </a>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> Déconnexion
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                @else
                    <a class="nav-link" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt"></i> Connexion
                    </a>
                    <a class="nav-link" href="{{ route('register') }}">
                        <i class="fas fa-user-plus"></i> Inscription
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- En-tête TV -->
    <div class="container">
        <div class="tv-header">
            <h1><i class="fas fa-tv me-3"></i> Séries TV</h1>
            <p class="lead">Découvrez les meilleures séries du moment</p>
            <div class="stats-container mt-3">
                <span class="badge bg-dark me-2">
                    <i class="fas fa-play-circle"></i> {{ $totalResults }} Séries
                </span>
                <span class="badge bg-dark me-2">
                    <i class="fas fa-users"></i> Communauté
                </span>
                <span class="badge bg-dark">
                    <i class="fas fa-sync"></i> Mise à jour quotidienne
                </span>
            </div>
        </div>
    </div>

    <!-- Liste des séries -->
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2>{{ $pageTitle }}</h2>
                <p>Découvrez {{ count($tvShows) }} séries populaires sur {{ $totalResults }} disponibles</p>
            </div>
        </div>

        <div class="row">
            @forelse ($tvShows as $tv)
                <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                    <a href="{{ route('tv.show', $tv['id']) }}" style="text-decoration: none; color: inherit;">
                        <div class="tv-card">
                            <!-- Note de la série -->
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-star"></i> {{ number_format($tv['vote_average'], 1) }}
                                </span>
                            </div>

                            <!-- Poster de la série -->
                            <img src="{{ $tv['poster_url'] }}"
                                 alt="{{ $tv['name'] }}"
                                 class="tv-poster"
                                 onerror="this.src='https://via.placeholder.com/300x450/1a1a1a/ffffff?text=No+Image'">

                            <div class="tv-info">
                                <div class="tv-title">{{ $tv['name'] }}</div>
                                <div class="tv-year">
                                    <i class="far fa-calendar me-1"></i>
                                    @if($tv['first_air_date'])
                                        {{ date('Y', strtotime($tv['first_air_date'])) }}
                                    @else
                                        Date inconnue
                                    @endif
                                </div>
                                <div class="tv-rating">
                                    <i class="fas fa-thumbs-up me-1"></i> {{ number_format($tv['vote_count']) }} votes
                                </div>

                                <!-- Genres -->
                                <div class="mt-3">
                                    @foreach(array_slice($tv['genres'], 0, 2) as $genreId)
                                        @php
                                            $genre = collect($genres)->firstWhere('id', $genreId);
                                        @endphp
                                        @if($genre)
                                            <span class="badge tv-badge">{{ $genre['name'] }}</span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        <h4>Aucune série trouvée</h4>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($totalPages > 1)
        <div class="row mt-5">
            <div class="col-12">
                <nav aria-label="Navigation des pages">
                    <ul class="pagination justify-content-center">
                        @if($currentPage > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ route('tv.index', ['page' => $currentPage - 1]) }}">
                                    ← Précédent
                                </a>
                            </li>
                        @endif

                        @php
                            $start = max(1, $currentPage - 2);
                            $end = min($totalPages, $currentPage + 2);
                        @endphp

                        @for($i = $start; $i <= $end; $i++)
                            <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                                <a class="page-link" href="{{ route('tv.index', ['page' => $i]) }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor

                        @if($currentPage < $totalPages)
                            <li class="page-item">
                                <a class="page-link" href="{{ route('tv.index', ['page' => $currentPage + 1]) }}">
                                    Suivant →
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="footer mt-5" style="background-color: #000; padding: 30px 0; border-top: 1px solid #333;">
        <div class="container text-center">
            <p>🎬 Tounsiflix - Séries TV</p>
            <a href="{{ route('movies.index') }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-film"></i> Retour aux films
            </a>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
