@extends('admin.layout')

@section('titre', 'Nouvel utilisateur')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.utilisateurs') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Utilisateurs</a>
    <h1 class="h3 mt-2 mb-0">Créer un utilisateur</h1>
</div>
<form action="{{ route('admin.utilisateur.store') }}" method="POST" class="surface p-4 p-md-5" style="max-width: 900px">
    @csrf
    @include('admin.utilisateurs.form', ['utilisateur' => null])
    <div class="d-flex justify-content-end gap-2 mt-4 pt-4 border-top">
        <a href="{{ route('admin.utilisateurs') }}" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary px-4">Créer</button>
    </div>
</form>
@endsection
