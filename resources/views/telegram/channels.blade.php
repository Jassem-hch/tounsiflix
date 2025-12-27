<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Canaux Telegram - Tounsiflix' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #141414;
            color: white;
        }

        .channel-card {
            background: rgba(30, 30, 30, 0.9);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border: 2px solid rgba(0, 136, 204, 0.3);
            transition: all 0.3s;
        }

        .channel-card:hover {
            transform: translateY(-5px);
            border-color: #0088cc;
            box-shadow: 0 10px 20px rgba(0, 136, 204, 0.2);
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="container py-5">
        <h1 class="mb-4">
            <i class="fab fa-telegram me-3"></i>Canaux Telegram Vérifiés
        </h1>

        <div class="row">
            @foreach($channels as $channel)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="channel-card text-center">
                    <div class="mb-3">
                        <i class="fab fa-telegram fa-3x text-info"></i>
                    </div>
                    <h5 class="mb-2">{{ $channel }}</h5>
                    <p class="text-muted small mb-3">Films HD gratuits</p>
                    <a href="https://t.me/{{ $channel }}"
                       target="_blank"
                       class="btn btn-outline-info btn-sm">
                        <i class="fab fa-telegram me-1"></i> Rejoindre
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="alert alert-info mt-4">
            <i class="fas fa-info-circle me-2"></i>
            Ces canaux sont régulièrement vérifiés pour la qualité et la sécurité des contenus.
        </div>
    </div>

    @include('partials.footer')
</body>
</html>
