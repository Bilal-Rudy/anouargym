@extends('layouts.app')

@section('content')
@auth
    @if(auth()->user()->role === 'admin')
<div class="container">
    <h2>Ajouter une Compétition</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('competitions.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Titre</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>
    </div>

    <div class="mb-3">
        <label>Lieu</label>
        <input type="text" name="location" class="form-control" value="{{ old('location') }}">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="active" {{ old('status')=='active'?'selected':'' }}>Active</option>
            <option value="closed" {{ old('status')=='closed'?'selected':'' }}>Closed</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Image (optionnel)</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-success">Ajouter</button>
    <a href="{{ route('competitions.index') }}" class="btn btn-secondary ">⬅️ Retour</a>
</form>

</div>
    @else
        <script>window.location.href = "{{ route('home') }}";</script>
    @endif
@else
    <script>window.location.href = "{{ route('home') }}";</script>
@endauth
@endsection
