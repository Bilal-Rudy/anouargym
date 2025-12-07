@extends('layouts.app')

@section('title', 'Add New Member')

@section('content')

<div class="container">
    <h2 class="mb-4">➕ Ajouter un nouveau membre</h2>
    

    <form action="{{ route('admin.members.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
        @csrf

        <!-- Image -->
        <div class="mb-3">
            <label class="form-label">Profile Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <!-- Name -->
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <!-- Gender -->
        <div class="mb-3">
            <label class="form-label">Genre</label>
            <select name="gender" class="form-control">
                <option value="">Select Genre</option>
                <option value="male">Homme</option>
                <option value="female">Femme</option>
            </select>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <!-- Phone -->
        <div class="mb-3">
            <label class="form-label">Telephone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <!-- Age -->
        <div class="mb-3">
            <label class="form-label">Date de naissance</label>
            <input type="number" name="age" class="form-control" required>
        </div>

        <!-- Registration Date -->
        <div class="mb-3">
            <label class="form-label">Date d'inscription</label>
            <input type="date" name="registration_date" class="form-control" required>
        </div>

        <!-- Renewal Date -->
        <div class="mb-3">
            <label class="form-label">Date de renouvellement</label>
            <input type="date" name="renewal_date" class="form-control">
        </div>

        <!-- End Date -->
        <div class="mb-3">
            <label class="form-label">Date de fin</label>
            <input type="date" name="end_date" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Sauvegarder</button>
        <a href="{{ route('admin.members.index') }}" class="btn btn-secondary ">⬅️ Retour</a>
    </form>
</div>

@endsection
