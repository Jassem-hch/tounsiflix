<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} - Tounsiflix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #141414;
            color: #fff;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
        .stats-hero {
            background: linear-gradient(rgba(20, 20, 20, 0.9), rgba(20, 20, 20, 0.9)),
                        url('https://image.tmdb.org/t/p/original/8GnWDLn2AhnmkQ7hlQ9NJUYobSS.jpg');
            background-size: cover;
            background-position: center;
            padding: 60px 0;
            margin-bottom: 40px;
            border-bottom: 3px solid #e50914;
        }
        .metric-card {
            background-color: #1a1a1a;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid #333;
            transition: transform 0.3s;
        }
        .metric-card:hover {
            transform: translateY(-5px);
            border-color: #e50914;
        }
        .metric-value {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0;
        }
        .metric-label {
            font-size: 1rem;
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .chart-container {
            background-color: #1a1a1a;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #333;
        }
        .trend-up {
            color: #28a745;
        }
        .trend-down {
            color: #dc3545;
        }
        .trend-neutral {
            color: #6c757d;
        }
        .top-list {
            background-color: #1a1a1a;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #333;
        }
        .list-item {
            padding: 10px 0;
            border-bottom: 1px solid #333;
        }
        .list-item:last-child {
            border-bottom: none;
        }
        .rank {
            display: inline-block;
            width: 25px;
            height: 25px;
            background-color: #333;
            border-radius: 50%;
            text-align: center;
            line-height: 25px;
            margin-right: 10px;
        }
        .rank-1 { background-color: #ffd700; color: #000; }
        .rank-2 { background-color: #c0c0c0; color: #000; }
        .rank-3 { background-color: #cd7f32; color: #000; }
    </style>
</head>
<body>
    @include('partials.navbar')

    <!-- Hero Section -->
    <div class="stats-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">
                        <i class="fas fa-chart-line"></i> Statistiques de Recherche
                    </h1>
                    <p class="lead fs-4">
                        Analyse des performances de notre système intelligent
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu Principal -->
    <div class="container">
        <!-- Métriques Principales -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="metric-card text-center">
                    <div class="metric-value text-primary">{{ $stats['searches_today'] ?? 0 }}</div>
                    <div class="metric-label">Recherches Aujourd'hui</div>
                    <div class="mt-2">
                        <span class="trend-up">
                            <i class="fas fa-arrow-up"></i> +12% vs hier
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="metric-card text-center">
                    <div class="metric-value text-success">{{ $stats['success_rate'] ?? 0 }}%</div>
                    <div class="metric-label">Taux de Réussite</div>
                    <div class="mt-2">
                        <span class="trend-up">
                            <i class="fas fa-arrow-up"></i> +5% ce mois
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="metric-card text-center">
                    <div class="metric-value text-info">{{ $stats['avg_search_time'] ?? '0.8' }}s</div>
                    <div class="metric-label">Temps Moyen</div>
                    <div class="mt-2">
                        <span class="trend-down">
                            <i class="fas fa-arrow-down"></i> -0.2s
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="metric-card text-center">
                    <div class="metric-value text-warning">{{ $stats['community_solved'] ?? 0 }}</div>
                    <div class="metric-label">Résolus Communauté</div>
                    <div class="mt-2">
                        <span class="trend-up">
                            <i class="fas fa-arrow-up"></i> +8 cette semaine
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="row mb-4">
            <div class="col-lg-6">
                <div class="chart-container">
                    <h4 class="mb-3">
                        <i class="fas fa-chart-bar"></i> Recherches par Jour (7 derniers jours)
                    </h4>
                    <canvas id="dailySearchesChart" height="250"></canvas>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="chart-container">
                    <h4 class="mb-3">
                        <i class="fas fa-chart-pie"></i> Types de Recherche
                    </h4>
                    <canvas id="searchTypesChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Listes -->
        <div class="row mb-4">
            <div class="col-lg-6">
                <div class="top-list">
                    <h4 class="mb-3">
                        <i class="fas fa-search"></i> Recherches les Plus Fréquentes
                    </h4>
                    <div id="topSearches">
                        <div class="list-item">
                            <span class="rank rank-1">1</span>
                            "Film où un homme perd sa mémoire" <span class="float-end text-muted">142x</span>
                        </div>
                        <div class="list-item">
                            <span class="rank rank-2">2</span>
                            "Avec Johnny Depp" <span class="float-end text-muted">128x</span>
                        </div>
                        <div class="list-item">
                            <span class="rank rank-3">3</span>
                            "Film d'animation avec des ballons" <span class="float-end text-muted">115x</span>
                        </div>
                        <div class="list-item">
                            <span class="rank">4</span>
                            "Film français comique récent" <span class="float-end text-muted">98x</span>
                        </div>
                        <div class="list-item">
                            <span class="rank">5</span>
                            "Film d'horreur années 80" <span class="float-end text-muted">87x</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="top-list">
                    <h4 class="mb-3">
                        <i class="fas fa-trophy"></i> Top Films Trouvés
                    </h4>
                    <div id="topFoundMovies">
                        <div class="list-item">
                            <span class="rank rank-1">1</span>
                            Memento (2000) <span class="float-end text-success">92% match</span>
                        </div>
                        <div class="list-item">
                            <span class="rank rank-2">2</span>
                            Le Terminal (2004) <span class="float-end text-success">88% match</span>
                        </div>
                        <div class="list-item">
                            <span class="rank rank-3">3</span>
                            Là-haut (2009) <span class="float-end text-success">85% match</span>
                        </div>
                        <div class="list-item">
                            <span class="rank">4</span>
                            Le Concert (2009) <span class="float-end text-success">82% match</span>
                        </div>
                        <div class="list-item">
                            <span class="rank">5</span>
                            La La Land (2016) <span class="float-end text-success">80% match</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Insights -->
        <div class="row">
            <div class="col-12">
                <div class="chart-container">
                    <h4 class="mb-3">
                        <i class="fas fa-lightbulb"></i> Insights
                    </h4>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card bg-dark border-secondary mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-bolt text-warning"></i> Heure de Pointe
                                    </h5>
                                    <p class="card-text">
                                        <strong>21h-23h</strong><br>
                                        35% des recherches se font le soir
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-dark border-secondary mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-calendar text-info"></i> Meilleur Jour
                                    </h5>
                                    <p class="card-text">
                                        <strong>Samedi</strong><br>
                                        +40% de recherches vs journée moyenne
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-dark border-secondary mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-globe text-success"></i> Popularité
                                    </h5>
                                    <p class="card-text">
                                        <strong>Tunisie</strong><br>
                                        60% des utilisateurs viennent de Tunisie
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="chart-container text-center">
                    <h4 class="mb-3">
                        <i class="fas fa-download"></i> Export des Données
                    </h4>
                    <div class="d-flex justify-content-center gap-3">
                        <button class="btn btn-outline-light" onclick="exportData('csv')">
                            <i class="fas fa-file-csv"></i> CSV
                        </button>
                        <button class="btn btn-outline-light" onclick="exportData('json')">
                            <i class="fas fa-file-code"></i> JSON
                        </button>
                        <button class="btn btn-outline-light" onclick="exportData('pdf')">
                            <i class="fas fa-file-pdf"></i> PDF
                        </button>
                        <button class="btn btn-outline-light" onclick="printStats()">
                            <i class="fas fa-print"></i> Imprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Graphique des recherches quotidiennes
            const dailyCtx = document.getElementById('dailySearchesChart').getContext('2d');
            new Chart(dailyCtx, {
                type: 'line',
                data: {
                    labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                    datasets: [{
                        label: 'Recherches',
                        data: [154, 162, 178, 189, 201, 245, 231],
                        borderColor: '#e50914',
                        backgroundColor: 'rgba(229, 9, 20, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: { color: '#fff' }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#333' },
                            ticks: { color: '#fff' }
                        },
                        x: {
                            grid: { color: '#333' },
                            ticks: { color: '#fff' }
                        }
                    }
                }
            });

            // Graphique des types de recherche
            const typesCtx = document.getElementById('searchTypesChart').getContext('2d');
            new Chart(typesCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Par description', 'Par scène', 'Par acteur', 'Par ambiance'],
                    datasets: [{
                        data: [45, 30, 20, 5],
                        backgroundColor: [
                            '#e50914',
                            '#0d6efd',
                            '#28a745',
                            '#ffc107'
                        ],
                        borderWidth: 1,
                        borderColor: '#1a1a1a'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#fff' }
                        }
                    }
                }
            });
        });

        function exportData(format) {
            alert(`Export ${format.toUpperCase()} en cours...\n(Cette fonctionnalité sera implémentée prochainement)`);
            // Dans une vraie implémentation:
            // fetch(`/api/stats/export/${format}`)
            //     .then(response => response.blob())
            //     .then(blob => {
            //         const url = window.URL.createObjectURL(blob);
            //         const a = document.createElement('a');
            //         a.href = url;
            //         a.download = `stats-tounsiflix.${format}`;
            //         a.click();
            //     });
        }

        function printStats() {
            window.print();
        }

        // Rafraîchir les stats toutes les 30 secondes
        setInterval(() => {
            // Dans une vraie implémentation, tu ferais un fetch
            console.log('Actualisation des statistiques...');
        }, 30000);
    </script>
</body>
</html>
