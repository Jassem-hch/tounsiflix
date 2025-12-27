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
        .search-hero {
            background: linear-gradient(rgba(20, 20, 20, 0.9), rgba(20, 20, 20, 0.9)),
                        url('https://image.tmdb.org/t/p/original/n6bUvigpRFqSwmPp1m2YADdbRBc.jpg');
            background-size: cover;
            background-position: center;
            padding: 80px 0;
            margin-bottom: 40px;
            border-bottom: 3px solid #e50914;
        }
        .search-card {
            background-color: #1a1a1a;
            border-radius: 15px;
            border: 1px solid #333;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        .search-modes {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .search-mode {
            flex: 1;
            padding: 15px;
            text-align: center;
            background-color: #252525;
            border: 2px solid #333;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .search-mode:hover {
            background-color: #333;
        }
        .search-mode.active {
            background-color: #e50914;
            border-color: #e50914;
        }
        .search-input {
            background-color: #252525;
            border: 2px solid #333;
            color: white;
            border-radius: 10px;
            padding: 20px;
            font-size: 1.1rem;
            resize: none;
        }
        .search-input:focus {
            background-color: #252525;
            color: white;
            border-color: #e50914;
            box-shadow: 0 0 0 0.25rem rgba(229, 9, 20, 0.25);
        }
        .result-card {
            background-color: #252525;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #e50914;
            transition: all 0.3s;
        }
        .result-card:hover {
            transform: translateX(5px);
            background-color: #2a2a2a;
        }
        .match-badge {
            background: linear-gradient(45deg, #e50914, #f5c518);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .telegram-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        .btn-telegram {
            background: linear-gradient(45deg, #0088cc, #00aced);
            color: white;
            border: none;
            padding: 15px 25px;
            border-radius: 50px;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0, 136, 204, 0.3);
        }
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 40px;
        }
        .examples {
            background-color: #1a1a1a;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
            border: 1px solid #333;
        }
        .example-item {
            padding: 10px;
            border-bottom: 1px solid #333;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .example-item:hover {
            background-color: #252525;
        }
    </style>
</head>
<body>
    <!-- Navigation (reprends celle de ton site existant) -->
    @include('partials.navbar')

    <!-- Hero Section -->
    <div class="search-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-5">
                        <h1 class="display-4 fw-bold mb-3">
                            <i class="fas fa-search-plus"></i> Recherche Intelligente
                        </h1>
                        <p class="lead fs-4">
                            Décrivez ce dont vous vous souvenez, même vaguement, et trouvez le film
                        </p>
                        <div class="d-inline-block p-3 rounded" style="background-color: rgba(229, 9, 20, 0.1); border: 1px solid #e50914;">
                            <p class="mb-0">
                                <i class="fas fa-lightbulb"></i> Exemple: "Un film où un homme perd sa mémoire et trouve des post-it partout"
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu Principal -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Carte de Recherche -->
                <div class="search-card mb-5">
                    <div class="p-4">
                        <!-- Modes de Recherche -->
                        <div class="search-modes">
                            <div class="search-mode active" data-mode="description">
                                <i class="fas fa-align-left fa-2x mb-2"></i>
                                <div>Description</div>
                                <small class="text-muted">Décrivez ce dont vous vous souvenez</small>
                            </div>
                            <div class="search-mode" data-mode="scene">
                                <i class="fas fa-play-circle fa-2x mb-2"></i>
                                <div>Scène</div>
                                <small class="text-muted">Une scène mémorable</small>
                            </div>
                            <div class="search-mode" data-mode="actor">
                                <i class="fas fa-user fa-2x mb-2"></i>
                                <div>Acteur</div>
                                <small class="text-muted">Un acteur dont vous vous souvenez</small>
                            </div>
                        </div>

                        <!-- Champ de Recherche -->
                        <div class="mb-4">
                            <textarea class="form-control search-input"
                                      id="searchQuery"
                                      rows="4"
                                      placeholder="Décrivez le film que vous cherchez...
