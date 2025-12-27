<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} - Tounsiflix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #141414; color: white; }
        .youtube-badge { background: #FF0000; color: white; }
        .movie-card { transition: transform 0.3s; }
        .movie-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('movies.index') }}">
                <h3><i class="fab fa-youtube text-danger"></i> TOUNSIFLIX - Films sur YouTube</h3>
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            @foreach($movies as $movie)
            <div class="col-md-3 col-lg-2 mb-4">
                <div class="movie-card card bg-dark h-100">
                    <img src="{{ $movie->poster_url }}"
                         class="card-img-top"
                         alt="{{ $movie->title }}"
                         style="height: 250px; object-fit: cover;">

                    <div class="card-body">
                        <h6 class="card-title">{{ Str::limit($movie->title, 30) }}</h6>
                        <p class="card-text small text-muted">
                            {{ $movie->release_date ? date('Y', strtotime($movie->release_date)) : 'N/A' }}
                        </p>

                        @php
                            $youtubeLink = $youTubeService->getLinkForMovie($movie);
                        @endphp

                        <a href="{{ $youtubeLink['url'] }}" target="_blank"
                           class="btn btn-sm btn-danger w-100">
                            <i class="fab fa-youtube"></i>
                            @if($youtubeLink['type'] == 'direct')
                                Regarder
                            @else
                                Rechercher
                            @endif
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $movies->links() }}
        </div>
    </div>
</body>
</html>
