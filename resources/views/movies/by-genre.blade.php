<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} - Tounsiflix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #141414;
            color: #fff;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
        .navbar {
            background-color: #141414;
            border-bottom: 1px solid #333;
        }
        .genre-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 0;
            margin-bottom: 30px;
            border-radius: 10px;
        }
        .genre-badge {
            display: inline-block;
            padding: 8px 16px;
            margin: 5px;
            background-color: #333;
            color: white;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .genre-badge:hover {
            background-color: #e50914;
            transform: translateY(-2px);
        }
        .genre-badge.active {
            background-color: #e50914;
            font-weight: bold;
        }
        .movie-card {
            background-color: #1a1a1a;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s ease;
            margin-bottom: 20px;
        }
        .movie-card:hover {
            transform: scale(1.05);
            z-index: 10;
        }
        .movie-poster {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }
        .results-count {
            color: #999;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('homepage') }}">
                <h2 class="mb-0" style="color: #e50914;">🎬 TOUNSIFLIX</h2>
            </a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('movies.index') }}">Accueil</a>
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Genres
                    </a>
                    <div class="dropdown-menu dropdown-menu-dark">
                        @foreach($allGenres as $genre)
                            <a class="dropdown-item" href="{{ route('movies.byGenre', $genre['id']) }}">
                                {{ $genre['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- En-tête Genre -->
    <div class="container">
        <div class="genre-header text-center">
            <h1 class="display-4">{{ $currentGenre['name'] }}</h1>
            <p class="results-count">
                {{ $totalResults }} film(s) dans ce genre
            </p>

            <!-- Tous les genres (filtres) -->
            <div class="mt-4">
                <h5>Filtrer par genre :</h5>
                <div class="d-flex flex-wrap justify-content-center">
                    @foreach($allGenres as $genre)
                        <a href="{{ route('movies.byGenre', $genre['id']) }}"
                           class="genre-badge {{ $genre['id'] == $genreId ? 'active' : '' }}">
                            {{ $genre['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Liste des films -->
        <div class="row">
            @forelse ($movies as $movie)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('movies.show', $movie['id']) }}" style="text-decoration: none; color: inherit;">
                        <div class="movie-card">
                            <img src="{{ $movie['poster_url'] }}"
                                 alt="{{ $movie['title'] }}"
                                 class="movie-poster"
                                 onerror="this.src='https://via.placeholder.com/300x450?text=Image+non+disponible'">

                            <div class="movie-info p-3">
                                <div class="movie-title">{{ $movie['title'] }}</div>
                                <div class="movie-year">
                                    {{ date('Y', strtotime($movie['release_date'])) }}
                                </div>
                                <div class="movie-rating">
                                    ⭐ {{ number_format($movie['vote_average'], 1) }}/10
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        <h4>Aucun film trouvé dans ce genre</h4>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($totalPages > 1)
        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center">
                <!-- Page précédente -->
                @if($currentPage > 1)
                <li class="page-item">
                    <a class="page-link"
                       href="{{ route('movies.byGenre', ['genreId' => $genreId, 'page' => $currentPage - 1]) }}">
                        ← Précédent
                    </a>
                </li>
                @endif

                <!-- Pages numérotées -->
                @php
                    $start = max(1, $currentPage - 2);
                    $end = min($totalPages, $currentPage + 2);
                @endphp

                @for($i = $start; $i <= $end; $i++)
                    <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                        <a class="page-link"
                           href="{{ route('movies.byGenre', ['genreId' => $genreId, 'page' => $i]) }}">
                            {{ $i }}
                        </a>
                    </li>
                @endfor

                <!-- Page suivante -->
                @if($currentPage < $totalPages)
                <li class="page-item">
                    <a class="page-link"
                       href="{{ route('movies.byGenre', ['genreId' => $genreId, 'page' => $currentPage + 1]) }}">
                        Suivant →
                    </a>
                </li>
                @endif
            </ul>
        </nav>
        @endif
    </div>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container text-center">
            <p>🎬 Tounsiflix - Films par genre</p>
        </div>
    </footer>

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
