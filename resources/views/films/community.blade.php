<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} - Tounsiflix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #141414;
            color: #fff;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
        .community-hero {
            background: linear-gradient(rgba(20, 20, 20, 0.9), rgba(20, 20, 20, 0.9)),
                        url('https://image.tmdb.org/t/p/original/tVFRw2qkmgTlPQj1Zg4ZJ4aD3Jp.jpg');
            background-size: cover;
            background-position: center;
            padding: 60px 0;
            margin-bottom: 40px;
            border-bottom: 3px solid #e50914;
        }
        .request-card {
            background-color: #1a1a1a;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #333;
            transition: all 0.3s;
        }
        .request-card:hover {
            border-color: #e50914;
            transform: translateY(-2px);
        }
        .request-card.solved {
            border-left: 4px solid #28a745;
        }
        .request-card.open {
            border-left: 4px solid #e50914;
        }
        .response-card {
            background-color: #252525;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
            border-left: 3px solid #0d6efd;
        }
        .vote-btn {
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            transition: color 0.3s;
        }
        .vote-btn:hover {
            color: #0d6efd;
        }
        .vote-btn.upvoted {
            color: #28a745;
        }
        .vote-btn.downvoted {
            color: #dc3545;
        }
        .stats-card {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d1b1b 100%);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #333;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0;
        }
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .user-badge {
            background-color: #333;
            color: #fff;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
        }
        .form-control {
            background-color: #252525;
            border: 1px solid #333;
            color: #fff;
        }
        .form-control:focus {
            background-color: #252525;
            color: #fff;
            border-color: #e50914;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <!-- Hero Section -->
    <div class="community-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">
                        <i class="fas fa-users"></i> Communauté Tounsiflix
                    </h1>
                    <p class="lead fs-4">
                        Aidez d'autres cinéphiles à retrouver leurs films perdus !
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-success fs-6">
                            <i class="fas fa-hands-helping"></i> Entraide
                        </span>
                        <span class="badge bg-info fs-6">
                            <i class="fas fa-film"></i> Cinéphiles
                        </span>
                        <span class="badge bg-warning text-dark fs-6">
                            <i class="fas fa-lightbulb"></i> Savoir collectif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu Principal -->
    <div class="container">
        <div class="row">
            <!-- Colonne principale -->
            <div class="col-lg-8">
                <!-- Nouvelle requête -->
                <div class="request-card mb-4">
                    <h4 class="mb-3">
                        <i class="fas fa-question-circle text-primary"></i> Vous cherchez un film?
                    </h4>
                    <form id="newRequestForm">
                        @csrf
                        <div class="mb-3">
                            <textarea class="form-control"
                                      name="description"
                                      rows="3"
                                      placeholder="Décrivez le film que vous cherchez...
Exemple: 'Film d'horreur des années 80 avec une poupée qui s'appelle Chucky'"
                                      required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type de recherche:</label>
                            <select class="form-select" name="type">
                                <option value="description">Par description</option>
                                <option value="scene">Par scène</option>
                                <option value="actor">Par acteur</option>
                                <option value="mood">Par ambiance</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Demander à la communauté
                        </button>
                    </form>
                </div>

                <!-- Liste des requêtes -->
                <h3 class="mb-4">
                    <i class="fas fa-list"></i> Requêtes récentes
                    <span class="badge bg-secondary" id="requestsCount">{{ count($requests) }}</span>
                </h3>

                <div id="requestsList">
                    @forelse ($requests as $request)
                    <div class="request-card {{ $request->status === 'solved' ? 'solved' : 'open' }}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="mb-1">{{ $request->description }}</h5>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="user-badge">
                                        <i class="fas fa-user"></i>
                                        {{ $request->user ? $request->user->name : 'Anonyme' }}
                                    </span>
                                    <span class="text-muted">
                                        <i class="far fa-clock"></i> {{ $request->created_at->diffForHumans() }}
                                    </span>
                                    <span class="badge bg-{{ $request->status === 'solved' ? 'success' : 'danger' }}">
                                        {{ $request->status === 'solved' ? 'Résolu' : 'En cours' }}
                                    </span>
                                </div>
                            </div>
                            <span class="badge bg-info">
                                <i class="fas fa-comments"></i> {{ $request->response_count }}
                            </span>
                        </div>

                        @if($request->community_answers && count($request->community_answers) > 0)
                        <div class="mt-3">
                            <h6><i class="fas fa-lightbulb"></i> Suggestions:</h6>
                            @foreach(array_slice($request->community_answers, 0, 3) as $answer)
                            <div class="response-card mb-2">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $answer['film_title'] }}</strong>
                                    <div>
                                        <button class="vote-btn upvote" data-answer-id="{{ $loop->index }}">
                                            <i class="fas fa-thumbs-up"></i> {{ $answer['upvotes'] ?? 0 }}
                                        </button>
                                        <button class="vote-btn downvote" data-answer-id="{{ $loop->index }}">
                                            <i class="fas fa-thumbs-down"></i> {{ $answer['downvotes'] ?? 0 }}
                                        </button>
                                    </div>
                                </div>
                                @if(isset($answer['confidence']))
                                <div class="mt-1">
                                    <small class="text-muted">
                                        Confiance: {{ $answer['confidence'] }}%
                                    </small>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <!-- Formulaire de réponse -->
                        <div class="mt-3">
                            <form class="response-form" data-request-id="{{ $request->id }}">
                                <div class="input-group">
                                    <input type="text"
                                           class="form-control"
                                           placeholder="Proposer un film (ex: La La Land, 2016)"
                                           required>
                                    <button class="btn btn-outline-success" type="submit">
                                        <i class="fas fa-check"></i> Proposer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="request-card text-center py-5">
                        <i class="fas fa-film fa-3x text-muted mb-3"></i>
                        <h4>Aucune requête pour le moment</h4>
                        <p class="text-muted">Soyez le premier à demander de l'aide !</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Statistiques -->
                <div class="stats-card mb-4">
                    <h4 class="mb-4">
                        <i class="fas fa-chart-line"></i> Statistiques
                    </h4>
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="stat-number text-primary" id="totalRequests">0</div>
                            <div class="stat-label">Requêtes</div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="stat-number text-success" id="solvedRequests">0</div>
                            <div class="stat-label">Résolues</div>
                        </div>
                        <div class="col-6">
                            <div class="stat-number text-info" id="activeUsers">0</div>
                            <div class="stat-label">Aideurs</div>
                        </div>
                        <div class="col-6">
                            <div class="stat-number text-warning" id="successRate">0%</div>
                            <div class="stat-label">Réussite</div>
                        </div>
                    </div>
                </div>

                <!-- Top Aideurs -->
                <div class="stats-card mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-trophy"></i> Top Aideurs
                    </h5>
                    <div id="topHelpers">
                        <div class="text-center py-3">
                            <div class="spinner-border spinner-border-sm text-primary"></div>
                            <p class="mt-2 small">Chargement...</p>
                        </div>
                    </div>
                </div>

                <!-- Règles -->
                <div class="stats-card">
                    <h5 class="mb-3">
                        <i class="fas fa-book"></i> Règles de la communauté
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            <small>Soyez précis dans vos descriptions</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            <small>Vérifiez avant de proposer</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            <small>Respectez les autres membres</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            <small>Marquez comme résolu quand trouvé</small>
                        </li>
                    </ul>
                </div>

                <!-- Lien vers la recherche -->
                <div class="stats-card">
                    <h5 class="mb-3">
                        <i class="fas fa-search"></i> Recherche Intelligente
                    </h5>
                    <p class="small text-muted">
                        Essayez d'abord notre recherche intelligente avant de demander à la communauté
                    </p>
                    <a href="/movies/trouver" class="btn btn-outline-danger w-100">
                        <i class="fas fa-magic"></i> Essayez la recherche IA
                    </a>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Charger les statistiques
            loadStats();
            loadTopHelpers();

            // Formulaire nouvelle requête
            document.getElementById('newRequestForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);

                fetch('/api/communauté/demande', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Votre demande a été publiée!');
                        this.reset();
                        location.reload();
                    } else {
                        alert('❌ Erreur: ' + (data.message || 'Publication échouée'));
                    }
                })
                .catch(error => {
                    alert('Erreur de connexion');
                    console.error(error);
                });
            });

            // Formulaires de réponse
            document.querySelectorAll('.response-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const requestId = this.dataset.requestId;
                    const input = this.querySelector('input');
                    const filmTitle = input.value.trim();

                    if (!filmTitle) {
                        alert('Veuillez entrer un titre de film');
                        return;
                    }

                    fetch('/api/communauté/solution', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            request_id: requestId,
                            film_title: filmTitle
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            input.value = '';
                            alert('✅ Votre suggestion a été ajoutée!');
                            // Rafraîchir cette requête
                            const requestCard = this.closest('.request-card');
                            // Simuler un rechargement
                            requestCard.style.opacity = '0.5';
                            setTimeout(() => {
                                location.reload();
                            }, 500);
                        } else {
                            alert('❌ Erreur: ' + (data.message || 'Suggestion échouée'));
                        }
                    })
                    .catch(error => {
                        alert('Erreur de connexion');
                        console.error(error);
                    });
                });
            });

            // Votes
            document.querySelectorAll('.vote-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const isUpvote = this.classList.contains('upvote');
                    const answerId = this.dataset.answerId;

                    // Animation visuelle
                    this.classList.toggle(isUpvote ? 'upvoted' : 'downvoted');

                    // Dans une vraie implémentation, tu enverrais une requête AJAX au serveur
                    console.log(`${isUpvote ? 'Upvote' : 'Downvote'} pour réponse ${answerId}`);
                });
            });
        });

        function loadStats() {
            fetch('/api/communauté/statistiques')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('totalRequests').textContent = data.total_requests || 0;
                        document.getElementById('solvedRequests').textContent = data.solved_requests || 0;
                        document.getElementById('activeUsers').textContent = data.active_users || 0;
                        document.getElementById('successRate').textContent = (data.success_rate || 0) + '%';
                    }
                })
                .catch(error => console.error('Erreur stats:', error));
        }

        function loadTopHelpers() {
            // Simuler des données pour le moment
            const helpers = [
                { name: 'Cinéphile92', score: 42 },
                { name: 'FilmLover', score: 38 },
                { name: 'MovieExpert', score: 25 },
                { name: 'CinémaAddict', score: 18 },
                { name: 'TunisiaFilm', score: 15 }
            ];

            const container = document.getElementById('topHelpers');
            let html = '<div class="list-group">';

            helpers.forEach((helper, index) => {
                const medal = index < 3 ? ['🥇', '🥈', '🥉'][index] : '🏅';
                html += `
                <div class="list-group-item bg-transparent border-secondary d-flex justify-content-between align-items-center">
                    <div>
                        ${medal} ${helper.name}
                    </div>
                    <span class="badge bg-primary rounded-pill">${helper.score}</span>
                </div>
                `;
            });

            html += '</div>';
            container.innerHTML = html;
        }
    </script>
</body>
</html>
