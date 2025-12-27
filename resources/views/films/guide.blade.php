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
        .guide-hero {
            background: linear-gradient(rgba(20, 20, 20, 0.9), rgba(20, 20, 20, 0.9)),
                        url('https://image.tmdb.org/t/p/original/rSPw7tgCH9c6NqICZef4kZjFOQ5.jpg');
            background-size: cover;
            background-position: center;
            padding: 80px 0;
            margin-bottom: 40px;
            border-bottom: 3px solid #e50914;
        }
        .step-card {
            background-color: #1a1a1a;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid #333;
            position: relative;
            overflow: hidden;
        }
        .step-number {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            background-color: #e50914;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .step-content {
            margin-left: 60px;
        }
        .example-box {
            background-color: #252525;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            border-left: 3px solid #0d6efd;
        }
        .tip-box {
            background-color: rgba(255, 193, 7, 0.1);
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
        }
        .warning-box {
            background-color: rgba(220, 53, 69, 0.1);
            border: 1px solid #dc3545;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
        }
        .method-card {
            background-color: #1a1a1a;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #333;
            transition: all 0.3s;
            height: 100%;
        }
        .method-card:hover {
            border-color: #e50914;
            transform: translateY(-3px);
        }
        .icon-large {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        .section-divider {
            border-bottom: 2px solid #333;
            margin: 40px 0;
            position: relative;
        }
        .section-divider::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100px;
            height: 2px;
            background-color: #e50914;
        }
        .faq-item {
            background-color: #1a1a1a;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 10px;
            border: 1px solid #333;
            cursor: pointer;
            transition: all 0.3s;
        }
        .faq-item:hover {
            background-color: #252525;
        }
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        .faq-item.active .faq-answer {
            max-height: 500px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <!-- Hero Section -->
    <div class="guide-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="display-4 fw-bold mb-4">
                        <i class="fas fa-graduation-cap"></i> Guide Complet
                    </h1>
                    <p class="lead fs-4">
                        Apprenez à trouver n'importe quel film, même avec peu d'informations
                    </p>
                    <div class="d-inline-block p-3 rounded" style="background-color: rgba(229, 9, 20, 0.1); border: 1px solid #e50914;">
                        <p class="mb-0">
                            <i class="fas fa-star"></i> Méthodes testées avec 85% de réussite
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu Principal -->
    <div class="container">
        <!-- Introduction -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="step-card">
                    <h2 class="mb-4">Comment ce guide peut vous aider</h2>
                    <p class="lead">
                        Vous vous souvenez d'un film mais pas de son titre? Ce guide vous apprendra les techniques utilisées par les cinéphiles et notre intelligence artificielle pour retrouver n'importe quel film.
                    </p>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                <span>Méthodes étape par étape</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                <span>Exemples concrets</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                <span>Astuces d'experts</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                <span>Erreurs à éviter</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Méthodes de Recherche -->
        <h2 class="text-center mb-4">
            <i class="fas fa-search"></i> 4 Méthodes de Recherche
        </h2>
        <div class="row mb-5">
            <div class="col-md-3">
                <div class="method-card text-center">
                    <div class="icon-large text-primary">
                        <i class="fas fa-align-left"></i>
                    </div>
                    <h4>Par Description</h4>
                    <p class="text-muted">
                        Décrivez l'histoire, le thème, ce dont vous vous souvenez
                    </p>
                    <div class="example-box">
                        <small>"Film où un homme vit dans un aéroport"</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="method-card text-center">
                    <div class="icon-large text-success">
                        <i class="fas fa-play-circle"></i>
                    </div>
                    <h4>Par Scène</h4>
                    <p class="text-muted">
                        Une scène mémorable, un dialogue, une action spécifique
                    </p>
                    <div class="example-box">
                        <small>"Scène où ils dansent dans la rue sous la pluie"</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="method-card text-center">
                    <div class="icon-large text-warning">
                        <i class="fas fa-user"></i>
                    </div>
                    <h4>Par Acteur</h4>
                    <p class="text-muted">
                        Un acteur dont vous vous souvenez (même vaguement)
                    </p>
                    <div class="example-box">
                        <small>"Avec l'acteur de Matrix et Pirates"</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="method-card text-center">
                    <div class="icon-large text-info">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4>Par Ambiance</h4>
                    <p class="text-muted">
                        L'émotion, l'atmosphère, le sentiment laissé par le film
                    </p>
                    <div class="example-box">
                        <small>"Film mélancolique sur la mémoire"</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-divider"></div>

        <!-- Guide Étape par Étape -->
        <h2 class="text-center mb-4">
            <i class="fas fa-road"></i> Guide Pratique : 5 Étapes
        </h2>

        <!-- Étape 1 -->
        <div class="step-card">
            <div class="step-number">1</div>
            <div class="step-content">
                <h3 class="mb-3">Notez TOUT ce dont vous vous souvenez</h3>
                <p>Même les détails qui semblent insignifiants peuvent être cruciaux.</p>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5>✅ À faire:</h5>
                        <ul>
                            <li>Décors, lieux, paysages</li>
                            <li>Vêtements des personnages</li>
                            <li>Objets importants</li>
                            <li>Couleurs dominantes</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5>❌ À éviter:</h5>
                        <ul>
                            <li>"C'était un film" (trop vague)</li>
                            <li>"Je l'ai vu il y a longtemps"</li>
                            <li>Seulement l'émotion ressentie</li>
                        </ul>
                    </div>
                </div>

                <div class="example-box">
                    <h6><i class="fas fa-lightbulb"></i> Exemple de bonne prise de notes:</h6>
                    <p class="mb-0">
                        <strong>Mauvais:</strong> "Un film triste"<br>
                        <strong>Bon:</strong> "Film français, homme âgé, il apprend à danser, scène dans un parc parisien, musique de piano, fin heureuse"
                    </p>
                </div>
            </div>
        </div>

        <!-- Étape 2 -->
        <div class="step-card">
            <div class="step-number">2</div>
            <div class="step-content">
                <h3 class="mb-3">Identifiez les éléments uniques</h3>
                <p>Cherchez ce qui distingue ce film des autres.</p>

                <div class="tip-box">
                    <h6><i class="fas fa-tip"></i> Astuce:</h6>
                    <p class="mb-0">
                        Posez-vous: "Si je devais décrire ce film en UNE phrase, ce serait quoi?"
                    </p>
                </div>

                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card bg-dark border-secondary h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-user-tie"></i> Personnages
                                </h5>
                                <p class="card-text">
                                    Professions uniques? Handicaps? Relations particulières?
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-dark border-secondary h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-landmark"></i> Décors
                                </h5>
                                <p class="card-text">
                                    Lieux spécifiques? Époques? Ambiances visuelles?
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-dark border-secondary h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-music"></i> Éléments
                                </h5>
                                <p class="card-text">
                                    Musique distinctive? Véhicules? Accessoires mémorables?
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Étape 3 -->
        <div class="step-card">
            <div class="step-number">3</div>
            <div class="step-content">
                <h3 class="mb-3">Utilisez notre recherche intelligente</h3>
                <p>Entrez votre description dans notre moteur de recherche avancé.</p>

                <div class="warning-box">
                    <h6><i class="fas fa-exclamation-triangle"></i> Attention:</h6>
                    <p class="mb-0">
                        Évitez les spoilers! Décrivez sans révéler la fin ou les twists importants.
                    </p>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5>Structurez votre recherche:</h5>
                        <ol>
                            <li>Commencez par le plus mémorable</li>
                            <li>Ajoutez le contexte</li>
                            <li>Précisez l'ambiance</li>
                            <li>Mentionnez les détails uniques</li>
                        </ol>
                    </div>
                    <div class="col-md-6">
                        <h5>Exemple structuré:</h5>
                        <div class="example-box">
                            <small>
                                1. Homme perd sa mémoire<br>
                                2. Utilise des post-it et tatouages<br>
                                3. Thriller psychologique<br>
                                4. Séquence en noir et blanc
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Étape 4 -->
        <div class="step-card">
            <div class="step-number">4</div>
            <div class="step-content">
                <h3 class="mb-3">Consultez les suggestions</h3>
                <p>Notre IA analyse votre description et propose des films correspondants.</p>

                <h5 class="mt-4">Comment analyser les résultats:</h5>
                <table class="table table-dark">
                    <thead>
                        <tr>
                            <th>Élément</th>
                            <th>À vérifier</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>📊 Score de correspondance</td>
                            <td>80%+ = très bon match</td>
                        </tr>
                        <tr>
                            <td>🎬 Année</td>
                            <td>Correspond à votre souvenir?</td>
                        </tr>
                        <tr>
                            <td>🎭 Genre</td>
                            <td>Coherent avec votre description?</td>
                        </tr>
                        <tr>
                            <td>📝 Synopsis</td>
                            <td>Contient vos éléments clés?</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Étape 5 -->
        <div class="step-card">
            <div class="step-number">5</div>
            <div class="step-content">
                <h3 class="mb-3">Demandez à la communauté</h3>
                <p>Si notre IA ne trouve pas, la communauté Tounsiflix peut vous aider.</p>

                <div class="tip-box">
                    <h6><i class="fas fa-tip"></i> Conseil pour la communauté:</h6>
                    <p class="mb-0">
                        Mentionnez si vous avez déjà essayé certains films et pourquoi ils ne correspondent pas.
                    </p>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5>Pour une bonne demande:</h5>
                        <ul>
                            <li>Soyez aussi précis que possible</li>
                            <li>Indiquez l'année approximative</li>
                            <li>Précisez le pays d'origine</li>
                            <li>Mentionnez ce que ce n'est PAS</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5>Exemple complet:</h5>
                        <div class="example-box">
                            <small>
                                "Film français des années 2000-2010, comédie romantique, homme apprend à danser, scènes dans Paris, PAS La La Land (trop récent), PAS Danse avec les stars (télé réalité)"
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-divider"></div>

        <!-- FAQ -->
        <h2 class="text-center mb-4">
            <i class="fas fa-question-circle"></i> Questions Fréquentes
        </h2>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="faq-item" onclick="toggleFAQ(this)">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Q: Je me souviens seulement d'une scène, est-ce suffisant?</h5>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p class="mt-3 mb-0">
                            <strong>R:</strong> Oui! Une scène mémorable est souvent le meilleur point de départ. Décrivez-la avec le plus de détails possible: lieu, personnages, actions, dialogues, ambiance. Notre IA est spécialement entraînée à reconnaître les films à partir de scènes.
                        </p>
                    </div>
                </div>

                <div class="faq-item" onclick="toggleFAQ(this)">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Q: Combien de temps faut-il pour trouver un film?</h5>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p class="mt-3 mb-0">
                            <strong>R:</strong> Avec une bonne description: 2-5 minutes. Avec une description vague: 5-15 minutes. Via la communauté: quelques heures à un jour. Notre record: 42 secondes pour trouver un film à partir de "homme tatoué avec des post-it".
                        </p>
                    </div>
                </div>

                <div class="faq-item" onclick="toggleFAQ(this)">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Q: Puis-je rechercher des films tunisiens ou arabes?</h5>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p class="mt-3 mb-0">
                            <strong>R:</strong> Absolument! Notre base contient des milliers de films arabes et tunisiens. Pour de meilleurs résultats, précisez la langue, le pays, et si possible le nom d'un acteur ou réalisateur arabe que vous reconnaîtriez.
                        </p>
                    </div>
                </div>

                <div class="faq-item" onclick="toggleFAQ(this)">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Q: Le système fonctionne-t-il sur mobile?</h5>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p class="mt-3 mb-0">
                            <strong>R:</strong> Oui! Toutes les fonctionnalités sont optimisées pour mobile. Vous pouvez même utiliser notre bot Telegram (@tounsiflix_bot) pour rechercher des films directement depuis votre téléphone.
                        </p>
                    </div>
                </div>

                <div class="faq-item" onclick="toggleFAQ(this)">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Q: Puis-je rechercher par extrait musical ou chanson?</h5>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p class="mt-3 mb-0">
                            <strong>R:</strong> Pas encore automatiquement, mais vous pouvez décrire la musique: "film avec une scène où ils dansent sur [nom de la chanson]", "bande-son jazzy", "générique avec une chanson française des années 60". La communauté excelle pour ces recherches!
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <div class="step-card">
                    <h2 class="mb-4">Prêt à trouver vos films perdus?</h2>
                    <p class="lead mb-4">
                        Maintenant que vous connaissez les techniques, lancez-vous!
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="/movies/trouver" class="btn btn-danger btn-lg px-5">
                            <i class="fas fa-search"></i> Commencer une recherche
                        </a>
                        <a href="/movies/communauté" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-users"></i> Voir la communauté
                        </a>
                    </div>
                    <p class="mt-4 text-muted">
                        <i class="fas fa-info-circle"></i>
                        Besoin d'aide supplémentaire? Contactez-nous sur Telegram: @tounsiflix_support
                    </p>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script>
        function toggleFAQ(element) {
            element.classList.toggle('active');
            const icon = element.querySelector('.fa-chevron-down');
            icon.classList.toggle('fa-rotate-180');
        }

        // Initialiser certaines FAQ comme ouvertes
        document.addEventListener('DOMContentLoaded', function() {
            const firstFAQ = document.querySelector('.faq-item');
            if (firstFAQ) {
                toggleFAQ(firstFAQ);
            }
        });
    </script>
</body>
</html>
