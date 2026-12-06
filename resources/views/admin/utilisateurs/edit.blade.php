@extends('admin.layout')

@section('titre', 'Modifier un utilisateur')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.utilisateurs') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Utilisateurs</a>
    <div class="d-flex align-items-center gap-3 mt-2">
        <x-avatar :user="$utilisateur" />
        <h1 class="h3 mb-0">{{ $utilisateur->nom_affiche }}</h1>
    </div>
</div>
<form action="{{ route('admin.utilisateur.update', $utilisateur->id) }}" method="POST" class="surface p-4 p-md-5" style="max-width: 900px">
    @csrf
    @method('PUT')
    @include('admin.utilisateurs.form', ['utilisateur' => $utilisateur])
    <div class="d-flex justify-content-end gap-2 mt-4 pt-4 border-top">
        <a href="{{ route('admin.utilisateurs') }}" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary px-4">Mettre à jour</button>
    </div>
</form>
@endsection
