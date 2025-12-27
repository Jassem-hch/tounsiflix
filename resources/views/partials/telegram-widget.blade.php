<!-- Widget Telegram pour inclusion dans d'autres pages -->
<div class="telegram-widget mt-4">
    <div class="card bg-dark text-white">
        <div class="card-header bg-primary">
            <h5 class="mb-0">
                <i class="fab fa-telegram"></i> Assistant Films sur Telegram
            </h5>
        </div>
        <div class="card-body">
            <p>
                <i class="fas fa-robot"></i> Notre bot vous aide à trouver n'importe quel film, 24h/24!
            </p>

            <div class="row align-items-center">
                <div class="col-md-8">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            Recherche par description
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            Suggestions personnalisées
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            Communauté d'entraide
                        </li>
                        <li>
                            <i class="fas fa-check text-success"></i>
                            Gratuit et sans publicité
                        </li>
                    </ul>
                </div>
                <div class="col-md-4 text-center">
                    <!-- QR Code vers le bot -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=https://t.me/tounsiflix_bot&format=png&bgcolor=1a1a1a&color=ffffff&qzone=1"
                         alt="Scanner pour Telegram"
                         class="img-fluid rounded">
                    <p class="small mt-2">Scanner pour démarrer</p>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="https://t.me/tounsiflix_bot"
                   class="btn btn-telegram"
                   style="background: linear-gradient(45deg, #0088cc, #00aced); color: white; border: none;"
                   target="_blank">
                    <i class="fab fa-telegram"></i> Ouvrir @tounsiflix_bot
                </a>
                <button class="btn btn-outline-light ms-2" onclick="copyTelegramLink()">
                    <i class="fas fa-copy"></i> Copier le lien
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.btn-telegram {
    padding: 10px 20px;
    font-weight: bold;
    transition: all 0.3s;
}
.btn-telegram:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 136, 204, 0.3);
}
</style>

<script>
function copyTelegramLink() {
    navigator.clipboard.writeText("https://t.me/tounsiflix_bot");

    // Feedback visuel
    const btn = event.target.closest('button');
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check"></i> Copié!';
    btn.classList.remove('btn-outline-light');
    btn.classList.add('btn-success');

    setTimeout(() => {
        btn.innerHTML = originalHTML;
        btn.classList.remove('btn-success');
        btn.classList.add('btn-outline-light');
    }, 2000);
}
</script>
