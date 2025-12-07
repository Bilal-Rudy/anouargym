@extends('layouts.app')

@section('content')
@php
use Carbon\Carbon;

// Renewal date → foqach khls l’abonnement
$paidDate = Carbon::parse($member->renewal_date);

// End date → foqach atsalal
$endDate = Carbon::parse($member->end_date);

// حساب الأشهر الفعلية المدفوعة
$months_paid = $paidDate->diffInMonths($endDate);

// Tarikh aujourd'hui
$today = Carbon::now();

// حساب الفرق بالشهور كرقم صحيح
$diffInMonths = intval($today->diffInMonths($endDate, false));
$diffInMonths = $diffInMonths > 0 ? $diffInMonths : 0;

// حساب الفرق بالأيام بعد خصم الأشهر الكاملة كرقم صحيح
$diffInDays = intval($today->copy()->addMonths($diffInMonths)->diffInDays($endDate));
$diffInDays = $diffInDays > 0 ? $diffInDays : 0;
@endphp

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg rounded-4 border-0 p-4 text-center">

                <!-- Profile Image -->
                @if($member->image)
                    <img src="{{ asset('storage/' . $member->image) }}" alt="Profile Image" class="rounded-circle mb-3" style="width:120px; height:120px; object-fit:cover;">
                @else
                    <img src="{{ asset('storage/members/placeholder1.jpg') }}" alt="No Image" class="rounded-circle mb-3" style="width:120px; height:120px; object-fit:cover;">
                @endif

                <!-- Name -->
                <h2 class="fw-bold mb-2">{{ $member->name }}</h2>

                <!-- Gender -->
                <p class="text-muted mb-3"><strong>Genre:</strong> 
                {{ $member->gender === 'male' ? 'Homme' : ($member->gender === 'female' ? 'Femme' : 'N/A') }}
                </p>

                <!-- Email & Phone -->
                <div class="mb-4">
                    <p class="mb-1"><strong>Email:</strong> {{ $member->email }}</p>
                    <p class="mb-0"><strong>Telephone:</strong> {{ $member->phone }}</p>
                </div>

                <!-- Other info -->
                <ul class="list-group list-group-flush mb-4 text-start">
                    <li class="list-group-item"><strong>Date de naissance:</strong> {{ $member->age }}</li>
                    <li class="list-group-item"><strong>Date d'inscription:</strong> {{ $member->registration_date }}</li>
                    <li class="list-group-item"><strong>Date de renouvellement:</strong> {{ $member->renewal_date ?? 'N/A' }}</li>
                    <li class="list-group-item"><strong>Date de fin:</strong> {{ $member->end_date }}</li>
                    <li class="list-group-item"><strong>Mois Payés:</strong> {{ $months_paid }}</li>
                    <li class="list-group-item"><strong>Abonnement restant:</strong> {{ $diffInMonths }} months et {{ $diffInDays }} jours</li>
                </ul>

                <!-- Buttons -->
                
                    @auth
                    @if(auth()->user()->role === 'admin')
                    <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('admin.members.edit', $member->id) }}" class="btn btn-warning">✏️ Modifier</a>
                    
                    <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">🗑️ Supprimer</button>
                    </form>
                       <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">🔙 Retour</a>
                </div>
                        @endif
@endauth

                 
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}
</style>
@endsection
