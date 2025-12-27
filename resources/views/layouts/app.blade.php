<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? ($movie->title ?? 'Détails') }} - Tounsiflix</title>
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
        }
        .movie-header {
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)),
                        url('{{ $movie->backdrop_url ?? ($movie["backdrop_url"] ?? "") }}');
            background-size: cover;
            background-position: center;
            padding: 60px 0;
            margin-bottom: 30px;
        }
        .movie-poster-large {
            width: 100%;
            max-width: 300px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .movie-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .movie-info-item {
            margin-bottom: 10px;
        }
        .movie-overview {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #ccc;
        }
        .cast-card {
            background-color: #1a1a1a;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 15px;
        }
        .cast-photo {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .cast-name {
            padding: 10px;
            font-weight: bold;
        }
        .cast-character {
            padding: 0 10px 10px;
            color: #999;
            font-size: 0.9rem;
        }
        .similar-movie {
            background-color: #1a1a1a;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s;
        }
        .similar-movie:hover {
            transform: scale(1.05);
        }
        .similar-poster {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .badge-genre {
            background-color: #333;
            color: #fff;
            margin-right: 5px;
            margin-bottom: 5px;
        }
        .rating-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background-color: #081c22;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #21d07a;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .footer {
            background-color: #000;
            padding: 20px 0;
            margin-top: 50px;
            border-top: 1px solid #333;
        }
        .btn-watch {
            background: #e50914;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: bold;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .btn-watch:hover {
            background: #f40612;
            color: white;
        }
        .btn-add-library {
            background: #333;
            color: white;
            border: 1px solid #666;
        }
        .btn-add-library:hover {
            background: #444;
            color: white;
        }
        .video-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #21d07a;
            color: black;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
        }

        /* Streaming section styles */
        .free-streaming-section {
            animation: fadeIn 0.5s ease-in;
        }

        .youtube-section {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .streaming-platform-card {
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .streaming-platform-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(40, 167, 69, 0.2);
            border-color: #28a745 !important;
        }

        .youtube-card {
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .youtube-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 0, 0, 0.2);
            border-color: #FF0000 !important;
        }

        .platform-icon {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .streaming-info {
            font-size: 0.8rem;
        }

        .youtube-badge {
            background: #FF0000;
            color: white;
        }

        /* Pour les mobiles */
        @media (max-width: 768px) {
            .free-streaming-section .col-md-6,
            .youtube-section .col-md-6 {
                margin-bottom: 10px;
            }

            .streaming-platform-card,
            .youtube-card {
                margin-bottom: 10px;
            }

            .movie-title {
                font-size: 1.8rem;
            }

            .movie-poster-large {
                max-width: 200px;
                margin: 0 auto;
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('homepage') ?? route('movies.index') }}">
                <h2 class="mb-0" style="color: #e50914;">🎬 TOUNSIFLIX</h2>
            </a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('movies.index') }}">
                    <i class="fas fa-arrow-left me-1"></i> Retour aux films
                </a>
                <a class="nav-link" href="{{ route('movies.youtube') }}">
                    <i class="fab fa-youtube text-danger me-1"></i> Films YouTube
                </a>
            </div>
        </div>
    </nav>

    <!-- En-tête du film -->
    <div class="movie-header">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 position-relative">
                    <img src="{{ $movie->poster_url ?? $movie['poster_url'] ?? '' }}"
                         alt="{{ $movie->title ?? $movie['title'] }}"
                         class="movie-poster-large"
                         onerror="this.src='https://via.placeholder.com/300x450?text=Image+non+disponible'">

                    <!-- Badge si le film a une vidéo -->
                    @if(isset($movie->hasVideo) && $movie->hasVideo)
                        <div class="video-badge">
                            <i class="fas fa-play"></i> Disponible
                        </div>
                    @endif
                </div>
                <div class="col-md-8">
                    <h1 class="movie-title">{{ $movie->title ?? $movie['title'] }}</h1>
                    <h4 class="text-muted mb-4">{{ $movie->original_title ?? $movie['original_title'] ?? '' }}</h4>

                    <!-- Boutons d'action -->
                    <div class="mb-4">
                        @if(isset($movie->hasVideo) && $movie->hasVideo)
                            <a href="{{ route('movies.play', $movie->id) }}" class="btn btn-watch me-3">
                                <i class="fas fa-play"></i> Regarder maintenant
                            </a>
                        @elseif(!($isTmdbId ?? false))
                            @auth
                                @if(auth()->user()->is_admin ?? false)
                                    <button type="button" class="btn btn-warning me-3" data-bs-toggle="modal" data-bs-target="#addVideoModal">
                                        <i class="fas fa-plus"></i> Ajouter une vidéo
                                    </button>
                                @endif
                            @endauth
                        @endif

                        @if($isTmdbId ?? true)
                            @auth
                                <form action="{{ route('movies.add_to_library', $movie->tmdb_id ?? $movie['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-add-library">
                                        <i class="fas fa-plus"></i> Ajouter à ma bibliothèque
                                    </button>
                                </form>
                            @endauth
                        @endif
                    </div>

                    {{-- SECTION YOUTUBE --}}
                    @if(isset($has_youtube_link) && $has_youtube_link && isset($youtube_link))
                    <div class="youtube-section mb-4">
                        <h5 class="text-danger mb-3">
                            <i class="fab fa-youtube me-2"></i>Regarder sur YouTube
                        </h5>

                        <div class="row g-2">
                            <div class="col-md-6">
                                <div class="youtube-card p-3 rounded" style="background: rgba(255, 0, 0, 0.1); border: 1px solid rgba(255, 0, 0, 0.3);">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="platform-icon me-2" style="color: #FF0000;">
                                            <i class="fab fa-youtube fa-2x"></i>
                                        </div>
                                        <div>
                                            <strong style="color: #FF0000; font-size: 1.2rem;">YouTube</strong>
                                            <div class="text-muted small">Plateforme mondiale</div>
                                        </div>
                                    </div>

                                    <p class="mb-3">
                                        <i class="fas fa-check text-success me-1"></i>
                                        Disponible dans votre région
                                        <br>
                                        <i class="fas fa-check text-success me-1"></i>
                                        Des milliers de films gratuits
                                        <br>
                                        <i class="fas fa-ad text-warning me-1"></i>
                                        Avec publicités
                                    </p>

                                    @if($youtube_link['type'] == 'direct')
                                        <a href="{{ $youtube_link['url'] }}" target="_blank"
                                           class="btn btn-danger w-100 btn-lg">
                                            <i class="fas fa-play me-2"></i>
                                            Regarder maintenant
                                        </a>
                                        <small class="text-muted d-block mt-2 text-center">
                                            Lien direct vers le film
                                        </small>
                                    @else
                                        <a href="{{ $youtube_link['url'] }}" target="_blank"
                                           class="btn btn-danger w-100 btn-lg">
                                            <i class="fas fa-search me-2"></i>
                                            Rechercher ce film sur YouTube
                                        </a>
                                        <small class="text-muted d-block mt-2 text-center">
                                            Recherche automatique de "{{ $movie->title }}"
                                        </small>
                                    @endif
                                </div>
                            </div>

                            {{-- AUTRES LIENS YOUTUBE --}}
                            @if(isset($youtube_link['all_links']))
                            <div class="col-md-6">
                                <div class="p-3">
                                    <h6 class="text-white mb-3">Autres contenus YouTube :</h6>
                                    <div class="row g-2">
                                        @foreach($youtube_link['all_links'] as $type => $link)
                                        <div class="col-6">
                                            <a href="{{ $link['url'] }}" target="_blank"
                                               class="btn btn-outline-danger w-100 btn-sm mb-2">
                                                <i class="{{ $link['icon'] ?? 'fab fa-youtube' }} me-1"></i>
                                                {{ $link['label'] }}
                                            </a>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Section Tubi (si disponible) -->
                        @if(isset($has_free_links) && $has_free_links)
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="streaming-platform-card p-3 rounded" style="background: rgba(40, 167, 69, 0.1); border: 1px solid rgba(40, 167, 69, 0.3);">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center">
                                            <div class="platform-icon me-2" style="color: #FF6B6B;">
                                                <i class="fab fa-tubi fa-lg"></i>
                                            </div>
                                            <strong style="color: #FF6B6B;">Tubi</strong>
                                        </div>
                                        <span class="badge bg-warning text-dark">États-Unis seulement</span>
                                    </div>

                                    <p class="text-muted small mb-3">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Service disponible uniquement aux États-Unis.
                                        Utilisez un VPN pour y accéder.
                                    </p>

                                    @foreach($free_links as $link)
                                    <a href="{{ $link->url }}" target="_blank"
                                       class="btn btn-outline-success w-100 mb-2">
                                        <i class="fab fa-tubi me-2"></i>
                                        Lien Tubi (avec VPN)
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif

                    <div class="d-flex align-items-center mb-4">
                        <div class="rating-circle me-3">
                            {{ number_format(($movie->vote_average ?? $movie['vote_average'] ?? 0) * 10) }}%
                        </div>
                        <div>
                            <div>Note des utilisateurs</div>
                            <div>{{ number_format($movie->vote_count ?? $movie['vote_count'] ?? 0) }} votes</div>
                        </div>
                    </div>

                    <!-- Genres -->
                    <div class="mb-4">
                        @php
                            $genres = $movie->genres ?? $movie['genres'] ?? [];
                        @endphp

                        @if(is_array($genres) && count($genres) > 0)
                            @foreach($genres as $genre)
                                @if(is_array($genre))
                                    <span class="badge badge-genre">{{ $genre['name'] ?? '' }}</span>
                                @else
                                    <span class="badge badge-genre">{{ $genre }}</span>
                                @endif
                            @endforeach
                        @endif
                    </div>

                    <!-- Informations -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="movie-info-item">
                                <strong>Date de sortie:</strong><br>
                                @php
                                    $releaseDate = $movie->release_date ?? $movie['release_date'] ?? null;
                                @endphp
                                @if($releaseDate)
                                    {{ date('d/m/Y', strtotime($releaseDate)) }}
                                @else
                                    Date inconnue
                                @endif
                            </div>
                        </div>

                        @php
                            $runtime = $movie->runtime ?? $movie['runtime'] ?? 0;
                        @endphp
                        @if($runtime > 0)
                        <div class="col-md-4">
                            <div class="movie-info-item">
                                <strong>Durée:</strong><br>
                                {{ floor($runtime / 60) }}h {{ $runtime % 60 }}min
                            </div>
                        </div>
                        @endif

                        @php
                            $budget = $movie->budget ?? 0;
                        @endphp
                        @if($budget > 0)
                        <div class="col-md-4">
                            <div class="movie-info-item">
                                <strong>Budget:</strong><br>
                                ${{ number_format($budget) }}
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Synopsis -->
                    <div class="movie-overview mb-4">
                        <h4>Synopsis</h4>
                        <p>{{ $movie->overview ?? ($movie['overview'] ?? 'Aucun synopsis disponible.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="container">

        <!-- Distribution -->
        @php
            $cast = $movie->cast ?? $movie['cast'] ?? [];
        @endphp
        @if(!empty($cast))
        <div class="row mb-5">
            <div class="col-12">
                <h3 class="mb-4">Distribution principale</h3>
                <div class="row">
                    @foreach($cast as $actor)
                    <div class="col-6 col-md-3 col-lg-2">
                        <div class="cast-card">
                            @if(isset($actor['profile_path']) && $actor['profile_path'])
                                <img src="https://image.tmdb.org/t/p/w185{{ $actor['profile_path'] }}"
                                     alt="{{ $actor['name'] }}"
                                     class="cast-photo"
                                     onerror="this.src='https://via.placeholder.com/185x278?text=Photo'">
                            @else
                                <div class="cast-photo" style="background-color: #333; display: flex; align-items: center; justify-content: center;">
                                    <span>No Photo</span>
                                </div>
                            @endif
                            <div class="cast-name">{{ $actor['name'] ?? '' }}</div>
                            <div class="cast-character">{{ $actor['character'] ?? '' }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Suggestions/Films similaires -->
        @php
            $suggestions = $suggestions ?? ($movie->similar ?? $movie['similar'] ?? []);
        @endphp
        @if(!empty($suggestions))
        <div class="row">
            <div class="col-12">
                <h3 class="mb-4">Vous aimerez aussi</h3>
                <div class="row">
                    @foreach($suggestions as $suggestion)
                    <div class="col-6 col-md-3 col-lg-2 mb-4">
                        <a href="{{ route('movies.show', $suggestion['id'] ?? $suggestion->id ?? '#') }}"
                           style="text-decoration: none; color: inherit;">
                            <div class="similar-movie position-relative">
                                <img src="{{ $suggestion['poster_url'] ?? ($suggestion->poster_url ?? 'https://image.tmdb.org/t/p/w185' . ($suggestion['poster_path'] ?? '')) }}"
                                     alt="{{ $suggestion['title'] ?? $suggestion->title }}"
                                     class="similar-poster"
                                     onerror="this.src='https://via.placeholder.com/185x278?text=Poster'">

                                <!-- Badge si disponible -->
                                @if(isset($suggestion['has_video']) && $suggestion['has_video'])
                                    <div class="video-badge" style="top: 5px; right: 5px; font-size: 0.7rem; padding: 3px 6px;">
                                        <i class="fas fa-play"></i>
                                    </div>
                                @endif

                                <div style="padding: 10px;">
                                    <div style="font-weight: bold; font-size: 0.9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $suggestion['title'] ?? $suggestion->title }}
                                    </div>
                                    <div style="color: #999; font-size: 0.8rem;">
                                        @php
                                            $releaseDate = $suggestion['release_date'] ?? $suggestion->release_date ?? null;
                                        @endphp
                                        @if($releaseDate)
                                            {{ date('Y', strtotime($releaseDate)) }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Modal pour ajouter une vidéo -->
    @if(!($isTmdbId ?? true))
        @auth
            @if(auth()->user()->is_admin ?? false)
            <div class="modal fade" id="addVideoModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content bg-dark text-white">
                        <div class="modal-header">
                            <h5 class="modal-title">Ajouter une vidéo pour "{{ $movie->title }}"</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('movies.add-video', $movie->id) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="url" class="form-label">URL de la vidéo *</label>
                                    <input type="url" class="form-control bg-secondary border-dark text-white" id="url" name="url" required
                                           placeholder="https://example.com/video.mp4 ou https://youtube.com/watch?v=...">
                                </div>
                                <div class="mb-3">
                                    <label for="trailer_url" class="form-label">URL du trailer (optionnel)</label>
                                    <input type="url" class="form-control bg-secondary border-dark text-white" id="trailer_url" name="trailer_url"
                                           placeholder="https://youtube.com/watch?v=...">
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="duration" class="form-label">Durée (minutes) *</label>
                                        <input type="number" class="form-control bg-secondary border-dark text-white" id="duration" name="duration" required min="1" value="120">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="quality" class="form-label">Qualité *</label>
                                        <select class="form-select bg-secondary border-dark text-white" id="quality" name="quality" required>
                                            <option value="SD">SD</option>
                                            <option value="HD" selected>HD</option>
                                            <option value="Full HD">Full HD</option>
                                            <option value="4K">4K</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Ajouter la vidéo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        @endauth
    @endif

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 style="color: #e50914;">🎬 TOUNSIFLIX</h5>
                    <p class="text-muted small">Votre plateforme pour découvrir des films et séries.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('movies.youtube') }}" class="btn btn-danger btn-sm">
                        <i class="fab fa-youtube me-1"></i> Voir tous les films YouTube
                    </a>
                    <a href="{{ route('movies.index') }}" class="btn btn-outline-light btn-sm ms-2">
                        <i class="fas fa-home me-1"></i> Accueil
                    </a>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center text-muted small">
                &copy; {{ date('Y') }} Tounsiflix. Tous droits réservés.
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Gestion du modal
        document.addEventListener('DOMContentLoaded', function() {
            const addVideoModal = document.getElementById('addVideoModal');
            if (addVideoModal) {
                addVideoModal.addEventListener('shown.bs.modal', function () {
                    document.getElementById('url').focus();
                });
            }

            // Auto-dismiss alerts
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>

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
