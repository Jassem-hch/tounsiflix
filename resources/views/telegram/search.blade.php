<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Recherche Telegram - Tounsiflix' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --telegram-blue: #0088cc;
            --tounsiflix-dark: #141414;
            --tounsiflix-red: #e50914;
        }

        body {
            background: var(--tounsiflix-dark);
            color: #fff;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }

        .search-header {
            background: linear-gradient(135deg, var(--telegram-blue) 0%, #006699 100%);
            padding: 60px 0;
            margin-bottom: 40px;
        }

        .search-box {
            max-width: 800px;
            margin: 0 auto;
        }

        .result-card {
            background: rgba(30, 30, 30, 0.9);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,0.1);
            transition: transform 0.3s;
        }

        .result-card:hover {
            transform: translateY(-5px);
            border-color: var(--telegram-blue);
        }

        .quality-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-right: 5px;
        }

        .quality-4k { background: #dc3545; color: white; }
        .quality-1080p { background: #28a745; color: white; }
        .quality-720p { background: #17a2b8; color: white; }
        .quality-hd { background: #6f42c1; color: white; }

        .telegram-btn {
            background: var(--telegram-blue);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s;
        }

        .telegram-btn:hover {
            background: #006699;
            color: white;
            text-decoration: none;
        }

        .stats-card {
            background: rgba(40, 40, 40, 0.9);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 5px solid var(--telegram-blue);
        }

        .channel-badge {
            background: rgba(0, 136, 204, 0.2);
            color: var(--telegram-blue);
            border: 1px solid rgba(0, 136, 204, 0.3);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin: 5px;
            display: inline-block;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="search-header">
        <div class="container">
            <h1 class="text-center mb-4">
                <i class="fab fa-telegram me-3"></i>Rechercher des films sur Telegram
            </h1>
            <div class="search-box">
                <form method="GET" action="{{ route('telegram.search') }}">
                    <div class="input-group">
                        <input type="text"
                               name="q"
                               class="form-control form-control-lg"
                               placeholder="Rechercher un film sur Telegram..."
                               value="{{ $query ?? '' }}"
                               required>
                        <button class="btn btn-primary btn-lg" type="submit">
                            <i class="fas fa-search"></i> Rechercher
                        </button>
                    </div>
                    <div class="form-text text-white mt-2">
                        Recherche dans {{ $stats['channels_count'] ?? 50 }}+ canaux Telegram de films
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="container">
        @if($query)
            <h3 class="mb-4">Résultats pour "{{ $query }}"</h3>

            @if(!empty($results))
                <div class="row">
                    @foreach($results as $result)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="result-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="mb-0">{{ $result['title'] ?? 'Film' }}</h5>
                                @if(isset($result['quality']))
                                <span class="quality-badge quality-{{ strtolower($result['quality']) }}">
                                    {{ $result['quality'] }}
                                </span>
                                @endif
                            </div>

                            @if(isset($result['channel_name']))
                            <p class="text-muted small mb-3">
                                <i class="fas fa-broadcast-tower me-1"></i>
                                {{ $result['channel_name'] }}
                            </p>
                            @endif

                            @if(isset($result['language']))
                            <p class="text-muted small mb-3">
                                <i class="fas fa-language me-1"></i>
                                {{ $result['language'] }}
                            </p>
                            @endif

                            @if(isset($result['description']))
                            <p class="mb-3">{{ $result['description'] }}</p>
                            @endif

                            <div class="d-flex justify-content-between align-items-center">
                                @if(isset($result['date']))
                                <small class="text-muted">
                                    <i class="far fa-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($result['date'])->diffForHumans() }}
                                </small>
                                @endif

                                @if(isset($result['link']) && $result['link'])
                                <a href="{{ $result['link'] }}"
                                   target="_blank"
                                   class="telegram-btn">
                                    <i class="fab fa-telegram"></i> Voir sur Telegram
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    {{ count($results) }} résultat(s) trouvé(s) pour "{{ $query }}"
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4>Aucun résultat trouvé</h4>
                    <p class="text-muted">Essayez avec d'autres termes de recherche</p>
                    <a href="{{ route('telegram.channels') }}" class="telegram-btn mt-3">
                        <i class="fas fa-list me-2"></i> Voir les canaux vérifiés
                    </a>
                </div>
            @endif
        @else
            <!-- Statistiques -->
            <div class="row mb-5">
                <div class="col-md-3 mb-3">
                    <div class="stats-card">
                        <h3>{{ $stats['total_searches'] ?? '1,500+' }}</h3>
                        <p class="text-muted mb-0">Recherches effectuées</p>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stats-card">
                        <h3>{{ $stats['movies_found'] ?? '1,200+' }}</h3>
                        <p class="text-muted mb-0">Films trouvés</p>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stats-card">
                        <h3>{{ $stats['channels_count'] ?? 50 }}+</h3>
                        <p class="text-muted mb-0">Canaux vérifiés</p>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stats-card">
                        <h3>{{ $stats['success_rate'] ?? '80%' }}</h3>
                        <p class="text-muted mb-0">Taux de réussite</p>
                    </div>
                </div>
            </div>

            <!-- Canaux populaires -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="result-card">
                        <h4 class="mb-4">
                            <i class="fas fa-broadcast-tower me-2"></i>
                            Canaux populaires
                        </h4>
                        <div>
                            @foreach(array_slice($stats['top_searches'] ?? [], 0, 5) as $channel)
                            <span class="channel-badge">{{ $channel }}</span>
                            @endforeach
                        </div>
                        <a href="{{ route('telegram.channels') }}" class="telegram-btn mt-4">
                            <i class="fas fa-eye me-2"></i> Voir tous les canaux
                        </a>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="result-card">
                        <h4 class="mb-4">
                            <i class="fas fa-lightbulb me-2"></i>
                            Conseils de recherche
                        </h4>
                        <ul class="text-muted">
                            <li>Utilisez le titre exact du film</li>
                            <li>Ajoutez l'année si vous la connaissez</li>
                            <li>Essayez en anglais pour plus de résultats</li>
                            <li>Utilisez "film complet" ou "full movie"</li>
                            <li>Spécifiez la qualité (HD, 1080p, 4K)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Recherches récentes -->
            @php
                $history = Cache::get('telegram_search_history', []);
            @endphp
            @if(!empty($history))
            <div class="result-card">
                <h4 class="mb-4">
                    <i class="fas fa-history me-2"></i>
                    Recherches récentes
                </h4>
                <div class="row">
                    @foreach(array_slice(array_reverse($history), 0, 6) as $search)
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-dark rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $search['query'] }}</strong>
                                    <div class="text-muted small">{{ $search['results'] }} résultats</div>
                                </div>
                                <a href="{{ route('telegram.search', ['q' => $search['query']]) }}"
                                   class="btn btn-sm btn-outline-light">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        @endif
    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Recherche instantanée
        document.querySelector('input[name="q"]')?.addEventListener('input', function(e) {
            if (this.value.length > 2) {
                // Vous pouvez ajouter une recherche AJAX ici
            }
        });

        // Sécurité des liens
        document.querySelectorAll('.telegram-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href && href.includes('t.me')) {
                    // Tracking des clics
                    fetch('/api/telegram/click', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            url: href,
                            source: 'telegram_search',
                            timestamp: new Date().toISOString()
                        })
                    });
                }
            });
        });
    </script>
</body>
</html>
