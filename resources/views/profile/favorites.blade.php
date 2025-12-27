<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Favoris - Tounsiflix</title>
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
        .favorites-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .favorites-header {
            background: linear-gradient(135deg, #e50914 0%, #b20710 100%);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 40px;
            text-align: center;
        }
        .empty-favorites {
            text-align: center;
            padding: 60px 20px;
            background-color: #1a1a1a;
            border-radius: 10px;
            border: 1px solid #333;
        }
        .empty-icon {
            font-size: 4rem;
            color: #e50914;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('homepage') }}">
                <h2 class="mb-0" style="color: #e50914;">
                    <i class="fas fa-film"></i> TOUNSIFLIX
                </h2>
            </a>

            <!-- Menu utilisateur -->
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('movies.index') }}">
                    <i class="fas fa-film"></i> Films
                </a>
                <a class="nav-link" href="{{ route('profile') }}">
                    <i class="fas fa-user"></i> Profil
                </a>
                <a class="nav-link active" href="{{ route('favorites') }}">
                    <i class="fas fa-heart"></i> Favoris
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenu des favoris -->
    <div class="favorites-container">
        <!-- En-tête -->
        <div class="favorites-header">
            <h1><i class="fas fa-heart me-3"></i> Mes Favoris</h1>
            <p class="lead">Retrouvez tous vos films préférés</p>
        </div>

        <!-- Liste des favoris (vide pour l'instant) -->
        <div class="empty-favorites">
            <div class="empty-icon">
                <i class="fas fa-heart-broken"></i>
            </div>
            <h3>Vous n'avez pas encore de favoris</h3>
            <p class="text-muted">Commencez à ajouter des films à vos favoris pour les retrouver ici</p>
            <a href="{{ route('movies.index') }}" class="btn btn-danger mt-3">
                <i class="fas fa-film me-2"></i> Découvrir des films
            </a>
        </div>

        <!-- Explication -->
        <div class="card mt-4">
            <div class="card-header">
                <i class="fas fa-question-circle me-2"></i> Comment ajouter des favoris ?
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="mb-3">
                            <i class="fas fa-search fa-2x text-danger"></i>
                        </div>
                        <h5>1. Trouvez un film</h5>
                        <p>Naviguez dans notre catalogue pour trouver un film qui vous intéresse</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="mb-3">
                            <i class="fas fa-heart fa-2x text-danger"></i>
                        </div>
                        <h5>2. Ajoutez aux favoris</h5>
                        <p>Cliquez sur l'icône cœur sur la page du film pour l'ajouter à vos favoris</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="mb-3">
                            <i class="fas fa-list fa-2x text-danger"></i>
                        </div>
                        <h5>3. Retrouvez-les ici</h5>
                        <p>Tous vos films favoris seront sauvegardés dans cette section</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-5" style="background-color: #000; padding: 30px 0; border-top: 1px solid #333;">
        <div class="container text-center">
            <p>🎬 Tounsiflix - Mes Favoris</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
