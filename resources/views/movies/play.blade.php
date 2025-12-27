@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <!-- Lecteur vidéo -->
    <div class="video-container">
        @if($movie->video)
            <div class="video-wrapper">
                @if(str_contains($movie->video->url, 'youtube.com') || str_contains($movie->video->url, 'youtu.be'))
                    <!-- YouTube Embed -->
                    <iframe
                        src="{{ $movie->video->embed_url }}?autoplay=1&rel=0&modestbranding=1"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        class="w-100"
                        style="height: 70vh;"
                    ></iframe>
                @elseif(str_contains($movie->video->url, 'vimeo.com'))
                    <!-- Vimeo Embed -->
                    <iframe
                        src="{{ $movie->video->embed_url }}?autoplay=1&title=0&byline=0&portrait=0"
                        frameborder="0"
                        allow="autoplay; fullscreen; picture-in-picture"
                        allowfullscreen
                        class="w-100"
                        style="height: 70vh;"
                    ></iframe>
                @else
                    <!-- Video HTML5 Player -->
                    <video
                        id="moviePlayer"
                        controls
                        autoplay
                        class="w-100"
                        style="height: 70vh; background: #000;"
                        poster="{{ $movie->poster_url }}"
                    >
                        <source src="{{ $movie->video->url }}" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture de vidéos HTML5.
                    </video>
                @endif
            </div>

            <!-- Contrôles d'information -->
            <div class="video-info bg-dark text-white p-4">
                <div class="container">
                    <h1 class="h3 mb-2">{{ $movie->title }}</h1>
                    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                        <span class="badge bg-primary">{{ $movie->video->quality }}</span>
                        <span class="text-muted">{{ $movie->formatted_duration }}</span>
                        <span class="text-muted">{{ $movie->release_date->format('Y') }}</span>
                        <span class="text-warning">⭐ {{ number_format($movie->vote_average, 1) }}</span>
                        @if($movie->video->views_count > 0)
                            <span class="text-muted">👁️ {{ $movie->video->views_count }} vues</span>
                        @endif
                    </div>
                    <p class="mb-0">{{ Str::limit($movie->overview, 200) }}</p>
                </div>
            </div>
        @else
            <div class="alert alert-danger m-4">
                <h4>Vidéo non disponible</h4>
                <p>Cette vidéo n'est pas disponible pour le moment.</p>
                <a href="{{ route('movies.show', $movie->id) }}" class="btn btn-primary">
                    Retour aux détails du film
                </a>
            </div>
        @endif
    </div>

    <!-- Suggestions -->
    @if($suggestions->count() > 0)
        <div class="container mt-5">
            <h2 class="mb-4">Suggestions</h2>
            <div class="row">
                @foreach($suggestions as $suggestion)
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4">
                        <a href="{{ route('movies.show', $suggestion->id) }}" class="text-decoration-none">
                            <div class="movie-card">
                                <div class="position-relative">
                                    <img
                                        src="{{ $suggestion->poster_url }}"
                                        alt="{{ $suggestion->title }}"
                                        class="img-fluid rounded"
                                        style="height: 250px; width: 100%; object-fit: cover;"
                                    >
                                    @if($suggestion->hasVideo())
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-success">Disponible</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="mt-2">
                                    <h6 class="text-truncate mb-0" title="{{ $suggestion->title }}">
                                        {{ $suggestion->title }}
                                    </h6>
                                    <small class="text-muted">
                                        {{ $suggestion->release_date->format('Y') }}
                                    </small>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<style>
.video-container {
    background: #000;
}

.video-wrapper {
    position: relative;
    background: #000;
}

.video-wrapper::before {
    content: '';
    display: block;
    padding-top: 56.25%; /* 16:9 Aspect Ratio */
}

.video-wrapper iframe,
.video-wrapper video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.movie-card {
    transition: transform 0.3s ease;
}

.movie-card:hover {
    transform: translateY(-5px);
}

.movie-card img {
    transition: opacity 0.3s ease;
}

.movie-card:hover img {
    opacity: 0.8;
}
</style>

<script>
// Script pour le lecteur vidéo HTML5
document.addEventListener('DOMContentLoaded', function() {
    const player = document.getElementById('moviePlayer');

    if (player) {
        // Sauvegarder la position de lecture
        player.addEventListener('timeupdate', function() {
            localStorage.setItem('movie_{{ $movie->id }}_time', player.currentTime);
        });

        // Reprendre à la dernière position
        const savedTime = localStorage.getItem('movie_{{ $movie->id }}_time');
        if (savedTime) {
            player.currentTime = parseFloat(savedTime);
        }

        // Plein écran
        player.addEventListener('dblclick', function() {
            if (player.requestFullscreen) {
                player.requestFullscreen();
            } else if (player.webkitRequestFullscreen) {
                player.webkitRequestFullscreen();
            } else if (player.msRequestFullscreen) {
                player.msRequestFullscreen();
            }
        });
    }
});
</script>
@endsection
