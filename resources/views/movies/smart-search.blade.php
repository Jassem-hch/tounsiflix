@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="smart-search-header text-center mb-5">
                <h1 class="display-5 fw-bold">
                    <i class="fas fa-search-plus"></i> Recherche Intelligente
                </h1>
                <p class="lead">
                    Décrivez ce dont vous vous souvenez, même vaguement
                </p>
            </div>

            <!-- Interface de recherche avancée -->
            <div class="card film-finder-card shadow-lg">
                <div class="card-body p-4">
                    @include('films.partials._search-interface')
                </div>
            </div>

            <!-- Résultats en direct -->
            <div id="liveResultsContainer" class="mt-4"></div>

            <!-- Communauté d'aide -->
            @include('films.partials._community-help')
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/film-finder.js') }}"></script>
@endpush
@endsection
