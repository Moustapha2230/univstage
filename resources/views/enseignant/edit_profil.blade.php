@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow p-4 bg-white">
        <h3 class="mb-4 text-success">Modifier le profil</h3>
        <form action="{{ route('enseignant.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control" value="{{ $enseignant->nom }}">
            </div>
            <div class="mb-3">
                <label>Prénom</label>
                <input type="text" name="prenom" class="form-control" value="{{ $enseignant->prenom }}">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ $enseignant->email }}">
            </div>
            <div class="mb-3">
                <label>Spécialité</label>
                <input type="text" name="specialite" class="form-control" value="{{ $enseignant->specialite }}">
            </div>

            <button type="submit" class="btn btn-success">Enregistrer</button>
        </form>
    </div>
</div>
@endsection
