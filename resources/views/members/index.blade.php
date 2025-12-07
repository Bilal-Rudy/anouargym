@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="text-center mb-4 fw-bold text-primary">Membres</h2>

    <!-- Search bar + Ajouter button -->
    <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
        <form method="GET" action="{{ route('admin.members.index') }}" class="d-flex w-50 gap-2">
            <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-outline-primary">🔍</button>
        </form>
        <a href="{{ route('admin.members.create') }}" class="btn btn-primary">➕ Ajouter un membre</a>
    </div>

    <!-- Filter buttons -->
    <div class="mb-3">
        <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary btn-sm {{ request('gender') == null ? 'active' : '' }}">Tous</a>
        <a href="{{ route('admin.members.index', ['gender' => 'male']) }}" class="btn btn-outline-primary btn-sm {{ request('gender') == 'male' ? 'active' : '' }}">Hommes</a>
        <a href="{{ route('admin.members.index', ['gender' => 'female']) }}" class="btn btn-outline-danger btn-sm {{ request('gender') == 'female' ? 'active' : '' }}">Femmes</a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Photo</th>
                    <th>Nom</th>
                    <th>Genre</th>
                    <th>Email</th>
                    <th>Telephone</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                    <tr class="clickable-row" data-href="{{ route('admin.members.show', $member->id) }}">
                        <td>
                            @if($member->image)
                                <img src="{{ asset('storage/' . $member->image) }}" alt="Photo" class="rounded-circle" style="width:50px; height:50px; object-fit:cover;">
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>{{ $member->name }}</td>
                        <td>
                        {{ $member->gender === 'male' ? 'Homme' : ($member->gender === 'female' ? 'Femme' : 'N/A') }}
                        </td>

                        <td>{{ $member->email }}</td>
                        <td>{{ $member->phone }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Aucun membre trouvé</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
.clickable-row {
    cursor: pointer;
    transition: background 0.2s ease;
}
.clickable-row:hover {
    background-color: #f1f1f1;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const rows = document.querySelectorAll(".clickable-row");
    rows.forEach(row => {
        row.addEventListener("click", () => {
            window.location = row.dataset.href;
        });
    });
});
</script>
@endsection
