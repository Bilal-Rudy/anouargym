@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')

<div class="container">
    <h2 class="mb-4">✏️ Edit Member</h2>
    <a href="{{ route('admin.members.index') }}" class="btn btn-secondary mb-3">⬅️ Back</a>

    <form action="{{ route('admin.members.update', $member->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
        @csrf
        @method('PUT')

        <!-- Image -->
        <div class="mb-3">
            <label class="form-label">Profile Image</label>
            <input type="file" name="image" class="form-control">
            @if($member->image)
                <img src="{{ asset('storage/' . $member->image) }}" alt="Profile Image" class="mt-2" style="width:100px; height:100px; object-fit:cover;">
            @endif
        </div>

        <!-- Name -->
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" value="{{ $member->name }}" class="form-control" required>
        </div>

        <!-- Gender -->
        <div class="mb-3">
            <label class="form-label">Genre</label>
            <select name="gender" class="form-control">
                <option value="">Select Genre</option>
                <option value="male" {{ $member->gender == 'male' ? 'selected' : '' }}>Homme</option>
                <option value="female" {{ $member->gender == 'female' ? 'selected' : '' }}>Femme</option>
            </select>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ $member->email }}" class="form-control" required>
        </div>

        <!-- Phone -->
        <div class="mb-3">
            <label class="form-label">Telephone</label>
            <input type="text" name="phone" value="{{ $member->phone }}" class="form-control" required>
        </div>

        <!-- Age -->
        <div class="mb-3">
            <label class="form-label">Date de naissance</label>
            <input type="number" name="age" value="{{ $member->age }}" class="form-control" required>
        </div>

        <!-- Registration Date -->
        <div class="mb-3">
            <label class="form-label">Date d'inscription</label>
            <input type="date" name="registration_date" value="{{ $member->registration_date }}" class="form-control" required>
        </div>

        <!-- Renewal Date -->
        <div class="mb-3">
            <label class="form-label">Date de renouvellement</label>
            <input type="date" name="renewal_date" value="{{ $member->renewal_date }}" class="form-control">
        </div>

        <!-- End Date -->
        <div class="mb-3">
            <label class="form-label">Date de fin</label>
            <input type="date" name="end_date" value="{{ $member->end_date }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-warning">Modifier</button>
    </form>
</div>

@endsection
