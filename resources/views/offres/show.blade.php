@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-lg p-4">
        <h2 class="fw-bold">{{ $offre->titre }}</h2>
        <p>{{ $offre->description }}</p>
        <p><strong>Durée :</strong> {{ $offre->duree_mois }} mois</p>
        <p><strong>Prix :</strong> {{ $offre->prix }} DH</p>
        <p><strong>Prix avec tapis roulant :</strong> {{ $offre->prix_tapis_roulant }} DH</p>

        <div class="mt-3">
            @auth
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('offres.edit', $offre) }}" class="btn btn-warning">Modifier</a>

        <form action="{{ route('offres.destroy', $offre) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('Supprimer ?')">
                Supprimer
            </button>
        </form>
    @endif
@endauth


            <a href="{{ route('offres.index') }}" class="btn btn-secondary">⬅ Retour</a>
        </div>
    </div>
</div>
@endsection
