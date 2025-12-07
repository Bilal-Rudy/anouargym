@extends('layouts.app')

@section('content')
@auth
    @if(auth()->user()->role === 'admin')
<div class="container">
    <h2>Modifier la Compétition</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('competitions.update', $competition->id) }}" method="POST"  enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $competition->title) }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ old('description', $competition->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" value="{{ old('date', $competition->date) }}" required>
        </div>

        <div class="mb-3">
            <label>Lieu</label>
            <input type="text" name="location" class="form-control" value="{{ old('location', $competition->location) }}">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ old('status', $competition->status)=='active'?'selected':'' }}>Active</option>
                <option value="closed" {{ old('status', $competition->status)=='closed'?'selected':'' }}>Closed</option>
            </select>
        </div>

        <div class="mb-3">
    <label>Image (optionnel)</label>
    <input type="file" name="image" class="form-control">
    @if(isset($competition) && $competition->image)
        <p class="mt-2">Image actuelle :</p>
        <img src="{{ $competition->image }}" alt="Image" style="max-width: 200px; max-height: 150px;">
    @endif
</div>


        <button class="btn btn-warning">Modifier</button>
        <a href="{{ route('competitions.index') }}" class="btn btn-secondary">⬅ Retour</a>
    </form>
</div>
    @else
        <h1 class="text-center text-danger py-5">403 - Accès refusé</h1>
    @endif
@endauth
@endsection
