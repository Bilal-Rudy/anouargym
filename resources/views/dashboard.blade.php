@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<h2 class="mb-4">📊 Tableau de bord</h2>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Nombre total des membres</h5>
                <p class="card-text fs-4">{{ $totalMembers }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Nouveaux membres aujourd'hui</h5>
                <p class="card-text fs-4">{{ $newToday }}</p>
            </div>
        </div>
    </div>

    {{-- 🔥 New: Expired Members Count --}}
    <div class="col-md-4">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title">Abonnements expirés</h5>
                <p class="card-text fs-4">{{ $expiredCount }}</p>
            </div>
        </div>
    </div>
</div>

{{-- 🔥 Latest Members --}}
<h4>Les 5 derniers membres</h4>
<table class="table table-bordered table-hover bg-white shadow-sm mb-5">
    <thead class="table-dark">
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($latestMembers as $member)
        <tr>
            <td>{{ $member->name }}</td>
            <td>{{ $member->email }}</td>
            <td>{{ $member->phone }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- 🔥 Latest 5 Expired Members --}}
<h4 class="mt-4 text-danger">Membres récemment expirés</h4>
<table class="table table-bordered table-hover bg-white shadow-sm">
    <thead class="table-danger">
        <tr>
            <th>Nom</th>
            <th>Date d'expiration</th>
            <th>Téléphone</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($expiredMembers as $member)
        <tr>
            <td>{{ $member->name }}</td>
            <td>{{ $member->end_date }}</td>
            <td>{{ $member->phone }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-center">Aucun abonnement expiré 🎉</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
