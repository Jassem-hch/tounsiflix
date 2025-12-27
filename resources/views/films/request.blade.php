<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Demander un Film - Tounsiflix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --tounsiflix-red: #e50914;
            --tounsiflix-dark: #141414;
            --tounsiflix-gray: #2d2d2d;
            --success-green: #28a745;
            --info-blue: #17a2b8;
            --warning-yellow: #ffc107;
        }

        body {
            background-color: var(--tounsiflix-dark);
            color: #fff;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            min-height: 100vh;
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

        .request-header {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.9), rgba(20, 20, 20, 0.95));
            padding: 80px 0 40px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .request-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1489599809516-9827b6d1cf13?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
            opacity: 0.2;
            z-index: -1;
        }

        .page-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }

        .page-subtitle {
            font-size: 1.3rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 40px;
            max-width: 800px;
        }

        .request-container {
            background: rgba(30, 30, 30, 0.9);
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(40, 167, 69, 0.3);
            margin-bottom: 50px;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: #28a745;
            text-align: center;
        }

        .form-section {
            margin-bottom: 40px;
            padding: 30px;
            background: rgba(40, 40, 40, 0.7);
            border-radius: 15px;
            border-left: 5px solid #28a745;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 25px;
            color: #28a745;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 15px;
            font-size: 1.8rem;
        }

        .form-label {
            font-weight: 600;
            color: rgba(255,255,255,0.9);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .form-control, .form-select {
            background-color: rgba(20, 20, 20, 0.9);
            border: 2px solid rgba(255,255,255,0.1);
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            background-color: rgba(30, 30, 30, 0.9);
            border-color: #28a745;
            box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.5);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .form-text {
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            margin-top: 5px;
            font-style: italic;
        }

        .btn-submit {
            background: linear-gradient(135deg, #28a745, #1e7e34);
            border: none;
            color: white;
            font-weight: 600;
            padding: 18px 50px;
            border-radius: 12px;
            font-size: 1.3rem;
            transition: all 0.3s ease;
            display: block;
            margin: 40px auto 0;
            min-width: 250px;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #34ce57, #28a745);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(40, 167, 69, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .platform-checkboxes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .platform-checkbox {
            position: relative;
        }

        .platform-checkbox input[type="checkbox"] {
            display: none;
        }

        .platform-label {
            display: block;
            padding: 15px 20px;
            background: rgba(20, 20, 20, 0.8);
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .platform-label:hover {
            background: rgba(40, 167, 69, 0.1);
            border-color: rgba(40, 167, 69, 0.3);
            transform: translateY(-2px);
        }

        .platform-checkbox input[type="checkbox"]:checked + .platform-label {
            background: rgba(40, 167, 69, 0.2);
            border-color: #28a745;
            color: #28a745;
            font-weight: 600;
        }

        .platform-label i {
            display: block;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .youtube-label i { color: #FF0000; }
        .freevee-label i { color: #00A8E1; }
        .crackle-label i { color: #FF6B00; }
        .tubi-label i { color: #FF6B6B; }
        .pluto-label i { color: #7822FF; }
        .vimeo-label i { color: #1ab7ea; }
        .short-label i { color: #FF6B35; }

        .priority-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .priority-btn {
            flex: 1;
            padding: 20px;
            background: rgba(20, 20, 20, 0.8);
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .priority-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .priority-btn input[type="radio"]:checked + .priority-label {
            background: rgba(40, 167, 69, 0.2);
            border-color: #28a745;
            color: #28a745;
        }

        .priority-label {
            display: block;
            cursor: pointer;
        }

        .priority-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .priority-low .priority-icon { color: #17a2b8; }
        .priority-medium .priority-icon { color: #ffc107; }
        .priority-high .priority-icon { color: #dc3545; }

        .request-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 50px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(40,40,40,0.9), rgba(30,30,30,0.95));
            border-radius: 15px;
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            border-color: rgba(40, 167, 69, 0.3);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #28a745;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: white;
        }

        .stat-label {
            font-size: 1rem;
            color: rgba(255,255,255,0.7);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .recent-requests {
            background: linear-gradient(135deg, rgba(40,40,40,0.9), rgba(30,30,30,0.95));
            border-radius: 20px;
            padding: 40px;
            margin-top: 60px;
            border: 2px solid rgba(40, 167, 69, 0.2);
        }

        .requests-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: #28a745;
            text-align: center;
        }

        .request-item {
            background: rgba(20, 20, 20, 0.7);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
            transition: all 0.3s ease;
        }

        .request-item:hover {
            transform: translateX(5px);
            background: rgba(20, 20, 20, 0.9);
        }

        .request-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: white;
            margin-bottom: 10px;
        }

        .request-meta {
            display: flex;
            justify-content: space-between;
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .request-platforms {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .platform-tag {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .platform-youtube { background: rgba(255, 0, 0, 0.2); color: #FF0000; }
        .platform-freevee { background: rgba(0, 168, 225, 0.2); color: #00A8E1; }
        .platform-crackle { background: rgba(255, 107, 0, 0.2); color: #FF6B00; }
        .platform-tubi { background: rgba(255, 107, 107, 0.2); color: #FF6B6B; }
        .platform-pluto { background: rgba(120, 34, 255, 0.2); color: #7822FF; }
        .platform-vimeo { background: rgba(26, 183, 234, 0.2); color: #1ab7ea; }
        .platform-short { background: rgba(255, 107, 53, 0.2); color: #FF6B35; }

        .request-status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
        .status-processing { background: rgba(0, 123, 255, 0.2); color: #007bff; }
        .status-completed { background: rgba(40, 167, 69, 0.2); color: #28a745; }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 40px;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(255,255,255,0.1);
            border-top: 5px solid #28a745;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .success-message {
            display: none;
            text-align: center;
            padding: 60px 20px;
            background: rgba(40, 167, 69, 0.1);
            border-radius: 20px;
            border: 2px solid #28a745;
            margin: 30px 0;
        }

        .success-icon {
            font-size: 5rem;
            color: #28a745;
            margin-bottom: 30px;
        }

        .footer {
            background-color: #000;
            padding: 40px 0 20px;
            margin-top: 80px;
            border-top: 1px solid #333;
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .request-header {
                padding: 40px 0 30px;
            }

            .page-title {
                font-size: 2.5rem;
            }

            .page-subtitle {
                font-size: 1.1rem;
            }

            .request-container {
                padding: 30px 20px;
            }

            .form-title {
                font-size: 1.8rem;
            }

            .form-section {
                padding: 20px;
            }

            .platform-checkboxes {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }

            .priority-buttons {
                flex-direction: column;
            }

            .request-stats {
                grid-template-columns: 1fr;
            }

            .recent-requests {
                padding: 25px;
            }
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 2rem;
            }

            .btn-submit {
                width: 100%;
                min-width: auto;
            }

            .request-meta {
                flex-direction: column;
                gap: 10px;
            }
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
                    <i class="fas fa-home me-1"></i> Accueil
                </a>
                <a class="nav-link" href="{{ route('search.dashboard') }}">
                    <i class="fas fa-search me-1"></i> Recherche
                </a>
                <a class="nav-link active" href="{{ route('movies.request') }}">
                    <i class="fas fa-plus-circle me-1"></i> Demander un film
                </a>
                @auth
                    <a class="nav-link" href="{{ route('movies.requests.index') }}">
                        <i class="fas fa-list me-1"></i> Mes demandes
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Request Header -->
    <div class="request-header">
        <div class="container">
            <h1 class="page-title fade-in">
                <i class="fas fa-plus-circle me-3"></i>Demander un Film
            </h1>
            <p class="page-subtitle fade-in">
                Vous ne trouvez pas le film que vous cherchez ? Demandez-le nous ! Notre équipe recherchera
                le film sur les 7 plateformes gratuites et vous préviendra dès qu'il sera disponible.
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Request Form -->
        <div class="request-container fade-in">
            <h2 class="form-title">
                <i class="fas fa-edit me-2"></i>Formulaire de demande
            </h2>

            <!-- Success Message (Hidden by default) -->
            <div id="successMessage" class="success-message">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Demande envoyée avec succès !</h3>
                <p class="mb-4">Votre demande a été enregistrée. Nous vous préviendrons par email lorsque le film sera ajouté.</p>
                <a href="{{ route('movies.request') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i> Faire une nouvelle demande
                </a>
            </div>

            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="loading-spinner">
                <div class="spinner"></div>
                <p>Envoi de votre demande en cours...</p>
            </div>

            <!-- Request Form -->
            <form id="requestForm" action="{{ route('movies.request.submit') }}" method="POST">
                @csrf

                <!-- Film Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-film"></i>Informations du film
                    </h3>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="title" class="form-label">Titre du film *</label>
                            <input type="text"
                                   class="form-control"
                                   id="title"
                                   name="title"
                                   placeholder="Ex: Inception, Le Parrain, Avatar..."
                                   required
                                   value="{{ old('title') }}">
                            @error('title')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Le titre exact du film que vous recherchez.
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="original_title" class="form-label">Titre original (optionnel)</label>
                            <input type="text"
                                   class="form-control"
                                   id="original_title"
                                   name="original_title"
                                   placeholder="Ex: Inception, The Godfather..."
                                   value="{{ old('original_title') }}">
                            <div class="form-text">
                                Titre original si différent du titre français.
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label for="year" class="form-label">Année de sortie (optionnel)</label>
                            <input type="number"
                                   class="form-control"
                                   id="year"
                                   name="year"
                                   placeholder="Ex: 2010"
                                   min="1900"
                                   max="{{ date('Y') + 5 }}"
                                   value="{{ old('year') }}">
                        </div>

                        <div class="col-md-4 mb-4">
                            <label for="language" class="form-label">Langue *</label>
                            <select class="form-select" id="language" name="language" required>
                                <option value="">Sélectionnez une langue</option>
                                <option value="fr" {{ old('language') == 'fr' ? 'selected' : '' }}>Français</option>
                                <option value="en" {{ old('language') == 'en' ? 'selected' : '' }}>Anglais</option>
                                <option value="ar" {{ old('language') == 'ar' ? 'selected' : '' }}>Arabe</option>
                                <option value="es" {{ old('language') == 'es' ? 'selected' : '' }}>Espagnol</option>
                                <option value="de" {{ old('language') == 'de' ? 'selected' : '' }}>Allemand</option>
                                <option value="it" {{ old('language') == 'it' ? 'selected' : '' }}>Italien</option>
                                <option value="other" {{ old('language') == 'other' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('language')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-4">
                            <label for="genre" class="form-label">Genre (optionnel)</label>
                            <select class="form-select" id="genre" name="genre">
                                <option value="">Sélectionnez un genre</option>
                                @foreach($genres ?? [] as $genre)
                                    <option value="{{ $genre['id'] }}" {{ old('genre') == $genre['id'] ? 'selected' : '' }}>
                                        {{ $genre['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Description / Détails supplémentaires</label>
                        <textarea class="form-control"
                                  id="description"
                                  name="description"
                                  rows="4"
                                  placeholder="Décrivez le film, donnez des détails sur l'histoire, les acteurs principaux, ou toute information utile...">{{ old('description') }}</textarea>
                        <div class="form-text">
                            Plus vous donnez de détails, plus il sera facile de trouver le film.
                        </div>
                    </div>
                </div>

                <!-- Platform Selection Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-tv"></i>Plateformes cibles
                    </h3>

                    <p class="mb-4">Sur quelles plateformes souhaitez-vous que nous cherchions ce film ?</p>

                    <div class="platform-checkboxes">
                        <!-- YouTube -->
                        <div class="platform-checkbox">
                            <input type="checkbox" id="platform_youtube" name="platforms[]" value="youtube" {{ in_array('youtube', old('platforms', [])) ? 'checked' : '' }}>
                            <label for="platform_youtube" class="platform-label youtube-label">
                                <i class="fab fa-youtube"></i>
                                YouTube
                            </label>
                        </div>

                        <!-- Freevee -->
                        <div class="platform-checkbox">
                            <input type="checkbox" id="platform_freevee" name="platforms[]" value="freevee" {{ in_array('freevee', old('platforms', [])) ? 'checked' : '' }}>
                            <label for="platform_freevee" class="platform-label freevee-label">
                                <i class="fas fa-tv"></i>
                                Amazon Freevee
                            </label>
                        </div>

                        <!-- Crackle -->
                        <div class="platform-checkbox">
                            <input type="checkbox" id="platform_crackle" name="platforms[]" value="crackle" {{ in_array('crackle', old('platforms', [])) ? 'checked' : '' }}>
                            <label for="platform_crackle" class="platform-label crackle-label">
                                <i class="fas fa-bolt"></i>
                                Crackle
                            </label>
                        </div>

                        <!-- Tubi -->
                        <div class="platform-checkbox">
                            <input type="checkbox" id="platform_tubi" name="platforms[]" value="tubi" {{ in_array('tubi', old('platforms', [])) ? 'checked' : '' }}>
                            <label for="platform_tubi" class="platform-label tubi-label">
                                <i class="fab fa-tubi"></i>
                                Tubi
                            </label>
                        </div>

                        <!-- Pluto TV -->
                        <div class="platform-checkbox">
                            <input type="checkbox" id="platform_pluto" name="platforms[]" value="pluto_tv" {{ in_array('pluto_tv', old('platforms', [])) ? 'checked' : '' }}>
                            <label for="platform_pluto" class="platform-label pluto-label">
                                <i class="fas fa-satellite-dish"></i>
                                Pluto TV
                            </label>
                        </div>

                        <!-- Vimeo -->
                        <div class="platform-checkbox">
                            <input type="checkbox" id="platform_vimeo" name="platforms[]" value="vimeo" {{ in_array('vimeo', old('platforms', [])) ? 'checked' : '' }}>
                            <label for="platform_vimeo" class="platform-label vimeo-label">
                                <i class="fab fa-vimeo-v"></i>
                                Vimeo
                            </label>
                        </div>

                        <!-- Short of the Week -->
                        <div class="platform-checkbox">
                            <input type="checkbox" id="platform_short" name="platforms[]" value="short_of_the_week" {{ in_array('short_of_the_week', old('platforms', [])) ? 'checked' : '' }}>
                            <label for="platform_short" class="platform-label short-label">
                                <i class="fas fa-star"></i>
                                Short of the Week
                            </label>
                        </div>
                    </div>

                    @error('platforms')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                    <div class="form-text mt-3">
                        Vous pouvez sélectionner une ou plusieurs plateformes. Si vous ne sélectionnez rien, nous chercherons sur toutes les plateformes.
                    </div>
                </div>

                <!-- Priority & User Info Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-user"></i>Informations personnelles
                    </h3>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="name" class="form-label">Votre nom *</label>
                            <input type="text"
                                   class="form-control"
                                   id="name"
                                   name="name"
                                   placeholder="Votre nom ou pseudonyme"
                                   value="{{ old('name', auth()->user()->name ?? '') }}"
                                   required>
                            @error('name')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="email" class="form-label">Votre email *</label>
                            <input type="email"
                                   class="form-control"
                                   id="email"
                                   name="email"
                                   placeholder="votre@email.com"
                                   value="{{ old('email', auth()->user()->email ?? '') }}"
                                   required>
                            @error('email')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Nous vous enverrons une notification lorsque le film sera trouvé.
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Priorité de la demande</label>
                        <div class="priority-buttons">
                            <!-- Low Priority -->
                            <div class="priority-btn priority-low">
                                <input type="radio" id="priority_low" name="priority" value="low" {{ old('priority', 'medium') == 'low' ? 'checked' : '' }}>
                                <label for="priority_low" class="priority-label">
                                    <div class="priority-icon">
                                        <i class="fas fa-thermometer-quarter"></i>
                                    </div>
                                    <div>Faible</div>
                                    <small class="text-muted">Quand vous avez le temps</small>
                                </label>
                            </div>

                            <!-- Medium Priority -->
                            <div class="priority-btn priority-medium">
                                <input type="radio" id="priority_medium" name="priority" value="medium" {{ old('priority', 'medium') == 'medium' ? 'checked' : '' }}>
                                <label for="priority_medium" class="priority-label">
                                    <div class="priority-icon">
                                        <i class="fas fa-thermometer-half"></i>
                                    </div>
                                    <div>Moyenne</div>
                                    <small class="text-muted">Dans les prochains jours</small>
                                </label>
                            </div>

                            <!-- High Priority -->
                            <div class="priority-btn priority-high">
                                <input type="radio" id="priority_high" name="priority" value="high" {{ old('priority', 'medium') == 'high' ? 'checked' : '' }}>
                                <label for="priority_high" class="priority-label">
                                    <div class="priority-icon">
                                        <i class="fas fa-thermometer-full"></i>
                                    </div>
                                    <div>Élevée</div>
                                    <small class="text-muted">Urgent - Je le veux maintenant !</small>
                                </label>
                            </div>
                        </div>
                        @error('priority')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label">Notes supplémentaires (optionnel)</label>
                        <textarea class="form-control"
                                  id="notes"
                                  name="notes"
                                  rows="3"
                                  placeholder="Toute information supplémentaire utile...">{{ old('notes') }}</textarea>
                    </div>

                    <!-- Terms Agreement -->
                    <div class="form-check mb-4">
                        <input class="form-check-input"
                               type="checkbox"
                               id="terms"
                               name="terms"
                               required
                               {{ old('terms') ? 'checked' : '' }}>
                        <label class="form-check-label" for="terms">
                            J'accepte que mes informations soient utilisées pour traiter ma demande et que je sois notifié par email lorsque le film sera disponible.
                        </label>
                        @error('terms')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-submit" id="submitBtn">
                    <i class="fas fa-paper-plane me-2"></i>Envoyer ma demande
                </button>
            </form>
        </div>

        <!-- Statistics -->
        <div class="request-stats fade-in">
            <div class="stat-card text-center">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-number">{{ $stats['total_requests'] ?? 0 }}</div>
                <div class="stat-label">Demandes totales</div>
            </div>

            <div class="stat-card text-center">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number">{{ $stats['completed_requests'] ?? 0 }}</div>
                <div class="stat-label">Demandes traitées</div>
            </div>

            <div class="stat-card text-center">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number">{{ $stats['pending_requests'] ?? 0 }}</div>
                <div class="stat-label">En attente</div>
            </div>

            <div class="stat-card text-center">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">{{ $stats['active_users'] ?? 0 }}</div>
                <div class="stat-label">Utilisateurs actifs</div>
            </div>
        </div>

        <!-- Recent Requests -->
        @if(!empty($recentRequests))
        <div class="recent-requests fade-in">
            <h2 class="requests-title">
                <i class="fas fa-history me-2"></i>Demandes récentes
            </h2>

            @foreach($recentRequests as $request)
            <div class="request-item">
                <div class="request-title">{{ $request->title }}</div>

                <div class="request-meta">
                    <div>
                        <i class="far fa-user me-1"></i>{{ $request->name }}
                    </div>
                    <div>
                        <i class="far fa-clock me-1"></i>{{ $request->created_at->diffForHumans() }}
                    </div>
                    <div>
                        <span class="request-status status-{{ $request->status }}">
                            @if($request->status == 'pending')
                                <i class="fas fa-clock me-1"></i>En attente
                            @elseif($request->status == 'processing')
                                <i class="fas fa-spinner me-1"></i>En traitement
                            @else
                                <i class="fas fa-check me-1"></i>Traitée
                            @endif
                        </span>
                    </div>
                </div>

                @if($request->platforms)
                <div class="request-platforms">
                    @foreach(json_decode($request->platforms) as $platform)
                        <span class="platform-tag platform-{{ $platform }}">
                            @switch($platform)
                                @case('youtube')
                                    <i class="fab fa-youtube me-1"></i>YouTube
                                    @break
                                @case('freevee')
                                    <i class="fas fa-tv me-1"></i>Freevee
                                    @break
                                @case('crackle')
                                    <i class="fas fa-bolt me-1"></i>Crackle
                                    @break
                                @case('tubi')
                                    <i class="fab fa-tubi me-1"></i>Tubi
                                    @break
                                @case('pluto_tv')
                                    <i class="fas fa-satellite-dish me-1"></i>Pluto TV
                                    @break
                                @case('vimeo')
                                    <i class="fab fa-vimeo-v me-1"></i>Vimeo
                                    @break
                                @case('short_of_the_week')
                                    <i class="fas fa-star me-1"></i>Short of the Week
                                    @break
                            @endswitch
                        </span>
                    @endforeach
                </div>
                @endif

                @if($request->description)
                <p class="mb-0 text-muted" style="font-size: 0.9rem;">
                    {{ Str::limit($request->description, 150) }}
                </p>
                @endif
            </div>
            @endforeach

            @if(count($recentRequests) >= 5)
            <div class="text-center mt-4">
                <a href="{{ route('movies.requests.index') }}" class="btn btn-success">
                    <i class="fas fa-list me-2"></i>Voir toutes les demandes
                </a>
            </div>
            @endif
        </div>
        @endif

        <!-- Tips Section -->
        <div class="recent-requests mt-5 fade-in">
            <h2 class="requests-title">
                <i class="fas fa-lightbulb me-2"></i>Comment obtenir de meilleurs résultats
            </h2>

            <div class="row mt-4">
                <div class="col-md-4 mb-4">
                    <div class="request-item">
                        <div class="request-title">
                            <i class="fas fa-search text-info me-2"></i>Soyez précis
                        </div>
                        <p class="mb-0 text-muted">
                            Utilisez le titre exact du film. Vérifiez l'orthographe et incluez l'année si possible.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="request-item">
                        <div class="request-title">
                            <i class="fas fa-tv text-success me-2"></i>Ciblez les bonnes plateformes
                        </div>
                        <p class="mb-0 text-muted">
                            Sélectionnez les plateformes où vous pensez que le film pourrait être disponible gratuitement.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="request-item">
                        <div class="request-title">
                            <i class="fas fa-info-circle text-warning me-2"></i>Ajoutez des détails
                        </div>
                        <p class="mb-0 text-muted">
                            Plus vous donnez d'informations, plus il sera facile de trouver le bon film.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 style="color: #e50914; font-weight: 700;">
                        <i class="fas fa-film me-2"></i> TOUNSIFLIX
                    </h5>
                    <p class="text-muted small">
                        Demandez des films gratuitement sur 7 plateformes différentes.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('movies.request') }}" class="btn btn-success mb-2">
                        <i class="fas fa-plus-circle me-1"></i> Demander un film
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
            const requestForm = document.getElementById('requestForm');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const successMessage = document.getElementById('successMessage');
            const submitBtn = document.getElementById('submitBtn');

            // Auto-select all platforms checkbox
            const selectAllPlatforms = document.createElement('div');
            selectAllPlatforms.className = 'platform-checkbox';
            selectAllPlatforms.innerHTML = `
                <input type="checkbox" id="select_all_platforms">
                <label for="select_all_platforms" class="platform-label" style="color: #28a745;">
                    <i class="fas fa-check-double"></i>
                    Toutes les plateformes
                </label>
            `;

            const platformCheckboxes = document.querySelector('.platform-checkboxes');
            if (platformCheckboxes) {
                platformCheckboxes.insertBefore(selectAllPlatforms, platformCheckboxes.firstChild);

                // Select all platforms functionality
                const selectAllCheckbox = document.getElementById('select_all_platforms');
                const platformCheckboxInputs = document.querySelectorAll('input[name="platforms[]"]');

                selectAllCheckbox.addEventListener('change', function() {
                    platformCheckboxInputs.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                });

                // Uncheck "select all" if any platform is unchecked
                platformCheckboxInputs.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        if (!this.checked) {
                            selectAllCheckbox.checked = false;
                        } else {
                            // Check if all are selected
                            const allChecked = Array.from(platformCheckboxInputs).every(cb => cb.checked);
                            selectAllCheckbox.checked = allChecked;
                        }
                    });
                });
            }

            if (requestForm) {
                requestForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    // Basic validation
                    const title = document.getElementById('title').value.trim();
                    const email = document.getElementById('email').value.trim();
                    const terms = document.getElementById('terms').checked;

                    if (!title) {
                        alert('Veuillez entrer le titre du film.');
                        return;
                    }

                    if (!email) {
                        alert('Veuillez entrer votre email.');
                        return;
                    }

                    if (!terms) {
                        alert('Veuillez accepter les conditions.');
                        return;
                    }

                    // Show loading spinner
                    loadingSpinner.style.display = 'block';
                    submitBtn.disabled = true;

                    // Submit form via AJAX
                    fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this),
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Hide loading spinner
                        loadingSpinner.style.display = 'none';

                        if (data.success) {
                            // Show success message and hide form
                            requestForm.style.display = 'none';
                            successMessage.style.display = 'block';

                            // Add success animation
                            successMessage.classList.add('fade-in');

                            // Scroll to success message
                            successMessage.scrollIntoView({ behavior: 'smooth' });
                        } else {
                            // Show error message
                            alert('Une erreur est survenue : ' + (data.message || 'Veuillez réessayer.'));
                            submitBtn.disabled = false;
                        }
                    })
                    .catch(error => {
                        // Hide loading spinner
                        loadingSpinner.style.display = 'none';
                        submitBtn.disabled = false;

                        // Fallback to normal form submission if AJAX fails
                        console.error('AJAX error:', error);
                        this.submit();
                    });
                });
            }

            // Character counter for description
            const descriptionTextarea = document.getElementById('description');
            if (descriptionTextarea) {
                const charCount = document.createElement('div');
                charCount.className = 'form-text text-end';
                charCount.id = 'charCount';
                charCount.textContent = '0/500 caractères';
                descriptionTextarea.parentNode.appendChild(charCount);

                descriptionTextarea.addEventListener('input', function() {
                    const length = this.value.length;
                    charCount.textContent = `${length}/500 caractères`;

                    if (length > 500) {
                        charCount.style.color = '#dc3545';
                    } else if (length > 400) {
                        charCount.style.color = '#ffc107';
                    } else {
                        charCount.style.color = '';
                    }
                });

                // Trigger input event to update count
                descriptionTextarea.dispatchEvent(new Event('input'));
            }

            // Auto-focus title field
            const titleInput = document.getElementById('title');
            if (titleInput && !titleInput.value) {
                titleInput.focus();
            }

            // Animation on scroll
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

            // Observe all request items and stat cards
            document.querySelectorAll('.request-item, .stat-card').forEach(el => {
                observer.observe(el);
            });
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
