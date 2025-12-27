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
            --tounsiflix-red: #e50914;
            --youtube-red: #FF0000;
            --freevee-blue: #00A8E1;
            --crackle-orange: #FF6B00;
            --tubi-pink: #FF6B6B;
            --pluto-purple: #7822FF;
            --vimeo-blue: #1ab7ea;
            --short-orange: #FF6B35;
            --telegram-blue: #0088cc;
            --tounsiflix-dark: #141414;
            --tounsiflix-gray: #2d2d2d;
        }

        body {
            background-color: var(--tounsiflix-dark);
            color: #fff;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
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

        .movie-header {
            background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.9)),
                        url('{{ $movie->backdrop_url ?? ($movie["backdrop_url"] ?? "") }}');
            background-size: cover;
            background-position: center;
            padding: 80px 0 40px;
            margin-bottom: 30px;
            position: relative;
        }

        .movie-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(transparent, #141414);
        }

        .movie-poster-large {
            width: 100%;
            max-width: 350px;
            border-radius: 10px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.7);
            transition: transform 0.3s ease;
        }

        .movie-poster-large:hover {
            transform: scale(1.02);
        }

        .movie-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
            line-height: 1.1;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }

        .original-title {
            color: rgba(255,255,255,0.7);
            font-size: 1.3rem;
            font-weight: 400;
            margin-bottom: 25px;
        }

        .movie-info-item {
            margin-bottom: 15px;
            font-size: 1rem;
        }

        .movie-info-item strong {
            color: rgba(255,255,255,0.9);
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .movie-overview {
            font-size: 1.1rem;
            line-height: 1.7;
            color: rgba(255,255,255,0.9);
            margin-top: 30px;
        }

        .movie-overview h4 {
            color: #fff;
            font-weight: 600;
            margin-bottom: 15px;
            border-left: 4px solid var(--tounsiflix-red);
            padding-left: 15px;
        }

        .rating-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #081c22;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 4px solid #21d07a;
            font-weight: bold;
            font-size: 1.4rem;
            position: relative;
            overflow: hidden;
        }

        .rating-circle::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 50%, #21d07a 50%);
            opacity: 0.1;
        }

        .rating-info {
            margin-left: 20px;
        }

        .rating-info div:first-child {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .rating-info div:last-child {
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
        }

        /* Boutons */
        .btn-tounsiflix {
            background-color: var(--tounsiflix-red);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-tounsiflix:hover {
            background-color: #f40612;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(229, 9, 20, 0.3);
        }

        .btn-add-library {
            background-color: rgba(255,255,255,0.1);
            color: white;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 12px 30px;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-add-library:hover {
            background-color: rgba(255,255,255,0.2);
            color: white;
            transform: translateY(-2px);
        }

        /* Section Plateformes Streaming */
        .streaming-section {
            margin: 40px 0;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--tounsiflix-red);
            display: inline-block;
        }

        .platforms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .platform-card {
            background: rgba(30, 30, 30, 0.8);
            border-radius: 12px;
            padding: 25px;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.5s ease-out;
            position: relative;
        }

        /* Styles pour chaque plateforme */
        .platform-card.youtube {
            border-color: rgba(255, 0, 0, 0.3);
            background: linear-gradient(135deg, rgba(255,0,0,0.1), rgba(255,0,0,0.05));
        }

        .platform-card.telegram {
            border-color: rgba(0, 136, 204, 0.3);
            background: linear-gradient(135deg, rgba(0,136,204,0.1), rgba(0,136,204,0.05));
        }

        .platform-card.freevee {
            border-color: rgba(0, 168, 225, 0.3);
            background: linear-gradient(135deg, rgba(0,168,225,0.1), rgba(0,168,225,0.05));
        }

        .platform-card.crackle {
            border-color: rgba(255, 107, 0, 0.3);
            background: linear-gradient(135deg, rgba(255,107,0,0.1), rgba(255,107,0,0.05));
        }

        .platform-card.tubi {
            border-color: rgba(255, 107, 107, 0.3);
            background: linear-gradient(135deg, rgba(255,107,107,0.1), rgba(255,107,107,0.05));
        }

        .platform-card.pluto_tv {
            border-color: rgba(120, 34, 255, 0.3);
            background: linear-gradient(135deg, rgba(120,34,255,0.1), rgba(120,34,255,0.05));
        }

        .platform-card.vimeo_staff_picks {
            border-color: rgba(26, 183, 234, 0.3);
            background: linear-gradient(135deg, rgba(26,183,234,0.1), rgba(26,183,234,0.05));
        }

        .platform-card.short_of_the_week {
            border-color: rgba(255, 107, 53, 0.3);
            background: linear-gradient(135deg, rgba(255,107,53,0.1), rgba(255,107,53,0.05));
        }

        .platform-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }

        .platform-card.youtube:hover {
            box-shadow: 0 15px 30px rgba(255, 0, 0, 0.2);
            border-color: var(--youtube-red);
        }

        .platform-card.telegram:hover {
            box-shadow: 0 15px 30px rgba(0, 136, 204, 0.2);
            border-color: var(--telegram-blue);
        }

        .platform-card.freevee:hover {
            box-shadow: 0 15px 30px rgba(0, 168, 225, 0.2);
            border-color: var(--freevee-blue);
        }

        .platform-card.crackle:hover {
            box-shadow: 0 15px 30px rgba(255, 107, 0, 0.2);
            border-color: var(--crackle-orange);
        }

        .platform-card.tubi:hover {
            box-shadow: 0 15px 30px rgba(255, 107, 107, 0.2);
            border-color: var(--tubi-pink);
        }

        .platform-card.pluto_tv:hover {
            box-shadow: 0 15px 30px rgba(120, 34, 255, 0.2);
            border-color: var(--pluto-purple);
        }

        .platform-card.vimeo_staff_picks:hover {
            box-shadow: 0 15px 30px rgba(26, 183, 234, 0.2);
            border-color: var(--vimeo-blue);
        }

        .platform-card.short_of_the_week:hover {
            box-shadow: 0 15px 30px rgba(255, 107, 53, 0.2);
            border-color: var(--short-orange);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .platform-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .platform-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.8rem;
        }

        .platform-icon.youtube {
            background: var(--youtube-red);
        }

        .platform-icon.telegram {
            background: var(--telegram-blue);
        }

        .platform-icon.freevee {
            background: var(--freevee-blue);
        }

        .platform-icon.crackle {
            background: var(--crackle-orange);
        }

        .platform-icon.tubi {
            background: var(--tubi-pink);
        }

        .platform-icon.pluto_tv {
            background: var(--pluto-purple);
        }

        .platform-icon.vimeo_staff_picks {
            background: var(--vimeo-blue);
        }

        .platform-icon.short_of_the_week {
            background: var(--short-orange);
        }

        .platform-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .platform-subtitle {
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .platform-features {
            list-style: none;
            padding: 0;
            margin: 0 0 25px 0;
        }

        .platform-features li {
            color: rgba(255,255,255,0.9);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
        }

        .platform-features li i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .platform-features li i.fa-check {
            color: #28a745;
        }

        .platform-features li i.fa-ad {
            color: #ffc107;
        }

        .platform-features li i.fa-globe {
            color: #17a2b8;
        }

        .platform-features li i.fa-vpn {
            color: #6f42c1;
        }

        .platform-features li i.fa-film {
            color: #6f42c1;
        }

        .platform-features li i.fa-clock {
            color: #17a2b8;
        }

        .platform-features li i.fa-award {
            color: #FFD700;
        }

        .btn-platform {
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.1rem;
            width: 100%;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            color: white;
        }

        .btn-platform.youtube {
            background: linear-gradient(135deg, var(--youtube-red), #CC0000);
        }

        .btn-platform.telegram {
            background: linear-gradient(135deg, var(--telegram-blue), #006699);
        }

        .btn-platform.freevee {
            background: linear-gradient(135deg, var(--freevee-blue), #0088B4);
        }

        .btn-platform.crackle {
            background: linear-gradient(135deg, var(--crackle-orange), #D95A00);
        }

        .btn-platform.tubi {
            background: linear-gradient(135deg, var(--tubi-pink), #FF4D4D);
        }

        .btn-platform.pluto_tv {
            background: linear-gradient(135deg, var(--pluto-purple), #5A1FC9);
        }

        .btn-platform.vimeo_staff_picks {
            background: linear-gradient(135deg, var(--vimeo-blue), #1493c4);
        }

        .btn-platform.short_of_the_week {
            background: linear-gradient(135deg, var(--short-orange), #E55A2B);
        }

        .btn-platform:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            color: white;
        }

        .btn-platform.youtube:hover {
            background: linear-gradient(135deg, #CC0000, #990000);
            box-shadow: 0 10px 20px rgba(255, 0, 0, 0.3);
        }

        .btn-platform.telegram:hover {
            background: linear-gradient(135deg, #006699, #004d73);
            box-shadow: 0 10px 20px rgba(0, 136, 204, 0.3);
        }

        .btn-platform.freevee:hover {
            background: linear-gradient(135deg, #0088B4, #006C91);
            box-shadow: 0 10px 20px rgba(0, 168, 225, 0.3);
        }

        .btn-platform.crackle:hover {
            background: linear-gradient(135deg, #D95A00, #B34700);
            box-shadow: 0 10px 20px rgba(255, 107, 0, 0.3);
        }

        .btn-platform.tubi:hover {
            background: linear-gradient(135deg, #FF4D4D, #FF3333);
            box-shadow: 0 10px 20px rgba(255, 107, 107, 0.3);
        }

        .btn-platform.pluto_tv:hover {
            background: linear-gradient(135deg, #5A1FC9, #4A1AA9);
            box-shadow: 0 10px 20px rgba(120, 34, 255, 0.3);
        }

        .btn-platform.vimeo_staff_picks:hover {
            background: linear-gradient(135deg, #1493c4, #107AA3);
            box-shadow: 0 10px 20px rgba(26, 183, 234, 0.3);
        }

        .btn-platform.short_of_the_week:hover {
            background: linear-gradient(135deg, #E55A2B, #C44A23);
            box-shadow: 0 10px 20px rgba(255, 107, 53, 0.3);
        }

        .platform-note {
            text-align: center;
            margin-top: 15px;
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
            font-style: italic;
        }

        .badge-region {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 0.7rem;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: 600;
        }

        .badge-region.global {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .badge-region.usa {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .badge-region.tunisia {
            background: rgba(0, 123, 255, 0.2);
            color: #007bff;
            border: 1px solid rgba(0, 123, 255, 0.3);
        }

        /* Badges spéciaux */
        .award-badge {
            display: inline-block;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #000;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.7rem;
            margin-left: 5px;
        }

        .duration-badge {
            display: inline-block;
            background: rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.8);
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.7rem;
            margin-left: 5px;
        }

        /* Genres */
        .badge-genre {
            background-color: rgba(255,255,255,0.1);
            color: #fff;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 500;
            margin-right: 10px;
            margin-bottom: 10px;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
        }

        .badge-genre:hover {
            background-color: rgba(229, 9, 20, 0.2);
            border-color: var(--tounsiflix-red);
            transform: translateY(-2px);
        }

        /* Footer */
        .footer {
            background-color: #000;
            padding: 40px 0 20px;
            margin-top: 80px;
            border-top: 1px solid #333;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .movie-header {
                padding: 40px 0 30px;
            }

            .movie-title {
                font-size: 2rem;
                margin-top: 20px;
            }

            .movie-poster-large {
                max-width: 250px;
                margin: 0 auto;
                display: block;
            }

            .rating-circle {
                width: 60px;
                height: 60px;
                font-size: 1rem;
            }

            .platforms-grid {
                grid-template-columns: 1fr;
            }

            .platform-card {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .movie-title {
                font-size: 1.8rem;
            }

            .btn-tounsiflix, .btn-add-library {
                width: 100%;
                margin-bottom: 10px;
            }

            .section-title {
                font-size: 1.5rem;
            }
        }

        /* Animation */
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Cast & Similar Movies */
        .cast-card {
            background: linear-gradient(135deg, rgba(40,40,40,0.8), rgba(30,30,30,0.9));
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }

        .cast-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        .cast-photo {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .cast-info {
            padding: 15px;
        }

        .cast-name {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .cast-character {
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
            font-style: italic;
        }

        .similar-movie {
            background: linear-gradient(135deg, rgba(40,40,40,0.8), rgba(30,30,30,0.9));
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }

        .similar-movie:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(229, 9, 20, 0.2);
            border: 1px solid rgba(229, 9, 20, 0.3);
        }

        .similar-poster {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .similar-info {
            padding: 15px;
        }

        .similar-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .similar-year {
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
        }

        /* Badges qualité */
        .quality-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: bold;
            margin-left: 5px;
        }

        .quality-4k {
            background: linear-gradient(135deg, #FF6B00, #FF0000);
            color: white;
        }

        .quality-1080p {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .quality-720p {
            background: linear-gradient(135deg, #17a2b8, #0dcaf0);
            color: white;
        }

        .quality-hd {
            background: linear-gradient(135deg, #6f42c1, #d63384);
            color: white;
        }

        /* Badges source */
        .source-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.6rem;
            background: rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.8);
            margin-left: 3px;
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
                    <i class="fas fa-arrow-left me-1"></i> Retour aux films
                </a>
                <a class="nav-link" href="{{ route('movies.youtube') }}">
                    <i class="fab fa-youtube text-danger me-1"></i> Films YouTube
                </a>
                <a class="nav-link" href="{{ route('movies.tunisia') }}">
                    <i class="fas fa-globe-africa text-info me-1"></i> Tunisie
                </a>
                <a class="nav-link" href="{{ route('telegram.search') }}">
                    <i class="fab fa-telegram text-info me-1"></i> Recherche Telegram
                </a>
            </div>
        </div>
    </nav>

    <!-- En-tête du film -->
    <div class="movie-header">
        <div class="container">
            <div class="row align-items-center">
                <!-- Poster -->
                <div class="col-lg-4 col-md-5 mb-4 mb-md-0">
                    <img src="{{ $movie->poster_url ?? $movie['poster_url'] ?? '' }}"
                         alt="{{ $movie->title ?? $movie['title'] }}"
                         class="movie-poster-large fade-in"
                         onerror="this.src='https://via.placeholder.com/350x525/2d2d2d/ffffff?text=Image+non+disponible'">
                </div>

                <!-- Informations -->
                <div class="col-lg-8 col-md-7">
                    <!-- Titre -->
                    <h1 class="movie-title fade-in">{{ $movie->title ?? $movie['title'] }}</h1>

                    <!-- Titre original -->
                    @if(isset($movie->original_title) && $movie->original_title != $movie->title)
                        <div class="original-title fade-in">
                            {{ $movie->original_title ?? $movie['original_title'] ?? '' }}
                        </div>
                    @endif

                    <!-- Boutons d'action -->
                    <div class="d-flex flex-wrap gap-3 mb-4 fade-in">
                        @if(isset($movie->hasVideo) && $movie->hasVideo)
                            <a href="{{ route('movies.play', $movie->id) }}" class="btn btn-tounsiflix">
                                <i class="fas fa-play me-2"></i> Regarder maintenant
                            </a>
                        @elseif(!($isTmdbId ?? false))
                            @auth
                                @if(auth()->user()->is_admin ?? false)
                                    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#addVideoModal">
                                        <i class="fas fa-plus me-2"></i> Ajouter une vidéo
                                    </button>
                                @endif
                            @endauth
                        @endif

                        @if($isTmdbId ?? true)
                            @auth
                                <form action="{{ route('movies.add_to_library', $movie->tmdb_id ?? $movie['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-add-library">
                                        <i class="fas fa-plus me-2"></i> Ajouter à ma bibliothèque
                                    </button>
                                </form>
                            @endauth
                        @endif
                    </div>

                    <!-- Note -->
                    <div class="d-flex align-items-center mb-4 fade-in">
                        <div class="rating-circle">
                            {{ number_format(($movie->vote_average ?? $movie['vote_average'] ?? 0) * 10) }}%
                        </div>
                        <div class="rating-info">
                            <div>Note des utilisateurs</div>
                            <div>{{ number_format($movie->vote_count ?? $movie['vote_count'] ?? 0) }} votes</div>
                        </div>
                    </div>

                    <!-- Informations détaillées -->
                    <div class="row mb-4 fade-in">
                        @php
                            $releaseDate = $movie->release_date ?? $movie['release_date'] ?? null;
                            $runtime = $movie->runtime ?? $movie['runtime'] ?? 0;
                            $budget = $movie->budget ?? 0;
                        @endphp

                        @if($releaseDate)
                        <div class="col-md-4 mb-3">
                            <div class="movie-info-item">
                                <strong>Date de sortie</strong>
                                {{ date('d/m/Y', strtotime($releaseDate)) }}
                            </div>
                        </div>
                        @endif

                        @if($runtime > 0)
                        <div class="col-md-4 mb-3">
                            <div class="movie-info-item">
                                <strong>Durée</strong>
                                {{ floor($runtime / 60) }}h {{ $runtime % 60 }}min
                            </div>
                        </div>
                        @endif

                        @if($budget > 0)
                        <div class="col-md-4 mb-3">
                            <div class="movie-info-item">
                                <strong>Budget</strong>
                                ${{ number_format($budget) }}
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Genres - SECTION CORRIGÉE -->
                    @php
                        $genres = $movie->genres ?? $movie['genres'] ?? [];

                        // Convertir en tableau si c'est une chaîne (JSON)
                        if (is_string($genres)) {
                            $genres = json_decode($genres, true) ?: [$genres];
                        }

                        // S'assurer que c'est toujours un tableau
                        $genres = (array) $genres;
                    @endphp

                    @if(count($genres) > 0)
                    <div class="mb-4 fade-in">
                        @foreach($genres as $genre)
                            <span class="badge badge-genre">
                                {{ is_array($genre) ? ($genre['name'] ?? $genre['id'] ?? '') : $genre }}
                            </span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="container">
        <!-- Synopsis -->
        <div class="row mb-5 fade-in">
            <div class="col-12">
                <div class="movie-overview">
                    <h4>Synopsis</h4>
                    <p>{{ $movie->overview ?? ($movie['overview'] ?? 'Aucun synopsis disponible.') }}</p>
                </div>
            </div>
        </div>

        {{-- SECTION PLATEFORMES STREAMING --}}
        <div class="streaming-section fade-in">
            <h3 class="section-title">
                <i class="fas fa-play-circle me-2"></i>Regarder sur les plateformes
            </h3>

            <div class="platforms-grid">
                <!-- YouTube -->
                <div class="platform-card youtube">
                    <span class="badge-region global">
                        <i class="fas fa-globe me-1"></i> Monde entier
                    </span>

                    <div class="platform-header">
                        <div class="platform-icon youtube">
                            <i class="fab fa-youtube"></i>
                        </div>
                        <div>
                            <h3 class="platform-title">YouTube</h3>
                            <div class="platform-subtitle">La plus grande plateforme vidéo</div>
                        </div>
                    </div>

                    <ul class="platform-features">
                        <li><i class="fas fa-check"></i> Disponible dans toutes les régions</li>
                        <li><i class="fas fa-check"></i> Des milliers de films gratuits</li>
                        <li><i class="fas fa-ad"></i> Avec publicités</li>
                        <li><i class="fas fa-search"></i> Recherche optimisée</li>
                    </ul>

                    @if(isset($youtube_link))
                        @if($youtube_link['type'] == 'direct')
                            <a href="{{ $youtube_link['url'] }}" target="_blank" class="btn-platform youtube">
                                <i class="fas fa-play me-2"></i> Regarder maintenant
                            </a>
                            <p class="platform-note">Lien direct vers le film</p>
                        @else
                            <a href="{{ $youtube_link['url'] }}" target="_blank" class="btn-platform youtube">
                                <i class="fas fa-search me-2"></i> Rechercher sur YouTube
                            </a>
                            <p class="platform-note">Recherche de "{{ $movie->title }}"</p>
                        @endif
                    @else
                        <a href="https://www.youtube.com/results?search_query={{ urlencode($movie->title . ' full movie free') }}"
                           target="_blank" class="btn-platform youtube">
                            <i class="fas fa-search me-2"></i> Rechercher sur YouTube
                        </a>
                    @endif
                </div>

                <!-- TELEGRAM - NOUVELLE SECTION -->
                @php
                    $telegramService = app(\App\Services\TelegramFilmBotService::class);
                    $telegramLinks = $movie->getTelegramLinks ?? [];
                    $hasTelegramLinks = !empty($telegramLinks);
                    $bestTelegramLink = $movie->getBestTelegramLink ?? null;
                @endphp

                <div class="platform-card telegram">
                    <span class="badge-region global">
                        <i class="fas fa-globe me-1"></i> Monde entier
                    </span>

                    <div class="platform-header">
                        <div class="platform-icon telegram">
                            <i class="fab fa-telegram"></i>
                        </div>
                        <div>
                            <h3 class="platform-title">Telegram</h3>
                            <div class="platform-subtitle">Canaux de films gratuits</div>
                        </div>
                    </div>

                    <ul class="platform-features">
                        <li><i class="fas fa-check"></i> Disponible partout dans le monde</li>
                        <li><i class="fas fa-check"></i> Qualité HD/4K</li>
                        <li><i class="fas fa-download"></i> Téléchargement direct</li>
                        <li><i class="fas fa-bolt"></i> Pas besoin de VPN</li>
                    </ul>

                    @if($hasTelegramLinks && $bestTelegramLink)
                        <a href="{{ $bestTelegramLink['link'] ?? '#' }}"
                           target="_blank"
                           class="btn-platform telegram"
                           onclick="trackTelegramClick('{{ $movie->title }}', 'direct')">
                            <i class="fab fa-telegram me-2"></i>
                            @if($bestTelegramLink['quality'] ?? false)
                                Regarder en {{ $bestTelegramLink['quality'] }}
                            @else
                                Regarder sur Telegram
                            @endif
                        </a>

                        <!-- Autres liens -->
                        @if(count($telegramLinks) > 1)
                            <div class="mt-3">
                                <p class="mb-2 text-muted small">
                                    <i class="fas fa-link me-1"></i> Autres sources :
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach(array_slice($telegramLinks, 1, 3) as $link)
                                        <a href="{{ $link['link'] ?? '#' }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-light"
                                           onclick="trackTelegramClick('{{ $movie->title }}', '{{ $link['channel_name'] ?? 'channel' }}')">
                                            <i class="fas fa-external-link-alt me-1"></i>
                                            {{ $link['channel_name'] ?? 'Source' }}
                                            @if($link['quality'] ?? false)
                                                <span class="quality-badge quality-{{ strtolower($link['quality']) }}">
                                                    {{ $link['quality'] }}
                                                </span>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <p class="platform-note mt-3">
                            <i class="fas fa-info-circle me-1"></i>
                            {{ count($telegramLinks) }} source(s) trouvée(s) sur Telegram
                        </p>
                    @else
                        <!-- Bot de recherche -->
                        <div class="text-center">
                            @php
                                $botLink = $telegramService->generateBotLinkForMovie($movie->title) ??
                                          "https://t.me/tounsffix_bot?start=search_" . urlencode($movie->title);
                            @endphp
                            <a href="{{ $botLink }}"
                               target="_blank"
                               class="btn-platform telegram"
                               onclick="trackTelegramClick('{{ $movie->title }}', 'bot')">
                                <i class="fas fa-robot me-2"></i> Chercher avec le Bot
                            </a>
                            <p class="platform-note mt-2">
                                Notre bot va rechercher ce film dans +50 canaux Telegram
                            </p>
                        </div>
                    @endif

                    <!-- Canaux populaires -->
                    @if(method_exists($movie, 'getTelegramChannels'))
                        @php $channels = $movie->getTelegramChannels() ?? []; @endphp
                        @if(!empty($channels))
                            <div class="mt-3">
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-broadcast-tower me-1"></i>
                                    Canaux vérifiés :
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($channels as $channel)
                                        <span class="badge bg-dark">{{ $channel }}</span>
                                    @endforeach
                                    <span class="badge bg-secondary">+50 canaux</span>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- Freevee -->
                <div class="platform-card freevee">
                    <span class="badge-region usa">
                        <i class="fas fa-flag-usa me-1"></i> États-Unis
                    </span>

                    <div class="platform-header">
                        <div class="platform-icon freevee">
                            <i class="fas fa-tv"></i>
                        </div>
                        <div>
                            <h3 class="platform-title">Amazon Freevee</h3>
                            <div class="platform-subtitle">Service d'Amazon Prime</div>
                        </div>
                    </div>

                    <ul class="platform-features">
                        <li><i class="fas fa-check"></i> Films et séries gratuits</li>
                        <li><i class="fas fa-ad"></i> Publicités limitées</li>
                        <li><i class="fas fa-vpn"></i> VPN requis hors USA</li>
                        <li><i class="fas fa-award"></i> Qualité HD</li>
                    </ul>

                    @if(isset($freevee_link))
                        <a href="{{ $freevee_link['url'] }}" target="_blank" class="btn-platform freevee">
                            <i class="fas fa-play me-2"></i> Regarder sur Freevee
                        </a>
                        <p class="platform-note">Service Amazon</p>
                    @else
                        <a href="https://www.amazon.com/gp/video/storefront/?contentType=movie&contentId=free&searchTerm={{ urlencode($movie->title) }}"
                           target="_blank" class="btn-platform freevee">
                            <i class="fas fa-search me-2"></i> Rechercher sur Freevee
                        </a>
                        <p class="platform-note">VPN requis hors États-Unis</p>
                    @endif
                </div>

                <!-- Crackle -->
                <div class="platform-card crackle">
                    <span class="badge-region usa">
                        <i class="fas fa-flag-usa me-1"></i> États-Unis
                    </span>

                    <div class="platform-header">
                        <div class="platform-icon crackle">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div>
                            <h3 class="platform-title">Crackle</h3>
                            <div class="platform-subtitle">Service Sony Pictures</div>
                        </div>
                    </div>

                    <ul class="platform-features">
                        <li><i class="fas fa-check"></i> Films Sony gratuits</li>
                        <li><i class="fas fa-ad"></i> Publicités</li>
                        <li><i class="fas fa-vpn"></i> VPN requis hors USA</li>
                        <li><i class="fas fa-film"></i> Films cultes</li>
                    </ul>

                    @if(isset($crackle_link))
                        <a href="{{ $crackle_link['url'] }}" target="_blank" class="btn-platform crackle">
                            <i class="fas fa-play me-2"></i> Regarder sur Crackle
                        </a>
                        <p class="platform-note">Service Sony Pictures</p>
                    @else
                        <a href="https://www.crackle.com/search?q={{ urlencode($movie->title) }}"
                           target="_blank" class="btn-platform crackle">
                            <i class="fas fa-search me-2"></i> Rechercher sur Crackle
                        </a>
                        <p class="platform-note">VPN requis hors États-Unis</p>
                    @endif
                </div>

                <!-- Pluto TV -->
                <div class="platform-card pluto_tv">
                    <span class="badge-region tunisia">
                        <i class="fas fa-globe-africa me-1"></i> Tunisie
                    </span>

                    <div class="platform-header">
                        <div class="platform-icon pluto_tv">
                            <i class="fas fa-satellite-dish"></i>
                        </div>
                        <div>
                            <h3 class="platform-title">Pluto TV</h3>
                            <div class="platform-subtitle">TV gratuite en streaming</div>
                        </div>
                    </div>

                    <ul class="platform-features">
                        <li><i class="fas fa-check"></i> Disponible en Tunisie</li>
                        <li><i class="fas fa-check"></i> Films et chaînes live</li>
                        <li><i class="fas fa-ad"></i> Publicités</li>
                        @if(isset($pluto_tv_link) && isset($pluto_tv_link['category']))
                            <li><i class="fas fa-tag"></i> {{ $pluto_tv_link['category'] }}</li>
                        @endif
                    </ul>

                    @if(isset($pluto_tv_link) && isset($has_pluto_tv_link) && $has_pluto_tv_link)
                        <a href="{{ $pluto_tv_link['url'] }}" target="_blank" class="btn-platform pluto_tv">
                            @if(isset($pluto_tv_link['type']) && $pluto_tv_link['type'] == 'direct')
                                <i class="fas fa-play me-2"></i> Regarder
                            @else
                                <i class="fas fa-search me-2"></i> Rechercher
                            @endif
                        </a>
                        @if(isset($pluto_tv_link['type']))
                            <p class="platform-note">
                                @if($pluto_tv_link['type'] == 'direct')
                                    Lien direct
                                @else
                                    Recherche sur Pluto TV
                                @endif
                            </p>
                        @endif
                    @else
                        <a href="https://pluto.tv/en/search?q={{ urlencode($movie->title) }}"
                           target="_blank" class="btn-platform pluto_tv">
                            <i class="fas fa-search me-2"></i> Rechercher sur Pluto TV
                        </a>
                        <p class="platform-note">Disponible en Tunisie</p>
                    @endif
                </div>

                <!-- Vimeo Staff Picks -->
                <div class="platform-card vimeo_staff_picks">
                    <span class="badge-region tunisia">
                        <i class="fas fa-globe-africa me-1"></i> Tunisie
                    </span>

                    <div class="platform-header">
                        <div class="platform-icon vimeo_staff_picks">
                            <i class="fab fa-vimeo-v"></i>
                        </div>
                        <div>
                            <h3 class="platform-title">Vimeo Staff Picks</h3>
                            <div class="platform-subtitle">Courts-métrages de qualité</div>
                        </div>
                    </div>

                    <ul class="platform-features">
                        <li><i class="fas fa-check"></i> Disponible en Tunisie</li>
                        <li><i class="fas fa-check"></i> Qualité 4K</li>
                        <li><i class="fas fa-film"></i> Courts-métrages</li>
                        @if(isset($vimeo_link) && isset($vimeo_link['duration']))
                            <li><i class="fas fa-clock"></i> {{ $vimeo_link['duration'] }}</li>
                        @endif
                    </ul>

                    @if(isset($vimeo_link) && isset($has_vimeo_link) && $has_vimeo_link)
                        <a href="{{ $vimeo_link['url'] }}" target="_blank" class="btn-platform vimeo_staff_picks">
                            @if(isset($vimeo_link['type']) && $vimeo_link['type'] == 'direct')
                                <i class="fas fa-play me-2"></i> Regarder
                            @else
                                <i class="fas fa-search me-2"></i> Rechercher
                            @endif
                        </a>
                        @if(isset($vimeo_link['type']))
                            <p class="platform-note">
                                @if($vimeo_link['type'] == 'direct')
                                    Lien direct
                                @else
                                    Recherche sur Vimeo
                                @endif
                            </p>
                        @endif
                    @else
                        <a href="https://vimeo.com/search?q={{ urlencode($movie->title . ' short film') }}"
                           target="_blank" class="btn-platform vimeo_staff_picks">
                            <i class="fas fa-search me-2"></i> Rechercher sur Vimeo
                        </a>
                        <p class="platform-note">Courts-métrages de qualité</p>
                    @endif
                </div>

                <!-- Short of the Week -->
                <div class="platform-card short_of_the_week">
                    <span class="badge-region tunisia">
                        <i class="fas fa-globe-africa me-1"></i> Tunisie
                    </span>

                    <div class="platform-header">
                        <div class="platform-icon short_of_the_week">
                            <i class="fas fa-star"></i>
                        </div>
                        <div>
                            <h3 class="platform-title">Short of the Week</h3>
                            <div class="platform-subtitle">Meilleurs courts-métrages</div>
                        </div>
                    </div>

                    <ul class="platform-features">
                        <li><i class="fas fa-check"></i> Disponible en Tunisie</li>
                        <li><i class="fas fa-award"></i> Films primés</li>
                        <li><i class="fas fa-film"></i> Courts-métrages</li>
                        @if(isset($short_of_the_week_link) && isset($short_of_the_week_link['awards']) && !empty($short_of_the_week_link['awards']))
                            <li>
                                <i class="fas fa-trophy"></i>
                                @foreach($short_of_the_week_link['awards'] as $award)
                                    <span class="award-badge">{{ $award }}</span>
                                @endforeach
                            </li>
                        @endif
                    </ul>

                    @if(isset($short_of_the_week_link) && isset($has_short_of_the_week_link) && $has_short_of_the_week_link)
                        <a href="{{ $short_of_the_week_link['url'] }}" target="_blank" class="btn-platform short_of_the_week">
                            @if(isset($short_of_the_week_link['type']) && $short_of_the_week_link['type'] == 'direct')
                                <i class="fas fa-play me-2"></i> Regarder
                            @else
                                <i class="fas fa-search me-2"></i> Rechercher
                            @endif
                        </a>
                        @if(isset($short_of_the_week_link['type']))
                            <p class="platform-note">
                                @if($short_of_the_week_link['type'] == 'direct')
                                    Lien direct
                                @else
                                    Recherche sur Short of the Week
                                @endif
                            </p>
                        @endif
                    @else
                        <a href="https://www.shortoftheweek.com/search/?q={{ urlencode($movie->title) }}"
                           target="_blank" class="btn-platform short_of_the_week">
                            <i class="fas fa-search me-2"></i> Rechercher
                        </a>
                        <p class="platform-note">Meilleurs courts-métrages</p>
                    @endif
                </div>

                <!-- Tubi -->
                <div class="platform-card tubi">
                    <span class="badge-region usa">
                        <i class="fas fa-flag-usa me-1"></i> États-Unis
                    </span>

                    <div class="platform-header">
                        <div class="platform-icon tubi">
                            <i class="fab fa-tubi"></i>
                        </div>
                        <div>
                            <h3 class="platform-title">Tubi</h3>
                            <div class="platform-subtitle">La plus grande bibliothèque gratuite</div>
                        </div>
                    </div>

                    <ul class="platform-features">
                        <li><i class="fas fa-check"></i> 50 000+ titres gratuits</li>
                        <li><i class="fas fa-ad"></i> Publicités</li>
                        <li><i class="fas fa-vpn"></i> VPN requis hors USA</li>
                        <li><i class="fas fa-trophy"></i> Films populaires</li>
                    </ul>

                    @if(isset($has_free_links) && $has_free_links)
                        @foreach($free_links as $link)
                            @if($link->platform == 'tubi')
                                <a href="{{ $link->url }}" target="_blank" class="btn-platform tubi">
                                    <i class="fab fa-tubi me-2"></i> Regarder sur Tubi
                                </a>
                            @endif
                        @endforeach
                    @else
                        <a href="https://tubitv.com/search?query={{ urlencode($movie->title) }}"
                           target="_blank" class="btn-platform tubi">
                            <i class="fab fa-tubi me-2"></i> Rechercher sur Tubi
                        </a>
                    @endif
                    <p class="platform-note">VPN requis hors États-Unis</p>
                </div>
            </div>

            <!-- Note VPN -->
            <div class="alert alert-warning mt-4" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Note :</strong>
                YouTube, Telegram, Pluto TV, Vimeo et Short of the Week sont disponibles en Tunisie sans VPN.
                Freevee, Crackle et Tubi nécessitent un VPN pour y accéder depuis la Tunisie.
            </div>
        </div>

        <!-- Distribution -->
        @php
            $cast = $movie->cast ?? $movie['cast'] ?? [];
        @endphp
        @if(!empty($cast))
        <div class="row mb-5 fade-in">
            <div class="col-12">
                <h3 class="section-title">Distribution principale</h3>
                <div class="row">
                    @foreach(array_slice($cast, 0, 12) as $actor)
                    <div class="col-6 col-md-3 col-lg-2 mb-4">
                        <div class="cast-card">
                            @if(isset($actor['profile_path']) && $actor['profile_path'])
                                <img src="https://image.tmdb.org/t/p/w185{{ $actor['profile_path'] }}"
                                     alt="{{ $actor['name'] }}"
                                     class="cast-photo"
                                     onerror="this.src='https://via.placeholder.com/185x278/333/fff?text=Photo'">
                            @else
                                <div class="cast-photo d-flex align-items-center justify-content-center"
                                     style="background-color: #333;">
                                    <i class="fas fa-user fa-3x text-secondary"></i>
                                </div>
                            @endif
                            <div class="cast-info">
                                <div class="cast-name">{{ $actor['name'] ?? '' }}</div>
                                <div class="cast-character">{{ $actor['character'] ?? '' }}</div>
                            </div>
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
        <div class="row fade-in">
            <div class="col-12">
                <h3 class="section-title">Vous aimerez aussi</h3>
                <div class="row">
                    @foreach(array_slice($suggestions, 0, 6) as $suggestion)
                    <div class="col-6 col-md-4 col-lg-2 mb-4">
                        <a href="{{ route('movies.show', $suggestion['id'] ?? $suggestion->id ?? '#') }}"
                           style="text-decoration: none; color: inherit;">
                            <div class="similar-movie">
                                <img src="{{ $suggestion['poster_url'] ?? ($suggestion->poster_url ?? 'https://image.tmdb.org/t/p/w185' . ($suggestion['poster_path'] ?? '')) }}"
                                     alt="{{ $suggestion['title'] ?? $suggestion->title }}"
                                     class="similar-poster"
                                     onerror="this.src='https://via.placeholder.com/185x278/333/fff?text=Poster'">

                                <div class="similar-info">
                                    <div class="similar-title">{{ $suggestion['title'] ?? $suggestion->title }}</div>
                                    <div class="similar-year">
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
                        <div class="modal-header border-secondary">
                            <h5 class="modal-title">Ajouter une vidéo pour "{{ $movie->title }}"</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('movies.add-video', $movie->id) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="url" class="form-label">URL de la vidéo *</label>
                                    <input type="url" class="form-control bg-dark text-white border-secondary" id="url" name="url" required
                                           placeholder="https://example.com/video.mp4 ou https://youtube.com/watch?v=...">
                                </div>
                                <div class="mb-3">
                                    <label for="trailer_url" class="form-label">URL du trailer (optionnel)</label>
                                    <input type="url" class="form-control bg-dark text-white border-secondary" id="trailer_url" name="trailer_url"
                                           placeholder="https://youtube.com/watch?v=...">
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="duration" class="form-label">Durée (minutes) *</label>
                                        <input type="number" class="form-control bg-dark text-white border-secondary" id="duration" name="duration" required min="1" value="120">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="quality" class="form-label">Qualité *</label>
                                        <select class="form-select bg-dark text-white border-secondary" id="quality" name="quality" required>
                                            <option value="SD">SD</option>
                                            <option value="HD" selected>HD</option>
                                            <option value="Full HD">Full HD</option>
                                            <option value="4K">4K</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-secondary">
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
                    <h5 style="color: #e50914; font-weight: 700;">
                        <i class="fas fa-film me-2"></i> TOUNSIFLIX
                    </h5>
                    <p class="text-muted small">
                        Votre plateforme pour découvrir et regarder des films gratuitement sur 8 plateformes différentes.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('movies.tunisia') }}" class="btn btn-info mb-2">
                        <i class="fas fa-globe-africa me-1"></i> Plateformes Tunisie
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
                        <i class="fab fa-telegram text-info me-1"></i> Telegram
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
            // Gestion du modal
            const addVideoModal = document.getElementById('addVideoModal');
            if (addVideoModal) {
                addVideoModal.addEventListener('shown.bs.modal', function () {
                    document.getElementById('url').focus();
                });
            }

            // Messages flash
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(() => {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                }, 5000);
            });

            // Animation au scroll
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

            // Observer les éléments
            document.querySelectorAll('.platform-card').forEach(el => {
                observer.observe(el);
            });

    });

// Tracking des clics Telegram
window.trackTelegramClick = function(movieTitle, source) {
    // Récupérer l'ID du film avec json_encode()
    const movieId = <?php echo json_encode($movie->id ?? 0); ?>;

    return fetch('/api/telegram-click', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            movie_id: movieId,
            movie_title: movieTitle,
            source: source,
            timestamp: new Date().toISOString()
        })
    }).catch(error => {
        console.log('Tracking error:', error);
    });
};
    // Envoyer l'événement à votre backend
    return fetch('/api/telegram-click', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            movie_id: movieId,
            movie_title: movieTitle,
            source: source,
            timestamp: new Date().toISOString()
        })
    }).catch(error => {
        console.log('Tracking error:', error);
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
