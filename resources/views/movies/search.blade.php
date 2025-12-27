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
        .movie-info {
            padding: 15px;
        }
        .movie-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .search-header {
            background-color: #1a1a1a;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 10px;
        }
        .search-form {
            max-width: 600px;
            margin: 0 auto;
        }
        .search-input {
            background-color: #333;
            border: none;
            color: white;
            padding: 15px;
            border-radius: 5px;
        }
        .search-input:focus {
            background-color: #444;
            color: white;
        }
        .results-count {
            color: #999;
            font-size: 1.1rem;
        }
        .pagination .page-link {
            background-color: #333;
            border-color: #444;
            color: #fff;
        }
        .pagination .page-item.active .page-link {
            background-color: #e50914;
            border-color: #e50914;
        }
        .pagination .page-link:hover {
            background-color: #444;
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
            <form action="{{ route('movies.search') }}" method="GET" class="d-flex">
                <input type="search"
                       name="q"
                       value="{{ $query }}"
                       class="form-control search-input me-2"
                       placeholder="Rechercher un film..."
                       required>
                <button type="submit" class="btn btn-danger">Rechercher</button>
            </form>
        </div>
    </nav>

    <!-- En-tête de recherche -->
    <div class="container">
        <div class="search-header">
            <div class="text-center">
                <h1>Résultats de recherche</h1>
                <p class="results-count">
                    {{ $totalResults }} résultat(s) trouvé(s) pour "<strong>{{ $query }}</strong>"
                </p>

                <!-- Formulaire de recherche -->
                <form action="{{ route('movies.search') }}" method="GET" class="search-form mt-4">
                    <div class="input-group">
                        <input type="search"
                               name="q"
                               value="{{ $query }}"
                               class="form-control search-input"
                               placeholder="Rechercher un film..."
                               required>
                        <button type="submit" class="btn btn-danger">Rechercher</button>
                    </div>
                </form>

                <!-- Lien retour -->
                <div class="mt-4">
                    <a href="{{ route('movies.index') }}" class="btn btn-outline-light">
                        ← Retour aux films populaires
                    </a>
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

                            <div class="movie-info">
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
                        <h4>Aucun film trouvé pour "{{ $query }}"</h4>
                        <p>Essayez avec d'autres termes de recherche.</p>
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
                       href="{{ route('movies.search', ['q' => $query, 'page' => $currentPage - 1]) }}">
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
                           href="{{ route('movies.search', ['q' => $query, 'page' => $i]) }}">
                            {{ $i }}
                        </a>
                    </li>
                @endfor

                <!-- Page suivante -->
                @if($currentPage < $totalPages)
                <li class="page-item">
                    <a class="page-link"
                       href="{{ route('movies.search', ['q' => $query, 'page' => $currentPage + 1]) }}">
                        Suivant →
                    </a>
                </li>
                @endif
            </ul>
        </nav>
        @endif

        <!-- Résumé pagination -->
        <div class="text-center mt-3 text-muted">
            Page {{ $currentPage }} sur {{ $totalPages }}
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container text-center">
            <p>🎬 Tounsiflix - Recherche de films</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
