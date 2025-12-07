@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Liste des Compétitions</h2>
@auth
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('competitions.create') }}" class="btn btn-primary mb-4">Ajouter une compétition</a>
        @endif
@endauth

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

       @if($competitions->isEmpty())
        <p class="text-center text-muted fs-5">Aucune compétition maintenant .</p>
        @else
    <div class="row">
        @forelse($competitions as $competition)
            <div class="col-md-4 mb-4">

                <div class="card shadow-sm" style="border-radius: 10px;">
                     <a href="{{ route('competitions.show', $competition->id) }}" class="text-decoration-none text-dark">

                    <!-- Image -->
                    @if($competition->image)
                        <img src="{{ $competition->image }}" 
                             class="card-img-top" 
                             style="height: 200px; object-fit: cover; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" 
                             style="height: 200px; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                            <span class="text-muted">Aucune image</span>
                        </div>
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $competition->title }}</h5>
                        <p>{{ $competition->description }}</p>

                        <p class="card-text mb-1"><strong>Date:</strong> {{ $competition->date }}</p>
                        <p class="card-text mb-1"><strong>Lieu:</strong> {{ $competition->location ?? '-' }}</p>

                        <p class="mt-2">
                            @if($competition->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Fermée</span>
                            @endif
                        </p>

                        <!-- Buttons -->
                       
                        

                    </div>
                      </a>
                </div>


            </div>
        @empty

            <div class="col-12 text-center">
                <p class="text-muted">Aucune compétition trouvée.</p>
            </div>

        @endforelse
    </div>
    @endif
   

</div>
@endsection
