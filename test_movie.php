<?php

// ================================
// CONFIGURATION
// ================================
$apiKey = 'TA_CLE_API_TMDB_ICI'; // 🔴 remplace par ta vraie clé TMDB
$baseUrl = 'https://api.themoviedb.org/3';
$language = 'fr-FR';

// ================================
// URL API (films populaires)
// ================================
$url = $baseUrl . '/movie/popular?' . http_build_query([
    'api_key'  => $apiKey,
    'language' => $language,
    'page'     => 1,
]);

// ================================
// CONTEXTE (éviter problèmes SSL)
// ================================
$context = stream_context_create([
    'ssl' => [
        'verify_peer'      => false,
        'verify_peer_name' => false,
    ],
    'http' => [
        'header'  => "Accept: application/json\r\n",
        'timeout' => 20,
    ],
]);

// ================================
// APPEL API
// ================================
$response = file_get_contents($url, false, $context);

if ($response === false) {
    die('❌ Erreur : impossible de contacter TMDB');
}

$data = json_decode($response, true);

if (!isset($data['results'])) {
    die('❌ Réponse invalide de TMDB');
}

// ================================
// AFFICHAGE HTML SIMPLE
// ================================
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Test TMDB - Films Populaires</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #141414;
            color: #fff;
            padding: 20px;
        }
        h1 {
            color: #e50914;
        }
        .movies {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 20px;
        }
        .movie {
            background: #1f1f1f;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
        }
        .movie img {
            width: 100%;
            border-radius: 4px;
        }
        .movie h3 {
            font-size: 14px;
            margin: 10px 0 0;
        }
    </style>
</head>
<body>

<h1>🎬 Films populaires (TMDB)</h1>

<div class="movies">
    <?php foreach ($data['results'] as $movie): ?>
        <div class="movie">
            <?php if ($movie['poster_path']): ?>
                <img src="https://image.tmdb.org/t/p/w300<?= $movie['poster_path'] ?>" alt="">
            <?php else: ?>
                <img src="https://via.placeholder.com/300x450?text=No+Image" alt="">
            <?php endif; ?>
            <h3><?= htmlspecialchars($movie['title']) ?></h3>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
