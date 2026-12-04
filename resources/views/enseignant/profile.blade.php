@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow p-4 bg-light">
        <h3 class="mb-4 text-primary">Profil Enseignant</h3>
        <p><strong>Nom :</strong> {{ $enseignant->nom }}</p>
        <p><strong>Prénom :</strong> {{ $enseignant->prenom }}</p>
        <p><strong>Email :</strong> {{ $enseignant->email }}</p>
        <p><strong>Spécialité :</strong> {{ $enseignant->specialite }}</p>

        <a href="{{ route('enseignant.profil.edit') }}" class="btn btn-success mt-3">Modifier le profil</a>
    </div>
</div>
@endsection

