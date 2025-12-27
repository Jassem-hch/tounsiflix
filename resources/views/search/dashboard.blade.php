<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard de Recherche - Tounsiflix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --tounsiflix-red: #e50914;
            --tounsiflix-dark: #141414;
            --tounsiflix-gray: #2d2d2d;
            --youtube-red: #FF0000;
            --freevee-blue: #00A8E1;
            --crackle-orange: #FF6B00;
            --tubi-pink: #FF6B6B;
            --pluto-purple: #7822FF;
            --vimeo-blue: #1ab7ea;
            --short-orange: #FF6B35;
        }

        body {
            background-color: var(--tounsiflix-dark);
            color: #fff;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background-color: rgba(20, 20, 20, 0.95) !important;
            border-bottom: 1px solid #333;
            padding: 0.8rem 0;
        }

        .navbar-brand {
            color: var(--tounsiflix-red) !important;
            font-weight: bold;
            font-size: 1.8rem;
            letter-spacing: -0.5px;
        }

        .dashboard-header {
            background: linear-gradient(135deg, rgba(229, 9, 20, 0.9), rgba(20, 20, 20, 0.95));
            padding: 80px 0 40px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1925&q=80') center/cover;
            opacity: 0.2;
            z-index: -1;
        }

        .search-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }

        .search-subtitle {
            font-size: 1.3rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 40px;
            max-width: 800px;
        }

        .search-box {
            background: rgba(30, 30, 30, 0.9);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .form-control-lg {
            background-color: rgba(20, 20, 20, 0.8);
            border: 2px solid rgba(255,255,255,0.1);
            color: white;
            padding: 15px 20px;
            font-size: 1.2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .form-control-lg:focus {
            background-color: rgba(30, 30, 30, 0.9);
            border-color: var(--tounsiflix-red);
            box-shadow: 0 0 0 0.25rem rgba(229, 9, 20, 0.25);
            color: white;
        }

        .form-control-lg::placeholder {
            color: rgba(255,255,255,0.5);
        }

        .btn-search {
            background: linear-gradient(135deg, var(--tounsiflix-red), #b20710);
            border: none;
            color: white;
            font-weight: 600;
            padding: 15px 40px;
            border-radius: 10px;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-search:hover {
            background: linear-gradient(135deg, #f40612, #a40610);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(229, 9, 20, 0.3);
        }

        .btn-search:active {
            transform: translateY(0);
        }

        .filters-container {
            background: rgba(30, 30, 30, 0.8);
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .filter-label {
            font-weight: 600;
            margin-bottom: 15px;
            color: rgba(255,255,255,0.9);
            font-size: 1.1rem;
        }

        .filter-select {
            background-color: rgba(20, 20, 20, 0.8);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
            border-radius: 8px;
            padding: 10px 15px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            border-color: var(--tounsiflix-red);
            box-shadow: 0 0 0 0.25rem rgba(229, 9, 20, 0.25);
        }

        .stats-card {
            background: linear-gradient(135deg, rgba(40,40,40,0.9), rgba(30,30,30,0.95));
            border-radius: 15px;
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            border-color: rgba(229, 9, 20, 0.3);
        }

        .stats-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--tounsiflix-red);
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: white;
        }

        .stats-label {
            font-size: 1rem;
            color: rgba(255,255,255,0.7);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .results-section {
            margin-top: 60px;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--tounsiflix-red);
            display: inline-block;
        }

        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .result-card {
            background: linear-gradient(135deg, rgba(40,40,40,0.8), rgba(30,30,30,0.9));
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .result-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            border-color: rgba(229, 9, 20, 0.3);
        }

        .result-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .result-info {
            padding: 20px;
        }

        .result-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: white;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .result-platform {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .platform-youtube {
            background: rgba(255, 0, 0, 0.2);
            color: #FF0000;
            border: 1px solid rgba(255, 0, 0, 0.3);
        }

        .platform-freevee {
            background: rgba(0, 168, 225, 0.2);
            color: #00A8E1;
            border: 1px solid rgba(0, 168, 225, 0.3);
        }

        .platform-crackle {
            background: rgba(255, 107, 0, 0.2);
            color: #FF6B00;
            border: 1px solid rgba(255, 107, 0, 0.3);
        }

        .platform-tubi {
            background: rgba(255, 107, 107, 0.2);
            color: #FF6B6B;
            border: 1px solid rgba(255, 107, 107, 0.3);
        }

        .result-description {
            color: rgba(255,255,255,0.7);
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .btn-view {
            background: linear-gradient(135deg, var(--tounsiflix-red), #b20710);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-view:hover {
            background: linear-gradient(135deg, #f40612, #a40610);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(229, 9, 20, 0.3);
        }

        .recent-searches {
            background: linear-gradient(135deg, rgba(40,40,40,0.9), rgba(30,30,30,0.95));
            border-radius: 15px;
            padding: 30px;
            margin-top: 40px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .search-item {
            padding: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .search-item:hover {
            background: rgba(255,255,255,0.05);
            border-radius: 8px;
        }

        .search-item:last-child {
            border-bottom: none;
        }

        .search-term {
            font-weight: 600;
            color: white;
            margin-bottom: 5px;
        }

        .search-meta {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.6);
        }

        .btn-clear {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.8);
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-clear:hover {
            background: rgba(255,255,255,0.2);
            color: white;
            border-color: rgba(255,255,255,0.3);
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 40px;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(255,255,255,0.1);
            border-top: 5px solid var(--tounsiflix-red);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: rgba(255,255,255,0.7);
        }

        .no-results i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: rgba(255,255,255,0.3);
        }

        .no-results h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: white;
        }

        .pagination {
            margin-top: 40px;
        }

        .page-link {
            background-color: rgba(30, 30, 30, 0.8);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.8);
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background-color: rgba(229, 9, 20, 0.2);
            border-color: rgba(229, 9, 20, 0.3);
            color: white;
        }

        .page-item.active .page-link {
            background-color: var(--tounsiflix-red);
            border-color: var(--tounsiflix-red);
            color: white;
        }

        .page-item.disabled .page-link {
            background-color: rgba(30, 30, 30, 0.4);
            border-color: rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.4);
        }

        .footer {
            background-color: #000;
            padding: 40px 0 20px;
            margin-top: 80px;
            border-top: 1px solid #333;
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-header {
                padding: 40px 0 30px;
            }

            .search-title {
                font-size: 2.5rem;
            }

            .search-subtitle {
                font-size: 1.1rem;
            }

            .search-box {
                padding: 25px;
            }

            .results-grid {
                grid-template-columns: 1fr;
            }

            .stats-number {
                font-size: 2rem;
            }
        }

        @media (max-width: 576px) {
            .search-title {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .btn-search {
                padding: 15px 20px;
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('movies.index') }}">
                <i class="fas fa-film me-2"></i>TOUNSIFLIX
            </a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('movies.index') }}">
                    <i class="fas fa-home me-1"></i> Accueil
                </a>
                <a class="nav-link" href="{{ route('movies.youtube') }}">
                    <i class="fab fa-youtube text-danger me-1"></i> YouTube
                </a>
                <a class="nav-link" href="{{ route('movies.tunisia') }}">
                    <i class="fas fa-globe-africa text-info me-1"></i> Tunisie
                </a>
                <a class="nav-link active" href="{{ route('search.dashboard') }}">
                    <i class="fas fa-search me-1"></i> Recherche
                </a>
            </div>
        </div>
    </nav>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="container">
            <h1 class="search-title fade-in">
                <i class="fas fa-search me-3"></i>Recherche Intelligente
            </h1>
            <p class="search-subtitle fade-in">
                Découvrez des films gratuits sur 7 plateformes différentes. Notre moteur de recherche intelligent
                scanne YouTube, Freevee, Crackle, Tubi, Pluto TV, Vimeo et Short of the Week pour trouver le contenu que vous cherchez.
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Search Box -->
        <div class="search-box fade-in">
            <form id="searchForm" action="{{ route('search.execute') }}" method="GET">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <input type="text"
                                   class="form-control form-control-lg"
                                   id="searchQuery"
                                   name="query"
                                   placeholder="Rechercher un film, une série ou un court-métrage..."
                                   value="{{ $query ?? '' }}"
                                   required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-search">
                            <i class="fas fa-search me-2"></i> Rechercher
                        </button>
                    </div>
                </div>

                <!-- Advanced Filters -->
                <div class="filters-container">
                    <h5 class="filter-label mb-4">
                        <i class="fas fa-sliders-h me-2"></i>Filtres avancés
                    </h5>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="platform" class="form-label text-muted mb-2">Plateforme</label>
                            <select class="filter-select" id="platform" name="platform">
                                <option value="">Toutes les plateformes</option>
                                <option value="youtube" {{ ($platform ?? '') == 'youtube' ? 'selected' : '' }}>YouTube</option>
                                <option value="freevee" {{ ($platform ?? '') == 'freevee' ? 'selected' : '' }}>Amazon Freevee</option>
                                <option value="crackle" {{ ($platform ?? '') == 'crackle' ? 'selected' : '' }}>Crackle</option>
                                <option value="tubi" {{ ($platform ?? '') == 'tubi' ? 'selected' : '' }}>Tubi</option>
                                <option value="pluto_tv" {{ ($platform ?? '') == 'pluto_tv' ? 'selected' : '' }}>Pluto TV</option>
                                <option value="vimeo" {{ ($platform ?? '') == 'vimeo' ? 'selected' : '' }}>Vimeo Staff Picks</option>
                                <option value="short_of_the_week" {{ ($platform ?? '') == 'short_of_the_week' ? 'selected' : '' }}>Short of the Week</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="genre" class="form-label text-muted mb-2">Genre</label>
                            <select class="filter-select" id="genre" name="genre">
                                <option value="">Tous les genres</option>
                                @foreach($genres ?? [] as $genre)
                                    <option value="{{ $genre['id'] }}" {{ ($genreId ?? '') == $genre['id'] ? 'selected' : '' }}>
                                        {{ $genre['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="year" class="form-label text-muted mb-2">Année</label>
                            <select class="filter-select" id="year" name="year">
                                <option value="">Toutes les années</option>
                                @for($i = date('Y'); $i >= 1900; $i--)
                                    <option value="{{ $i }}" {{ ($year ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="language" class="form-label text-muted mb-2">Langue</label>
                            <select class="filter-select" id="language" name="language">
                                <option value="">Toutes les langues</option>
                                <option value="fr" {{ ($language ?? '') == 'fr' ? 'selected' : '' }}>Français</option>
                                <option value="en" {{ ($language ?? '') == 'en' ? 'selected' : '' }}>Anglais</option>
                                <option value="ar" {{ ($language ?? '') == 'ar' ? 'selected' : '' }}>Arabe</option>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Loading Spinner -->
        <div id="loadingSpinner" class="loading-spinner">
            <div class="spinner"></div>
            <p>Recherche en cours...</p>
        </div>

        <!-- Search Results -->
        @if(isset($results))
        <div class="results-section fade-in">
            <h2 class="section-title">
                <i class="fas fa-list-ul me-2"></i>Résultats de recherche
                @if($query)
                : "{{ $query }}"
                @endif
            </h2>

            <!-- Stats -->
            <div class="row mb-5">
                <div class="col-md-3 mb-3">
                    <div class="stats-card text-center">
                        <div class="stats-icon">
                            <i class="fas fa-film"></i>
                        </div>
                        <div class="stats-number">{{ $totalResults ?? 0 }}</div>
                        <div class="stats-label">Résultats trouvés</div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stats-card text-center">
                        <div class="stats-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="stats-number">{{ $platformCount ?? 7 }}</div>
                        <div class="stats-label">Plateformes</div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stats-card text-center">
                        <div class="stats-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stats-number">{{ $searchTime ?? 0 }}s</div>
                        <div class="stats-label">Temps de recherche</div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stats-card text-center">
                        <div class="stats-icon">
                            <i class="fas fa-filter"></i>
                        </div>
                        <div class="stats-number">{{ $filtersApplied ?? 0 }}</div>
                        <div class="stats-label">Filtres appliqués</div>
                    </div>
                </div>
            </div>

            @if(!empty($results))
                <div class="results-grid">
                    @foreach($results as $result)
                    <div class="result-card fade-in">
                        @if(isset($result['poster_url']))
                            <img src="{{ $result['poster_url'] }}"
                                 alt="{{ $result['title'] }}"
                                 class="result-image"
                                 onerror="this.src='https://via.placeholder.com/300x200/2d2d2d/ffffff?text=Poster'">
                        @else
                            <div class="result-image d-flex align-items-center justify-content-center"
                                 style="background: linear-gradient(135deg, #2d2d2d, #1a1a1a);">
                                <i class="fas fa-film fa-3x text-secondary"></i>
                            </div>
                        @endif

                        <div class="result-info">
                            <h3 class="result-title">{{ $result['title'] ?? 'Titre inconnu' }}</h3>

                            @if(isset($result['platform']))
                            <span class="result-platform platform-{{ $result['platform'] }}">
                                @switch($result['platform'])
                                    @case('youtube')
                                        <i class="fab fa-youtube me-1"></i> YouTube
                                        @break
                                    @case('freevee')
                                        <i class="fas fa-tv me-1"></i> Freevee
                                        @break
                                    @case('crackle')
                                        <i class="fas fa-bolt me-1"></i> Crackle
                                        @break
                                    @case('tubi')
                                        <i class="fab fa-tubi me-1"></i> Tubi
                                        @break
                                    @case('pluto_tv')
                                        <i class="fas fa-satellite-dish me-1"></i> Pluto TV
                                        @break
                                    @case('vimeo')
                                        <i class="fab fa-vimeo-v me-1"></i> Vimeo
                                        @break
                                    @case('short_of_the_week')
                                        <i class="fas fa-star me-1"></i> Short of the Week
                                        @break
                                    @default
                                        {{ $result['platform'] }}
                                @endswitch
                            </span>
                            @endif

                            <p class="result-description">
                                {{ $result['overview'] ?? 'Aucune description disponible.' }}
                            </p>

                            @if(isset($result['id']))
                            <a href="{{ route('movies.show', $result['id']) }}" class="btn btn-view">
                                <i class="fas fa-eye me-2"></i> Voir les détails
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if(isset($pagination) && $pagination['total_pages'] > 1)
                <nav aria-label="Page navigation" class="pagination">
                    <ul class="pagination justify-content-center">
                        <li class="page-item {{ $pagination['current_page'] == 1 ? 'disabled' : '' }}">
                            <a class="page-link"
                               href="{{ route('search.execute', array_merge(request()->query(), ['page' => $pagination['current_page'] - 1])) }}">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>

                        @for($i = 1; $i <= min(5, $pagination['total_pages']); $i++)
                            <li class="page-item {{ $pagination['current_page'] == $i ? 'active' : '' }}">
                                <a class="page-link"
                                   href="{{ route('search.execute', array_merge(request()->query(), ['page' => $i])) }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor

                        @if($pagination['total_pages'] > 5)
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                            <li class="page-item">
                                <a class="page-link"
                                   href="{{ route('search.execute', array_merge(request()->query(), ['page' => $pagination['total_pages']])) }}">
                                    {{ $pagination['total_pages'] }}
                                </a>
                            </li>
                        @endif

                        <li class="page-item {{ $pagination['current_page'] == $pagination['total_pages'] ? 'disabled' : '' }}">
                            <a class="page-link"
                               href="{{ route('search.execute', array_merge(request()->query(), ['page' => $pagination['current_page'] + 1])) }}">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
                @endif
            @else
                <div class="no-results fade-in">
                    <i class="fas fa-search"></i>
                    <h3>Aucun résultat trouvé</h3>
                    <p>Essayez avec d'autres termes de recherche ou ajustez vos filtres.</p>
                </div>
            @endif
        </div>
        @else
        <!-- Initial State -->
        <div class="results-section fade-in">
            <h2 class="section-title">
                <i class="fas fa-chart-line me-2"></i>Statistiques
            </h2>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="recent-searches">
                        <h5 class="filter-label mb-4">
                            <i class="fas fa-history me-2"></i>Recherches récentes
                        </h5>

                        @if(!empty($recentSearches ?? []))
                            @foreach($recentSearches as $search)
                            <div class="search-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="search-term">{{ $search['query'] }}</div>
                                        <div class="search-meta">
                                            {{ $search['results_count'] }} résultats • {{ $search['platform'] ?? 'Toutes plateformes' }} • {{ $search['created_at']->diffForHumans() }}
                                        </div>
                                    </div>
                                    <a href="{{ route('search.execute', ['query' => $search['query']]) }}" class="btn btn-sm btn-view">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                </div>
                            </div>
                            @endforeach

                            @if(count($recentSearches) > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('search.history') }}" class="btn btn-clear">
                                    Voir toute l'historique
                                </a>
                            </div>
                            @endif
                        @else
                            <p class="text-center text-muted py-4">
                                <i class="fas fa-search fa-2x mb-3"></i><br>
                                Aucune recherche récente
                            </p>
                        @endif
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="recent-searches">
                        <h5 class="filter-label mb-4">
                            <i class="fas fa-trophy me-2"></i>Top plateformes
                        </h5>

                        @if(!empty($topPlatforms ?? []))
                            @foreach($topPlatforms as $platform)
                            <div class="search-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="search-term">
                                            @switch($platform['platform'])
                                                @case('youtube')
                                                    <i class="fab fa-youtube text-danger me-2"></i> YouTube
                                                    @break
                                                @case('freevee')
                                                    <i class="fas fa-tv text-info me-2"></i> Freevee
                                                    @break
                                                @case('crackle')
                                                    <i class="fas fa-bolt text-warning me-2"></i> Crackle
                                                    @break
                                                @case('tubi')
                                                    <i class="fab fa-tubi text-pink me-2"></i> Tubi
                                                    @break
                                                @case('pluto_tv')
                                                    <i class="fas fa-satellite-dish text-purple me-2"></i> Pluto TV
                                                    @break
                                                @case('vimeo')
                                                    <i class="fab fa-vimeo-v text-blue me-2"></i> Vimeo
                                                    @break
                                                @case('short_of_the_week')
                                                    <i class="fas fa-star text-orange me-2"></i> Short of the Week
                                                    @break
                                            @endswitch
                                        </div>
                                        <div class="search-meta">
                                            {{ $platform['count'] }} films trouvés
                                        </div>
                                    </div>
                                    <span class="badge bg-dark">{{ $platform['percentage'] }}%</span>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-center text-muted py-4">
                                <i class="fas fa-chart-bar fa-2x mb-3"></i><br>
                                Aucune statistique disponible
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Tips Section -->
        <div class="recent-searches mt-5 fade-in">
            <h5 class="filter-label mb-4">
                <i class="fas fa-lightbulb me-2"></i>Conseils de recherche
            </h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="search-item">
                        <div class="search-term text-primary">
                            <i class="fas fa-search-plus me-2"></i>Recherche avancée
                        </div>
                        <div class="search-meta">
                            Utilisez les filtres pour affiner vos résultats par plateforme, genre, année et langue.
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="search-item">
                        <div class="search-term text-success">
                            <i class="fas fa-globe-americas me-2"></i>Disponibilité régionale
                        </div>
                        <div class="search-meta">
                            YouTube, Pluto TV, Vimeo et Short of the Week sont disponibles en Tunisie sans VPN.
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="search-item">
                        <div class="search-term text-warning">
                            <i class="fas fa-video me-2"></i>Contenu gratuit
                        </div>
                        <div class="search-meta">
                            Tous les films trouvés sont disponibles gratuitement, certains avec publicités.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 style="color: #e50914; font-weight: 700;">
                        <i class="fas fa-film me-2"></i> TOUNSIFLIX
                    </h5>
                    <p class="text-muted small">
                        Recherche intelligente de films gratuits sur 7 plateformes différentes.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('search.dashboard') }}" class="btn btn-outline-light mb-2">
                        <i class="fas fa-search me-1"></i> Nouvelle recherche
                    </a>
                    <a href="{{ route('movies.index') }}" class="btn btn-outline-light mb-2 ms-2">
                        <i class="fas fa-home me-1"></i> Accueil
                    </a>
                </div>
            </div>
            <hr class="bg-secondary my-4">
            <div class="row text-center">
                <div class="col-md-3 mb-2">
                    <div class="text-muted small">
                        <i class="fab fa-youtube text-danger me-1"></i> YouTube
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <div class="text-muted small">
                        <i class="fas fa-tv text-info me-1"></i> Freevee
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <div class="text-muted small">
                        <i class="fas fa-bolt text-warning me-1"></i> Crackle
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <div class="text-muted small">
                        <i class="fab fa-tubi text-pink me-1"></i> Tubi
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <div class="text-muted small">
                        <i class="fas fa-satellite-dish text-purple me-1"></i> Pluto TV
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <div class="text-muted small">
                        <i class="fab fa-vimeo-v text-blue me-1"></i> Vimeo
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <div class="text-muted small">
                        <i class="fas fa-star text-orange me-1"></i> Short of the Week
                    </div>
                </div>
            </div>
            <hr class="bg-secondary my-4">
            <div class="text-center text-muted small">
                &copy; {{ date('Y') }} Tounsiflix. Tous droits réservés.
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchForm = document.getElementById('searchForm');
            const loadingSpinner = document.getElementById('loadingSpinner');

            if (searchForm) {
                searchForm.addEventListener('submit', function(e) {
                    const query = document.getElementById('searchQuery').value.trim();

                    if (query === '') {
                        e.preventDefault();
                        alert('Veuillez entrer un terme de recherche.');
                        return;
                    }

                    // Show loading spinner
                    if (loadingSpinner) {
                        loadingSpinner.style.display = 'block';
                    }

                    // Add loading class to body
                    document.body.classList.add('searching');
                });
            }

            // Save search preferences to localStorage
            const filterSelects = document.querySelectorAll('.filter-select');
            filterSelects.forEach(select => {
                select.addEventListener('change', function() {
                    localStorage.setItem(`search_${this.id}`, this.value);
                });

                // Load saved preferences
                const savedValue = localStorage.getItem(`search_${select.id}`);
                if (savedValue !== null) {
                    select.value = savedValue;
                }
            });

            // Auto-focus search input
            const searchInput = document.getElementById('searchQuery');
            if (searchInput && !searchInput.value) {
                searchInput.focus();
            }

            // Animation on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                    }
                });
            }, observerOptions);

            // Observe all result cards and stats cards
            document.querySelectorAll('.result-card, .stats-card').forEach(el => {
                observer.observe(el);
            });
        });
    </script>

    <!-- Widget Telegram -->
    @include('partials.telegram-widget')

    <!-- Messages flash -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3" role="alert" style="z-index: 1050;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show position-fixed top-0 end-0 m-3" role="alert" style="z-index: 1050;">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</body>
</html>
