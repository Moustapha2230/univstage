@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Liste des Offres de Stage</h2>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Spécialité</th>
                <th>Entreprise</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($offres as $offre)
                <tr>
                    <td>{{ $offre->id }}</td>
                    <td>{{ $offre->titre }}</td>
                    <td>{{ $offre->specialite }}</td>
                    <td>{{ $offre->entreprise->nom ?? 'Non renseigné' }}</td>
                    <td>{{ $offre->date_debut }} → {{ $offre->date_fin }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
