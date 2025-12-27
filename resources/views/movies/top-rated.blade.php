<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} - Tounsiflix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Reprendre les styles de index.blade.php */
        body {
            background-color: #141414;
            color: #fff;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
        .navbar {
            background-color: #141414;
            border-bottom: 1px solid #333;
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
        .top-rated-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            padding: 40px 0;
            margin-bottom: 30px;
            border-radius: 10px;
        }
        .rating-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #f5c518;
            color: #000;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9rem;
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
                <a class="nav-link" href="{{ route('movies.index') }}">Populaires</a>
                <a class="nav-link active" href="{{ route('movies.top_rated') }}">Mieux Notés</a>
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Genres
                    </a>
                    <div class="dropdown-menu dropdown-menu-dark">
                        @foreach($genres as $genre)
                            <a class="dropdown-item" href="{{ route('movies.byGenre', $genre['id']) }}">
                                {{ $genre['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- En-tête Top Rated -->
    <div class="container">
        <div class="top-rated-header text-center">
            <h1 class="display-4">🎖️ Films Mieux Notés</h1>
            <p class="lead">Les films avec les meilleures notes des utilisateurs</p>
            <div class="results-count mt-3">
                {{ $totalResults }} films • Page {{ $currentPage }} sur {{ $totalPages }}
            </div>
        </div>

        <!-- Liste des films -->
        <div class="row">
            @forelse ($movies as $movie)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('movies.show', $movie['id']) }}" style="text-decoration: none; color: inherit;">
                        <div class="movie-card position-relative">
                            <span class="rating-badge">⭐ {{ number_format($movie['vote_average'], 1) }}</span>
                            <img src="{{ $movie['poster_url'] }}"
                                 alt="{{ $movie['title'] }}"
                                 class="movie-poster"
                                 onerror="this.src='https://via.placeholder.com/300x450?text=Image+non+disponible'">

                            <div class="movie-info p-3">
                                <div class="movie-title">{{ $movie['title'] }}</div>
                                <div class="movie-year">
                                    {{ date('Y', strtotime($movie['release_date'])) }}
                                </div>
                                <div class="mt-2">
                                    <small>{{ number_format($movie['vote_count']) }} votes</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        <h4>Aucun film trouvé</h4>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination (identique à index.blade.php) -->
        @if($totalPages > 1)
        <div class="row mt-5">
            <div class="col-12">
                <nav aria-label="Navigation des pages">
                    <ul class="pagination justify-content-center">
                        @if($currentPage > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ route('movies.top_rated', ['page' => 1]) }}">
                                    &laquo; Première
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="{{ route('movies.top_rated', ['page' => $currentPage - 1]) }}">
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
                                <a class="page-link" href="{{ route('movies.top_rated', ['page' => $i]) }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor

                        @if($currentPage < $totalPages)
                            <li class="page-item">
                                <a class="page-link" href="{{ route('movies.top_rated', ['page' => $currentPage + 1]) }}">
                                    Suivant →
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="{{ route('movies.top_rated', ['page' => $totalPages]) }}">
                                    Dernière &raquo;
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
    <footer class="footer mt-5">
        <div class="container text-center">
            <p>🎬 Tounsiflix - Films mieux notés</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
