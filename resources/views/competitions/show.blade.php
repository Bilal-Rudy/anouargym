@extends('layouts.app')

@section('title', 'Détails de la compétition')

@section('content')
<div class="container mt-4">

    <h2 class="mb-3">{{ $competition->title }}</h2>

    <!-- Image -->
    @if($competition->image)
        <img src="{{ $competition->image }}" alt="Image" class="img-fluid mb-3"
             style="max-width: 300px; border-radius: 10px;">
    @else
        <p>Aucune image disponible.</p>
    @endif

    <!-- Details -->
    <p><strong>Description :</strong> {{ $competition->description ?? '---' }}</p>
    <p><strong>Date :</strong> {{ $competition->date }}</p>
    <p><strong>Lieu :</strong> {{ $competition->location ?? '---' }}</p>
    <p><strong>Status :</strong> 
        @if($competition->status == 'active')
            <span class="badge bg-success">Active</span>
        @else
            <span class="badge bg-danger">Fermée</span>
        @endif
    </p>

    <!-- Buttons -->
    <a href="{{ route('competitions.index') }}" class="btn btn-secondary">Retour</a>
                @auth
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('competitions.edit', $competition) }}" class="btn btn-primary">Modifier</a>

    <form action="{{ route('competitions.destroy', $competition) }}" method="POST" class="d-inline"
          onsubmit="return confirm('Supprimer cette compétition ?');">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Supprimer</button>
    </form>
        @endif
@endauth

</div>
@endsection
