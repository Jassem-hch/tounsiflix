<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Tounsiflix</title>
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
        .profile-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 40px;
            text-align: center;
        }
        .avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(45deg, #e50914, #f5c518);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: bold;
            color: white;
            border: 5px solid white;
        }
        .profile-name {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .profile-email {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2rem;
        }
        .stats-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 30px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #e50914;
        }
        .stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }
        .card {
            background-color: #1a1a1a;
            border: 1px solid #333;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #222;
            border-bottom: 1px solid #333;
            padding: 15px 20px;
            font-weight: 600;
        }
        .card-body {
            padding: 20px;
        }
        .btn-profile {
            background-color: #e50914;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-profile:hover {
            background-color: #b20710;
            transform: translateY(-2px);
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

            <!-- Barre de recherche -->
            <form action="{{ route('movies.search') }}" method="GET" class="d-flex ms-auto me-4">
                <div class="input-group">
                    <input type="search"
                           name="q"
                           class="form-control"
                           placeholder="Rechercher un film..."
                           style="background-color: #333; border: 1px solid #444; color: white;"
                           required>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <!-- Menu utilisateur -->
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('movies.index') }}">
                    <i class="fas fa-film"></i> Films
                </a>
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                        <a class="dropdown-item active" href="{{ route('profile') }}">
                            <i class="fas fa-user"></i> Mon Profil
                        </a>
                        <a class="dropdown-item" href="{{ route('favorites') }}">
                            <i class="fas fa-heart"></i> Mes Favoris
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu du profil -->
    <div class="profile-container">
        <!-- En-tête du profil -->
        <div class="profile-header">
            <div class="avatar">
                {{ substr(Auth::user()->name, 0, 2) }}
            </div>
            <h1 class="profile-name">{{ Auth::user()->name }}</h1>
            <p class="profile-email">{{ Auth::user()->email }}</p>

            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Films vus</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Favoris</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Commentaires</div>
                </div>
            </div>
        </div>

        <!-- Informations du compte -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-info-circle me-2"></i> Informations du compte
                    </div>
                    <div class="card-body">
                        <p><strong>Nom complet :</strong> {{ Auth::user()->name }}</p>
                        <p><strong>Email :</strong> {{ Auth::user()->email }}</p>
                        <p><strong>Membre depuis :</strong> {{ Auth::user()->created_at->format('d/m/Y') }}</p>
                        <p><strong>Dernière connexion :</strong> {{ Auth::user()->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-cog me-2"></i> Paramètres
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('homepage') }}" class="btn btn-outline-light">
                                <i class="fas fa-home me-2"></i> Retour à l'accueil
                            </a>
                            <a href="#" class="btn btn-outline-light">
                                <i class="fas fa-edit me-2"></i> Modifier le profil
                            </a>
                            <a href="#" class="btn btn-outline-light">
                                <i class="fas fa-lock me-2"></i> Changer le mot de passe
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="card mt-4">
            <div class="card-header">
                <i class="fas fa-bolt me-2"></i> Actions rapides
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('movies.search') }}" class="btn btn-profile w-100 mb-2">
                            <i class="fas fa-search me-2"></i> Rechercher
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('movies.top_rated') }}" class="btn btn-profile w-100 mb-2">
                            <i class="fas fa-star me-2"></i> Top Films
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('favorites') }}" class="btn btn-profile w-100 mb-2">
                            <i class="fas fa-heart me-2"></i> Mes Favoris
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="btn btn-outline-danger w-100 mb-2">
                            <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-5" style="background-color: #000; padding: 30px 0; border-top: 1px solid #333;">
        <div class="container text-center">
            <p>🎬 Tounsiflix - Mon Profil</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
