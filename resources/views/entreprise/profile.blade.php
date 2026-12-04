@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow p-4 bg-light">
        <h3 class="mb-4 text-primary">Profil Entreprise</h3>
        <p><strong>Nom :</strong> {{ $entreprise->nom }}</p>
        <p><strong>Prénom :</strong> {{ $entreprise->prenom }}</p>
        <p><strong>Email :</strong> {{ $entreprise->email }}</p>
        <p><strong>Domaine de travail :</strong> {{ $entreprise->domaine }}</p>
        <p><strong>Adresse :</strong> {{ $entreprise->adresse }}</p>

        <a href="{{ route('entreprise.profil.edit') }}" class="btn btn-primary mt-3">Modifier le profil</a>
    </div>
</div>
@endsection



