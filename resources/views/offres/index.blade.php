@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="text-center mb-4 fw-bold">Nos Offres</h1>

    <!-- Bouton ajouter + filtrage -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <!-- Filtrage -->
        <div>
            <a href="{{ route('offres.index') }}" 
               class="btn btn-outline-secondary mx-1 {{ is_null(request('genre')) ? 'active' : '' }}">
                ⚪ Tous
            </a>

            <a href="{{ route('offres.index', ['genre' => 'homme']) }}" 
               class="btn btn-primary mx-1 {{ request('genre') == 'homme' ? 'active' : '' }}">
                🔵 Hommes
            </a>

            <a href="{{ route('offres.index', ['genre' => 'femme']) }}" 
               class="btn btn-danger mx-1 {{ request('genre') == 'femme' ? 'active' : '' }}">
                🔴 Femmes
            </a>
        </div>

        <!-- Bouton Ajouter une offre -->
        <!-- Bouton Ajouter une offre (visible uniquement pour admin) -->
@auth
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('offres.create') }}" class="btn btn-success fw-bold shadow">
            ➕ Ajouter une offre
        </a>
    @endif
@endauth

    </div>

    <div class="row">
        @foreach($offres as $offre)
            <div class="col-md-4 mb-4">
                <a href="{{ route('offres.show', $offre) }}" class="text-decoration-none text-dark">
                    <div class="card shadow-lg border-0 h-100 hover-shadow position-relative" style="transition: 0.3s;">

                        <!-- Petit badge élégant -->
                        <div class="genre-badge position-absolute top-0 start-0 m-2 px-2 py-1 rounded text-white fw-bold"
                             style="background-color: {{ $offre->genre == 'homme' ? '#0d6efd' : '#dc3545' }}; font-size:0.8rem;">
                            {{ $offre->genre == 'homme' ? 'Homme' : 'Femme' }}
                        </div>

                        <div class="card-body text-center pt-5">
                            <h4 class="card-title fw-bold">{{ $offre->titre }}</h4>
                            <p class="card-text text-muted">{{ $offre->description }}</p>

                            <p class="text-primary fw-bold">
                                Prix: {{ $offre->prix }} DH / {{ $offre->duree_mois }} mois
                            </p>

                            <p class="text-success fw-bold">
                                Prix Tapis Roulant: {{ $offre->prix_tapis_roulant ?? 0 }} DH
                            </p>
                        </div>

                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>

<style>
.hover-shadow:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.btn.active {
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    transform: scale(1.05);
}

.genre-badge {
    transition: transform 0.2s;
}

.genre-badge:hover {
    transform: scale(1.1);
}
</style>
@endsection
