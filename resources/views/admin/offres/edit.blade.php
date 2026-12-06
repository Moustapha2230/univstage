@extends('admin.layout')

@section('titre', 'Modifier une offre')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.offres') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Offres de stage</a>
    <h1 class="h3 mt-2 mb-1">{{ $offre->titre }}</h1>
    <p class="text-muted mb-0">Publiée par {{ $offre->entreprise->nom_affiche ?? 'entreprise inconnue' }}</p>
</div>
<form method="POST" action="{{ route('admin.offres.update', $offre->id) }}" class="surface p-4 p-md-5" style="max-width: 900px">
    @csrf
    @method('PUT')
    @include('entreprise.offres._form', ['offre' => $offre])
    <div class="d-flex justify-content-end gap-2 mt-4 pt-4 border-top">
        <a href="{{ route('admin.offres') }}" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
    </div>
</form>
@endsection
