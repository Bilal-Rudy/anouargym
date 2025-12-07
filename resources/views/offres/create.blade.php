@extends('layouts.app')

@section('content')

@auth
    @if(auth()->user()->role === 'admin')

        <div class="container py-4">
            <div class="card shadow-lg p-4">
                <h3 class="fw-bold text-success mb-3">Ajouter une nouvelle offre</h3>

                <form action="{{ route('offres.store') }}" method="POST">
                    @csrf
            <div class="mb-3">
                <label class="form-label">Titre</label>
                <input type="text" name="titre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Durée (mois)</label>
                <input type="number" name="duree_mois" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Prix</label>
                <input type="number" name="prix" class="form-control" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Prix Tapis Roulant</label>
                <input type="number" name="prix_tapis_roulant" class="form-control" step="0.01">
            </div>

            <div class="mb-3">
                <label class="form-label">Genre</label>
                <select name="genre" class="form-select" required>
                    <option value="">-- Choisir --</option>
                    <option value="homme">Homme</option>
                    <option value="femme">Femme</option>
                </select>
            </div>

            <button class="btn btn-success">💾 Ajouter</button>
            <a href="{{ route('offres.index') }}" class="btn btn-secondary ">⬅️ Retour</a>
                </form>
            </div>
        </div>

    @else
        <script>window.location.href = "{{ route('home') }}";</script>
    @endif
@else
    <script>window.location.href = "{{ route('home') }}";</script>
@endauth

@endsection