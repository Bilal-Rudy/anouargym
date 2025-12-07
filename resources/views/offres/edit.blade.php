@extends('layouts.app')

@section('content')

@auth
    @if(auth()->user()->role === 'admin')

    <div class="container py-4">
        <div class="card shadow-lg p-4">
            <h3 class="fw-bold text-warning mb-3">Modifier l’offre</h3>

            <form action="{{ route('offres.update', $offre) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" name="titre" value="{{ $offre->titre }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control">{{ $offre->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Durée (mois)</label>
                    <input type="number" name="duree_mois" value="{{ $offre->duree_mois }}" class="form-control" min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prix</label>
                    <input type="number" name="prix" value="{{ $offre->prix }}" class="form-control" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prix Tapis Roulant</label>
                    <input type="number" name="prix_tapis_roulant" value="{{ $offre->prix_tapis_roulant }}" class="form-control" step="0.01">
                </div>

                <div class="mb-3">
                    <label class="form-label">Genre</label>
                    <select name="genre" class="form-select" required>
                        <option value="homme" {{ $offre->genre == 'homme' ? 'selected' : '' }}>Homme</option>
                        <option value="femme" {{ $offre->genre == 'femme' ? 'selected' : '' }}>Femme</option>
                    </select>
                </div>

                <button class="btn btn-warning">💾 Mettre à jour</button>
                <a href="{{ route('offres.index') }}" class="btn btn-secondary">⬅ Retour</a>
            </form>
        </div>
    </div>

    @else
        <h1 class="text-center text-danger py-5">403 - Accès refusé</h1>
    @endif
@endauth

@endsection
