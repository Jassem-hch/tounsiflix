<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Statistiques Telegram - Tounsiflix' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    @include('partials.navbar')

    <div class="container py-5">
        <h1 class="mb-4">
            <i class="fas fa-chart-bar me-3"></i>Statistiques Telegram
        </h1>

        <div class="row">
            <div class="col-md-8">
                <div class="card bg-dark text-white mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-chart-line me-2"></i>Activité de recherche
                        </h5>
                        <canvas id="searchChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-dark text-white mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-info-circle me-2"></i>Informations
                        </h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-search me-2"></i>
                                Recherches: <strong>{{ $stats['total_searches'] ?? 'N/A' }}</strong>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-film me-2"></i>
                                Films trouvés: <strong>{{ $stats['movies_found'] ?? 'N/A' }}</strong>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-broadcast-tower me-2"></i>
                                Canaux: <strong>{{ $stats['channels_count'] ?? 'N/A' }}</strong>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-percentage me-2"></i>
                                Taux de réussite: <strong>{{ $stats['success_rate'] ?? 'N/A' }}</strong>
                            </li>
                            <li>
                                <i class="fas fa-clock me-2"></i>
                                Dernière mise à jour: <strong>{{ $stats['last_update'] ?? 'N/A' }}</strong>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Graphique d'activité
        const ctx = document.getElementById('searchChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Recherches par mois',
                    data: [1200, 1900, 1500, 2200, 1800, 2500],
                    borderColor: '#0088cc',
                    backgroundColor: 'rgba(0, 136, 204, 0.1)',
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        },
                        ticks: {
                            color: 'white'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        },
                        ticks: {
                            color: 'white'
                        }
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: 'white'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