Exemple: 'Film français où un homme apprend à danser pour impressionner une femme'"></textarea>
                        </div>

                        <!-- Bouton de Recherche -->
                        <div class="text-center">
                            <button class="btn btn-danger btn-lg px-5" onclick="performSearch()">
                                <i class="fas fa-search"></i> Rechercher Intelligemment
                            </button>
                            <button class="btn btn-outline-light btn-lg ms-3" onclick="askCommunity()">
                                <i class="fas fa-users"></i> Demander à la Communauté
                            </button>
                        </div>

                        <!-- Indicateur de Taper -->
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i>
                                Tapez au moins 10 caractères pour de meilleurs résultats
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Résultats -->
                <div id="resultsContainer" style="display: none;">
                    <h3 class="mb-4">
                        <i class="fas fa-film"></i> Résultats de la recherche
                        <span class="badge bg-secondary ms-2" id="resultsCount">0</span>
                    </h3>
                    <div id="resultsList"></div>
                </div>

                <!-- Spinner de Chargement -->
                <div id="loadingSpinner" class="loading-spinner">
                    <div class="spinner-border text-danger" style="width: 3rem; height: 3rem;"></div>
                    <h4 class="mt-3">Recherche en cours...</h4>
                    <p class="text-muted">Notre intelligence artificielle analyse votre description</p>
                </div>

                <!-- Exemples -->
                <div class="examples">
                    <h4 class="mb-3">
                        <i class="fas fa-lightbulb"></i> Exemples de recherches réussies
                    </h4>
                    <div id="examplesList">
                        <div class="example-item" onclick="useExample(this)">
                            <div class="fw-bold">"Film où un homme vit dans un aéroport pendant des années"</div>
                            <small class="text-success">→ Le Terminal (2004)</small>
                        </div>
                        <div class="example-item" onclick="useExample(this)">
                            <div class="fw-bold">"Avec l'acteur qui joue dans Pirates des Caraïbes et Edward aux mains d'argent"</div>
                            <small class="text-success">→ Johnny Depp - Trouvé 42 films</small>
                        </div>
                        <div class="example-item" onclick="useExample(this)">
                            <div class="fw-bold">"Film d'animation Pixar avec un vieil homme et des ballons"</div>
                            <small class="text-success">→ Là-haut (2009)</small>
                        </div>
                        <div class="example-item" onclick="useExample(this)">
                            <div class="fw-bold">"Film français comique sur un orchestre symphonique"</div>
                            <small class="text-success">→ Le Concert (2009)</small>
                        </div>
                    </div>
                </div>

                <!-- Télégram -->
                <div class="mt-5 text-center">
                    <div class="card search-card">
                        <div class="card-body">
                            <h4>
                                <i class="fab fa-telegram text-primary"></i> Besoin d'aide supplémentaire?
                            </h4>
                            <p class="text-muted">Notre bot Telegram vous aide à trouver n'importe quel film, 24h/24</p>
                            <a href="https://t.me/tounsiflix_bot" class="btn btn-telegram" target="_blank">
                                <i class="fab fa-telegram"></i> Ouvrir sur Telegram
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Widget Telegram Flottant -->
    <div class="telegram-float">
        <a href="https://t.me/tounsiflix_bot" class="btn btn-telegram" target="_blank">
            <i class="fab fa-telegram fa-2x"></i>
        </a>
    </div>

    <!-- Footer (reprends celui de ton site existant) -->
    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Gestion des modes de recherche
        document.querySelectorAll('.search-mode').forEach(mode => {
            mode.addEventListener('click', function() {
                document.querySelectorAll('.search-mode').forEach(m => m.classList.remove('active'));
                this.classList.add('active');

                const modeType = this.dataset.mode;
                updatePlaceholder(modeType);
            });
        });

        function updatePlaceholder(mode) {
            const textarea = document.getElementById('searchQuery');
            const placeholders = {
                description: "Décrivez le film que vous cherchez...\nExemple: 'Film français où un homme apprend à danser pour impressionner une femme'",
                scene: "Décrivez une scène dont vous vous souvenez...\nExemple: 'Une scène où le personnage principal danse sous la pluie'",
                actor: "Décrivez un acteur/actrice...\nExemple: 'L'acteur français qui joue dans Intouchables et Le Fabuleux Destin d'Amélie Poulain'"
            };
            textarea.placeholder = placeholders[mode] || placeholders.description;
        }

        // Initialiser avec description
        updatePlaceholder('description');

        // Utiliser un exemple
        function useExample(element) {
            const text = element.querySelector('.fw-bold').textContent;
            document.getElementById('searchQuery').value = text;
        }

        // Effectuer la recherche
        async function performSearch() {
            const query = document.getElementById('searchQuery').value.trim();
            const activeMode = document.querySelector('.search-mode.active').dataset.mode;

            if (query.length < 10) {
                alert('Veuillez décrire plus en détail (au moins 10 caractères)');
                return;
            }

            // Afficher le spinner
            document.getElementById('loadingSpinner').style.display = 'block';
            document.getElementById('resultsContainer').style.display = 'none';

            try {
                const response = await fetch('/api/recherche/description', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        description: query,
                        type: activeMode
                    })
                });

                const data = await response.json();

                // Cacher le spinner
                document.getElementById('loadingSpinner').style.display = 'none';

                if (data.success) {
                    displayResults(data.results);
                    document.getElementById('resultsCount').textContent = data.count;
                } else {
                    alert('Erreur: ' + (data.message || 'Recherche échouée'));
                }
            } catch (error) {
                document.getElementById('loadingSpinner').style.display = 'none';
                alert('Erreur de connexion au serveur');
                console.error(error);
            }
        }

        // Afficher les résultats
        function displayResults(results) {
            const container = document.getElementById('resultsList');

            if (!results || results.length === 0) {
                container.innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Aucun film trouvé directement. Essayez d'être plus précis ou demandez à la communauté!
                    </div>
                `;
                document.getElementById('resultsContainer').style.display = 'block';
                return;
            }

            let html = '';
            results.forEach((result, index) => {
                html += `
                <div class="result-card">
                    <div class="row">
                        <div class="col-md-2">
                            ${result.poster_url ?
                                `<img src="${result.poster_url}" class="img-fluid rounded" alt="${result.title}">` :
                                `<div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px;">
                                    <i class="fas fa-film fa-3x"></i>
                                </div>`
                            }
                        </div>
                        <div class="col-md-10">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="mb-1">
                                    ${result.title}
                                    <span class="text-muted">(${result.year})</span>
                                </h5>
                                <span class="match-badge">${result.match_score || result.score || 0}% match</span>
                            </div>
                            <p class="text-muted mb-2">${result.overview || 'Pas de description disponible'}</p>
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <a href="/movies/${result.id || result.tmdb_id}" class="btn btn-sm btn-outline-light">
                                    <i class="fas fa-info-circle"></i> Détails
                                </a>
                                ${result.where_to_watch ?
                                    `<span class="badge bg-success">
                                        <i class="fas fa-play"></i> ${result.where_to_watch}
                                    </span>` : ''
                                }
                                <span class="badge bg-secondary">
                                    <i class="fas fa-database"></i> ${result.source || 'Base de données'}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                `;
            });

            container.innerHTML = html;
            document.getElementById('resultsContainer').style.display = 'block';

            // Scroller vers les résultats
            document.getElementById('resultsContainer').scrollIntoView({ behavior: 'smooth' });
        }

        // Demander à la communauté
        function askCommunity() {
            const query = document.getElementById('searchQuery').value.trim();

            if (query.length < 10) {
                alert('Veuillez décrire plus en détail pour que la communauté puisse vous aider');
                return;
            }

            if (confirm('Envoyer cette recherche à la communauté Tounsiflix?')) {
                fetch('/api/communauté/demande', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        description: query,
                        type: 'description'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Votre demande a été envoyée à la communauté!');
                        // Rediriger vers la page communauté
                        window.location.href = '/movies/communauté';
                    } else {
                        alert('❌ Erreur: ' + (data.message || 'Envoi échoué'));
                    }
                })
                .catch(error => {
                    alert('Erreur de connexion');
                    console.error(error);
                });
            }
        }

        // Recherche par Enter
        document.getElementById('searchQuery').addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.ctrlKey) {
                e.preventDefault();
                performSearch();
            }
        });

        // Initialiser avec le CSRF token
        document.addEventListener('DOMContentLoaded', function() {
            if (!document.querySelector('meta[name="csrf-token"]')) {
                const token = document.createElement('meta');
                token.name = 'csrf-token';
                token.content = '{{ csrf_token() }}';
                document.head.appendChild(token);
            }
        });
    </script>
</body>
</html>
