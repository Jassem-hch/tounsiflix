{{-- resources/views/films/community.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-hands-helping"></i> Aide Communautaire
                    </h4>
                </div>
                <div class="card-body">
                    <p class="lead">
                        Aidez d'autres cinéphiles à retrouver leurs films perdus!
                    </p>

                    <!-- Formulaire pour poser une question -->
                    <div class="mb-4">
                        <form id="askCommunityForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Vous cherchez quel film?</label>
                                <textarea class="form-control"
                                          name="description"
                                          rows="3"
                                          placeholder="Décrivez ce dont vous vous souvenez...
Exemple: 'Un film où un homme perd sa mémoire et trouve des post-it partout'"
                                          required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-question-circle"></i> Demander à la communauté
                            </button>
                        </form>
                    </div>

                    <!-- Requêtes récentes -->
                    <h5 class="mt-4 mb-3">Requêtes récentes:</h5>
                    <div id="communityRequests" class="list-group">
                        <!-- Chargé via AJAX -->
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Statistiques -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Statistiques</h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="display-4 text-primary" id="resolutionRate">0%</div>
                        <p class="text-muted">Taux de résolution</p>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="h3" id="openRequests">0</div>
                            <small class="text-muted">Requêtes ouvertes</small>
                        </div>
                        <div class="col-6">
                            <div class="h3" id="solvedRequests">0</div>
                            <small class="text-muted">Résolues</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top contributeurs -->
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Top Aideurs</h5>
                </div>
                <div class="card-body">
                    <div id="topHelpers">
                        <!-- Chargé via AJAX -->
                        <p class="text-center text-muted">Chargement...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Charger les requêtes
    loadCommunityRequests();
    loadStats();

    // Formulaire de demande
    document.getElementById('askCommunityForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('/api/community/ask', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Votre demande a été envoyée à la communauté!');
                this.reset();
                loadCommunityRequests();
                loadStats();
            }
        });
    });
});

function loadCommunityRequests() {
    fetch('/api/community/requests')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('communityRequests');

            if (data.requests.length === 0) {
                container.innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Aucune requête pour le moment. Soyez le premier à demander de l'aide!
                    </div>
                `;
                return;
            }

            let html = '';
            data.requests.forEach(request => {
                html += `
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">${request.description.substring(0, 100)}...</h6>
                        <small class="text-muted">${request.created_at}</small>
                    </div>
                    <p class="mb-1 small">
                        <i class="fas fa-user"></i> ${request.user}
                        <span class="ms-2">
                            <i class="fas fa-comments"></i> ${request.response_count} réponses
                        </span>
                    </p>
                    <button class="btn btn-sm btn-outline-primary" onclick="viewRequest(${request.id})">
                        <i class="fas fa-eye"></i> Voir et aider
                    </button>
                </div>
                `;
            });

            container.innerHTML = html;
        });
}

function loadStats() {
    fetch('/api/community/stats')
        .then(response => response.json())
        .then(data => {
            document.getElementById('resolutionRate').textContent = data.resolution_rate + '%';
            document.getElementById('openRequests').textContent = data.open_requests;
            document.getElementById('solvedRequests').textContent = data.solved_requests;
        });
}

function viewRequest(requestId) {
    window.location.href = `/films/request/${requestId}`;
}
</script>
@endpush
@endsection
