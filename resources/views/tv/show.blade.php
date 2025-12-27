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
        :root {
            --youtube-red: #FF0000;
            --freevee-blue: #00A8E1;
            --crackle-orange: #FF6B00;
            --tubi-pink: #FF6B6B;
            --tounsiflix-dark: #141414;
        }

        body {
            background-color: var(--tounsiflix-dark);
            color: #fff;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .navbar {
            background-color: rgba(20, 20, 20, 0.95) !important;
            border-bottom: 1px solid #333;
        }

        .movie-header {
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.9)),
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

        /* Section Streaming */
        .streaming-section {
            background: rgba(30, 30, 30, 0.7);
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .streaming-section h4 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e50914;
        }

        .platform-card {
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .platform-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        .platform-card.youtube {
            background: linear-gradient(135deg, rgba(255,0,0,0.1), rgba(255,0,0,0.05));
            border-color: rgba(255, 0, 0, 0.3);
        }

        .platform-card.freevee {
            background: linear-gradient(135deg, rgba(0,168,225,0.1), rgba(0,168,225,0.05));
            border-color: rgba(0, 168, 225, 0.3);
        }

        .platform-card.crackle {
            background: linear-gradient(135deg, rgba(255,107,0,0.1), rgba(255,107,0,0.05));
            border-color: rgba(255, 107, 0, 0.3);
        }

        .platform-card.tubi {
            background: linear-gradient(135deg, rgba(255,107,107,0.1), rgba(255,107,107,0.05));
            border-color: rgba(255, 107, 107, 0.3);
        }

        .platform-card:hover.youtube {
            box-shadow: 0 10px 20px rgba(255, 0, 0, 0.2);
            border-color: var(--youtube-red);
        }

        .platform-card:hover.freevee {
            box-shadow: 0 10px 20px rgba(0, 168, 225, 0.2);
            border-color: var(--freevee-blue);
        }

        .platform-card:hover.crackle {
            box-shadow: 0 10px 20px rgba(255, 107, 0, 0.2);
            border-color: var(--crackle-orange);
        }

        .platform-card:hover.tubi {
            box-shadow: 0 10px 20px rgba(255, 107, 107, 0.2);
            border-color: var(--tubi-pink);
        }

        .platform-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .platform-icon.youtube {
            color: var(--youtube-red);
        }

        .platform-icon.freevee {
            color: var(--freevee-blue);
        }

        .platform-icon.crackle {
            color: var(--crackle-orange);
        }

        .platform-icon.tubi {
            color: var(--tubi-pink);
        }

        .platform-name {
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .platform-name.youtube {
            color: var(--youtube-red);
        }

        .platform-name.freevee {
            color: var(--freevee-blue);
        }

        .platform-name.crackle {
            color: var(--crackle-orange);
        }

        .platform-name.tubi {
            color: var(--tubi-pink);
        }

        .platform-info {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.7);
            margin-bottom: 15px;
        }

        .platform-features {
            list-style: none;
            padding: 0;
            margin: 0 0 15px 0;
        }

        .platform-features li {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }

        .platform-features li i {
            margin-right: 8px;
            font-size: 0.8rem;
        }

        .platform-features li .fa-check {
            color: #28a745;
        }

        .platform-features li .fa-vpn {
            color: #6f42c1;
        }

        .platform-features li .fa-ad {
            color: #ffc107;
        }

        .btn-platform {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-platform:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .btn-platform.youtube {
            background: var(--youtube-red);
            color: white;
        }

        .btn-platform.freevee {
            background: var(--freevee-blue);
            color: white;
        }

        .btn-platform.crackle {
            background: var(--crackle-orange);
            color: white;
        }

        .btn-platform.tubi {
            background: var(--tubi-pink);
            color: white;
        }

        .btn-platform i {
            margin-right: 8px;
        }

        .region-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 0.7rem;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 600;
        }

        .region-badge.global {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .region-badge.usa {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .movie-title {
                font-size: 2rem;
            }

            .movie-poster-large {
                max-width: 250px;
                margin: 0 auto;
            }

            .platform-card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('movies.index') }}">
                <h2 class="mb-0" style="color: #e50914;">🎬 TOUNSIFLIX</h2>
            </a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('movies.index') }}">
                    <i class="fas fa-arrow-left me-1"></i> Accueil
                </a>
                <a class="nav-link" href="{{ route('movies.streaming') }}">
                    <i class="fas fa-film me-1"></i> Streaming
                </a>
            </div>
        </div>
    </nav>

    <!-- En-tête du film -->
    <div class="movie-header">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <img src="{{ $movie->poster_url ?? $movie['poster_url'] ?? '' }}"
                         alt="{{ $movie->title ?? $movie['title'] }}"
                         class="movie-poster-large"
                         onerror="this.src='https://via.placeholder.com/300x450?text=Image+non+disponible'">
                </div>
                <div class="col-md-8">
                    <h1 class="movie-title">{{ $movie->title ?? $movie['title'] }}</h1>

                    <!-- Boutons d'action -->
                    <div class="mb-4">
                        <!-- Boutons existants... -->
                    </div>

                    <!-- Note -->
                    <div class="d-flex align-items-center mb-4">
                        <div class="rating-circle me-3">
                            {{ number_format(($movie->vote_average ?? $movie['vote_average'] ?? 0) * 10) }}%
                        </div>
                        <div>
                            <div>Note des utilisateurs</div>
                            <div>{{ number_format($movie->vote_count ?? $movie['vote_count'] ?? 0) }} votes</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="container">
        <!-- Section Streaming -->
        <div class="streaming-section">
            <h4><i class="fas fa-play-circle me-2"></i>Regarder sur les plateformes</h4>

            <div class="row">
                <!-- YouTube -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="platform-card youtube position-relative">
                        <span class="region-badge global">
                            <i class="fas fa-globe"></i> Monde
                        </span>

                        <div class="platform-icon youtube">
                            <i class="fab fa-youtube"></i>
                        </div>

                        <div class="platform-name youtube">YouTube</div>
                        <div class="platform-info">La plus grande plateforme vidéo</div>

                        <ul class="platform-features">
                            <li><i class="fas fa-check"></i> Disponible partout</li>
                            <li><i class="fas fa-check"></i> Films gratuits</li>
                            <li><i class="fas fa-ad"></i> Avec publicités</li>
                        </ul>

                        @if(isset($youtube_link) && $has_youtube_link)
                            <a href="{{ $youtube_link['url'] }}" target="_blank" class="btn btn-platform youtube">
                                @if($youtube_link['type'] == 'direct')
                                    <i class="fas fa-play"></i> Regarder
                                @else
                                    <i class="fas fa-search"></i> Rechercher
                                @endif
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Amazon Freevee -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="platform-card freevee position-relative">
                        <span class="region-badge usa">
                            <i class="fas fa-flag-usa"></i> USA
                        </span>

                        <div class="platform-icon freevee">
                            <i class="fas fa-tv"></i>
                        </div>

                        <div class="platform-name freevee">Amazon Freevee</div>
                        <div class="platform-info">Service gratuit d'Amazon</div>

                        <ul class="platform-features">
                            <li><i class="fas fa-check"></i> Films gratuits</li>
                            <li><i class="fas fa-ad"></i> Publicités limitées</li>
                            <li><i class="fas fa-vpn"></i> VPN requis</li>
                        </ul>

                        @if(isset($freevee_link) && $has_freevee_link)
                            <a href="{{ $freevee_link['url'] }}" target="_blank" class="btn btn-platform freevee">
                                @if($freevee_link['type'] == 'direct')
                                    <i class="fas fa-play"></i> Regarder
                                @else
                                    <i class="fas fa-search"></i> Rechercher
                                @endif
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Crackle -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="platform-card crackle position-relative">
                        <span class="region-badge usa">
                            <i class="fas fa-flag-usa"></i> USA
                        </span>

                        <div class="platform-icon crackle">
                            <i class="fas fa-bolt"></i>
                        </div>

                        <div class="platform-name crackle">Crackle</div>
                        <div class="platform-info">Service Sony Pictures</div>

                        <ul class="platform-features">
                            <li><i class="fas fa-check"></i> Films Sony</li>
                            <li><i class="fas fa-ad"></i> Publicités</li>
                            <li><i class="fas fa-vpn"></i> VPN requis</li>
                        </ul>

                        @if(isset($crackle_link) && $has_crackle_link)
                            <a href="{{ $crackle_link['url'] }}" target="_blank" class="btn btn-platform crackle">
                                @if($crackle_link['type'] == 'direct')
                                    <i class="fas fa-play"></i> Regarder
                                @else
                                    <i class="fas fa-search"></i> Rechercher
                                @endif
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Tubi -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="platform-card tubi position-relative">
                        <span class="region-badge usa">
                            <i class="fas fa-flag-usa"></i> USA
                        </span>

                        <div class="platform-icon tubi">
                            <i class="fab fa-tubi"></i>
                        </div>

                        <div class="platform-name tubi">Tubi</div>
                        <div class="platform-info">La plus grande bibliothèque</div>

                        <ul class="platform-features">
                            <li><i class="fas fa-check"></i> 50 000+ titres</li>
                            <li><i class="fas fa-ad"></i> Publicités</li>
                            <li><i class="fas fa-vpn"></i> VPN requis</li>
                        </ul>

                        @if($has_tubi_link)
                            @foreach($free_links as $link)
                                @if($link->platform == 'tubi')
                                    <a href="{{ $link->url }}" target="_blank" class="btn btn-platform tubi">
                                        <i class="fab fa-tubi"></i> Regarder
                                    </a>
                                @endif
                            @endforeach
                        @else
                            <a href="https://tubitv.com" target="_blank" class="btn btn-platform tubi">
                                <i class="fab fa-tubi"></i> Visiter Tubi
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Note VPN -->
            <div class="alert alert-warning mt-4" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Note :</strong> Les services Freevee, Crackle et Tubi ne sont disponibles qu'aux États-Unis.
                Un VPN est nécessaire pour y accéder depuis d'autres pays.
            </div>
        </div>

        <!-- Reste du contenu (synopsis, cast, suggestions) -->
        <!-- ... ton code existant ... -->

    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
