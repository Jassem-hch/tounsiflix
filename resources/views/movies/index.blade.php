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
        .movie-card {
            background-color: #1a1a1a;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            height: 100%;
            border: 1px solid #333;
        }
        .movie-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            border-color: #e50914;
        }
        .movie-poster {
            width: 100%;
            height: 350px;
            object-fit: cover;
            transition: transform 0.5s;
        }
        .movie-card:hover .movie-poster {
            transform: scale(1.05);
        }
        .movie-info {
            padding: 15px;
        }
        .movie-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #fff;
        }
        .movie-year {
            color: #999;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .movie-rating {
            color: #f5c518;
            font-weight: bold;
            font-size: 14px;
        }
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)),
                        url('https://image.tmdb.org/t/p/original/56v2KjBlU4XaOv9rVYEQypROD7P.jpg');
            background-size: cover;
            background-position: center;
            height: 70vh;
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            position: relative;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to right, rgba(0,0,0,0.9), rgba(0,0,0,0.5));
        }
        .hero-content {
            max-width: 600px;
            padding-left: 50px;
            position: relative;
            z-index: 1;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #e50914, #f5c518);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .genre-badge {
            background-color: #333;
            color: #fff;
            margin-right: 5px;
            margin-bottom: 5px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            border: 1px solid #444;
        }
        .footer {
            background-color: #000;
            padding: 30px 0;
            margin-top: 70px;
            border-top: 1px solid #333;
        }
        .pagination {
            --bs-pagination-color: #fff;
            --bs-pagination-bg: #1a1a1a;
            --bs-pagination-border-color: #333;
            --bs-pagination-hover-color: #fff;
            --bs-pagination-hover-bg: #e50914;
            --bs-pagination-hover-border-color: #e50914;
            --bs-pagination-focus-color: #fff;
            --bs-pagination-focus-bg: #333;
            --bs-pagination-focus-box-shadow: 0 0 0 0.25rem rgba(229, 9, 20, 0.25);
            --bs-pagination-active-color: #fff;
            --bs-pagination-active-bg: #e50914;
            --bs-pagination-active-border-color: #e50914;
            --bs-pagination-disabled-color: #666;
            --bs-pagination-disabled-bg: #1a1a1a;
            --bs-pagination-disabled-border-color: #333;
        }
        .genre-link {
            background-color: #1a1a1a;
            border-radius: 10px;
            text-decoration: none;
            color: white;
            transition: all 0.3s ease;
            display: block;
            padding: 15px;
            margin-bottom: 12px;
            border: 1px solid #333;
            text-align: center;
            font-weight: 500;
        }
        .genre-link:hover {
            background-color: #e50914;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(229, 9, 20, 0.3);
            border-color: #e50914;
        }
        .search-input {
            background-color: #333;
            border: 1px solid #444;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
        }
        .search-input:focus {
            background-color: #444;
            color: white;
            border-color: #e50914;
            box-shadow: 0 0 0 0.25rem rgba(229, 9, 20, 0.25);
        }
        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
            font-weight: 700;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(45deg, #e50914, #f5c518);
            border-radius: 2px;
        }
        .stats-badge {
            background: linear-gradient(45deg, #e50914, #f5c518);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            margin-right: 10px;
            display: inline-block;
            margin-bottom: 10px;
        }
        .category-nav {
            background-color: #1a1a1a;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #333;
        }
        .category-link {
            color: #999;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 20px;
            margin-right: 10px;
            transition: all 0.3s;
            font-weight: 500;
        }
        .category-link:hover, .category-link.active {
            background-color: #e50914;
            color: white;
        }
        .no-results {
            padding: 50px;
            text-align: center;
            background-color: #1a1a1a;
            border-radius: 10px;
            border: 1px solid #333;
        }
        .no-results i {
            font-size: 4rem;
            color: #e50914;
            margin-bottom: 20px;
        }
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(45deg, #e50914, #f5c518);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
            margin-right: 8px;
        }
        .dropdown-menu-dark {
            background-color: #1a1a1a;
            border: 1px solid #333;
        }
        .dropdown-item {
            color: #fff;
        }
        .dropdown-item:hover {
            background-color: #e50914;
            color: #fff;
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

            <!-- Barre de recherche -->
            <form action="{{ route('movies.search') }}" method="GET" class="d-flex ms-auto me-4">
                <div class="input-group">
                    <input type="search"
                           name="q"
                           class="form-control search-input"
                           placeholder="Rechercher un film..."
                           aria-label="Rechercher"
                           required>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <!-- Menu de navigation avec authentification -->
            <div class="navbar-nav">
                <a class="nav-link active" href="{{ route('movies.index') }}">
                    <i class="fas fa-fire"></i> Populaires
                </a>
                <a class="nav-link" href="{{ route('movies.top_rated') }}">
                    <i class="fas fa-star"></i> Top Films
                </a>
                <!-- Lien Séries TV ajouté ici -->
                <a class="nav-link" href="{{ route('tv.index') }}">
                    <i class="fas fa-tv"></i> Séries TV
                </a>

                <!-- Menu utilisateur -->
                @auth
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar">
                                {{ substr(Auth::user()->name, 0, 2) }}
                            </div>
                            {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                            <a class="dropdown-item" href="{{ route('profile') }}">
                                <i class="fas fa-user me-2"></i> Mon Profil
                            </a>
                            <a class="dropdown-item" href="{{ route('favorites') }}">
                                <i class="fas fa-heart me-2"></i> Mes Favoris
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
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

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <h1>Bienvenue sur Tounsiflix</h1>
            <p class="lead fs-4">Votre cinéma numérique. Découvrez, explorez, regardez.</p>
            <div class="mt-4">
                <span class="stats-badge">
                    <i class="fas fa-film"></i> {{ $totalResults }} Films
                </span>
                <span class="stats-badge">
                    <i class="fas fa-users"></i> Communauté
                </span>
                @auth
                    <span class="stats-badge">
                        <i class="fas fa-user-check"></i> Connecté
                    </span>
                @else
                    <span class="stats-badge">
                        <i class="fas fa-user-plus"></i> <a href="{{ route('register') }}" style="color: white; text-decoration: none;">Rejoignez-nous</a>
                    </span>
                @endauth
            </div>
        </div>
    </div>

    <!-- Navigation des catégories -->
    <div class="container">
        <div class="category-nav">
            <div class="d-flex flex-wrap">
                <a href="{{ route('movies.index') }}" class="category-link {{ !isset($currentGenre) ? 'active' : '' }}">
                    <i class="fas fa-fire"></i> Tendances
                </a>
                <a href="{{ route('movies.top_rated') }}" class="category-link">
                    <i class="fas fa-trophy"></i> Mieux Notés
                </a>
                <!-- CORRECTION : Vérification de l'existence de $genres -->
                @if(isset($genres) && is_array($genres) && count($genres) > 0)
                    @foreach($genres as $genre)
                        @if(in_array($genre['id'], [28, 35, 18, 878, 53]))
                            <a href="{{ route('movies.byGenre', $genre['id']) }}"
                               class="category-link {{ isset($currentGenre) && $currentGenre['id'] == $genre['id'] ? 'active' : '' }}">
                                {{ $genre['name'] }}
                            </a>
                        @endif
                    @endforeach
                @endif
                <!-- Lien Séries TV ajouté dans les catégories -->
                <a href="{{ route('tv.index') }}" class="category-link">
                    <i class="fas fa-tv"></i> Séries TV
                </a>
                @auth
                    <a href="{{ route('profile') }}" class="category-link">
                        <i class="fas fa-user"></i> Mon Profil
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Section Genres -->
    <div class="container mt-5 mb-5">
        <h3 class="section-title">Explorer par genre</h3>
        <div class="row">
            <!-- CORRECTION : Vérification et gestion de $genres -->
            @if(isset($genres) && is_array($genres) && count($genres) > 0)
                @foreach(array_chunk($genres, ceil(count($genres)/4)) as $genreColumn)
                    <div class="col-md-3">
                        @foreach($genreColumn as $genre)
                            <a href="{{ route('movies.byGenre', $genre['id']) }}"
                               class="genre-link">
                                <i class="fas fa-tag me-2"></i> {{ $genre['name'] }}
                            </a>
                        @endforeach
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center">
                    <div class="no-results">
                        <i class="fas fa-film"></i>
                        <h3 class="mt-3">Genres non disponibles</h3>
                        <p class="text-muted">Les genres n'ont pas pu être chargés</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="section-title">{{ $pageTitle }}</h2>
                <p class="fs-5">Découvrez <strong>{{ count($movies) }}</strong> films populaires sur <strong>{{ $totalResults }}</strong> disponibles</p>
                @auth
                    <div class="alert alert-success" style="background-color: #1a1a1a; border-color: #333; color: #28a745;">
                        <i class="fas fa-check-circle"></i> Bienvenue <strong>{{ Auth::user()->name }}</strong> ! Profitez de votre expérience Tounsiflix.
                    </div>
                @endif
            </div>
        </div>

        <!-- Liste des films -->
        <div class="row">
            @forelse ($movies as $movie)
                <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                    <a href="{{ route('movies.show', $movie['id']) }}" style="text-decoration: none; color: inherit;">
                        <div class="movie-card">
                            <!-- Note du film -->
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-star"></i> {{ number_format($movie['vote_average'], 1) }}
                                </span>
                            </div>

                            <!-- Poster du film -->
                            <img src="{{ $movie['poster_url'] }}"
                                 alt="{{ $movie['title'] }}"
                                 class="movie-poster"
                                 onerror="this.src='https://via.placeholder.com/300x450/1a1a1a/ffffff?text=No+Image'">

                            <div class="movie-info">
                                <div class="movie-title">{{ $movie['title'] }}</div>
                                <div class="movie-year">
                                    <i class="far fa-calendar me-1"></i> {{ date('Y', strtotime($movie['release_date'])) }}
                                </div>
                                <div class="movie-rating">
                                    <i class="fas fa-thumbs-up me-1"></i> {{ number_format($movie['vote_count']) }} votes
                                </div>

                                <!-- Genres -->
                                <div class="mt-3">
                                    @foreach(array_slice($movie['genres'], 0, 2) as $genreId)
                                        @php
                                            $genre = isset($genres) ? collect($genres)->firstWhere('id', $genreId) : null;
                                        @endphp
                                        @if($genre)
                                            <span class="badge genre-badge">{{ $genre['name'] }}</span>
                                        @endif
                                    @endforeach
                                </div>

                                <!-- Bouton favoris (seulement pour utilisateurs connectés) -->
                                @auth
                                    <div class="mt-3">
                                        <button class="btn btn-sm btn-outline-danger w-100 add-to-favorites" data-movie-id="{{ $movie['id'] }}">
                                            <i class="far fa-heart"></i> Ajouter aux favoris
                                        </button>
                                    </div>
                                @else
                                    <div class="mt-3">
                                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary w-100">
                                            <i class="fas fa-lock"></i> Connectez-vous pour ajouter
                                        </a>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="no-results">
                        <i class="fas fa-film"></i>
                        <h3 class="mt-3">Aucun film trouvé</h3>
                        <p class="text-muted">Essayez de modifier vos critères de recherche</p>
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
                        <!-- Première page -->
                        @if($currentPage > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ route('movies.index', ['page' => 1]) }}">
                                    <i class="fas fa-angle-double-left"></i> Première
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="{{ route('movies.index', ['page' => $currentPage - 1]) }}">
                                    <i class="fas fa-chevron-left"></i> Précédent
                                </a>
                            </li>
                        @endif

                        <!-- Pages autour de la page actuelle -->
                        @php
                            $start = max(1, $currentPage - 2);
                            $end = min($totalPages, $currentPage + 2);

                            // Ajuster pour toujours montrer 5 pages si possible
                            if($end - $start < 4 && $totalPages > 5) {
                                if($currentPage < 3) {
                                    $end = min($totalPages, 5);
                                } elseif($currentPage > $totalPages - 2) {
                                    $start = max(1, $totalPages - 4);
                                }
                            }
                        @endphp

                        @for($i = $start; $i <= $end; $i++)
                            <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                                <a class="page-link" href="{{ route('movies.index', ['page' => $i]) }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor

                        <!-- Dernière page -->
                        @if($currentPage < $totalPages)
                            <li class="page-item">
                                <a class="page-link" href="{{ route('movies.index', ['page' => $currentPage + 1]) }}">
                                    Suivant <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="{{ route('movies.index', ['page' => $totalPages]) }}">
                                    Dernière <i class="fas fa-angle-double-right"></i>
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>

                <!-- Information sur la pagination -->
                <div class="text-center mt-4">
                    <div class="d-inline-block p-3 rounded" style="background-color: #1a1a1a; border: 1px solid #333;">
                        <p class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Page <strong>{{ $currentPage }}</strong> sur <strong>{{ $totalPages }}</strong>
                            • <strong>{{ $totalResults }}</strong> films au total
                            @auth
                                • <strong>{{ Auth::user()->name }}</strong> connecté
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 text-center text-md-start">
                    <h4 style="color: #e50914;">
                        <i class="fas fa-film"></i> TOUNSIFLIX
                    </h4>
                    <p class="text-muted">Votre plateforme de streaming préférée</p>
                    @auth
                        <p class="text-success">
                            <i class="fas fa-user-check"></i> Connecté en tant que {{ Auth::user()->name }}
                        </p>
                    @endif
                </div>
                <div class="col-md-4 text-center">
                    <h5>Navigation</h5>
                    <div class="d-flex flex-column">
                        <a href="{{ route('movies.index') }}" class="text-muted mb-2">Accueil</a>
                        <a href="{{ route('movies.top_rated') }}" class="text-muted mb-2">Top Films</a>
                        <a href="{{ route('movies.search') }}" class="text-muted mb-2">Recherche</a>
                        <!-- Lien Séries TV ajouté dans le footer -->
                        <a href="{{ route('tv.index') }}" class="text-muted mb-2">Séries TV</a>
                        @auth
                            <a href="{{ route('profile') }}" class="text-muted mb-2">Mon Profil</a>
                            <a href="{{ route('favorites') }}" class="text-muted mb-2">Mes Favoris</a>
                        @endif
                    </div>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <h5>Données</h5>
                    <p class="text-muted">
                        Propulsé par <a href="https://www.themoviedb.org/" target="_blank" style="color: #0d6efd;">
                            <i class="fas fa-database"></i> TMDB
                        </a>
                    </p>
                    <p class="text-muted small">
                        &copy; {{ date('Y') }} Tounsiflix. Tous droits réservés.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🎬 Tounsiflix chargé avec succès !');

            // Effet de chargement des images
            const images = document.querySelectorAll('.movie-poster');
            images.forEach(img => {
                img.style.opacity = '0';
                img.addEventListener('load', function() {
                    this.style.transition = 'opacity 0.5s ease';
                    this.style.opacity = '1';
                });
                if (img.complete) {
                    img.style.opacity = '1';
                }
            });

            // Animation des cartes au scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Appliquer l'animation aux cartes
            document.querySelectorAll('.movie-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease';
                observer.observe(card);
            });

            // Boutons ajouter aux favoris
            document.querySelectorAll('.add-to-favorites').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const movieId = this.getAttribute('data-movie-id');
                    const button = this;

                    // Animation de chargement
                    const originalHTML = button.innerHTML;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ajout...';
                    button.disabled = true;

                    // Simulation d'ajout aux favoris (à remplacer par une vraie requête AJAX plus tard)
                    setTimeout(() => {
                        button.innerHTML = '<i class="fas fa-heart"></i> Ajouté !';
                        button.classList.remove('btn-outline-danger');
                        button.classList.add('btn-danger');

                        // Revenir à l'état initial après 2 secondes
                        setTimeout(() => {
                            button.innerHTML = originalHTML;
                            button.classList.remove('btn-danger');
                            button.classList.add('btn-outline-danger');
                            button.disabled = false;
                        }, 2000);
                    }, 1000);
                });
            });

            // Afficher un message de bienvenue pour les nouveaux utilisateurs
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('registered') && urlParams.get('registered') === 'true') {
                setTimeout(() => {
                    alert('🎉 Bienvenue sur Tounsiflix ! Votre compte a été créé avec succès.');
                }, 1000);
            }
        });
    </script>
</body>
</html>
