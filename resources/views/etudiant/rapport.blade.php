@extends('layouts.app')

@section('title', 'Soumettre un rapport')

@section('content')
<x-page-header titre="Soumettre un rapport de stage" sous-titre="Votre enseignant encadrant recevra une notification dès l'envoi." :fil="['Espace étudiant' => route('etudiant.profil'), 'Soumettre un rapport' => null]" />

<div class="container" style="max-width: 760px">
    <div class="surface p-4 p-md-5">
        <form action="{{ route('etudiant.rapport.envoyer') }}" method="POST" enctype="multipart/form-data" data-loading>
            @csrf
            <div class="mb-4">
                <label class="form-label" for="enseignant_email">Email de l'enseignant encadrant</label>
                <div class="input-icon">
                    <i class="bi bi-envelope"></i>
                    <input type="email" id="enseignant_email" name="enseignant_email" value="{{ old('enseignant_email') }}" class="form-control @error('enseignant_email') is-invalid @enderror" placeholder="ex : prof@univ.tn" required>
                </div>
                @error('enseignant_email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                <div class="form-text">L'enseignant doit avoir un compte sur UnivStage.</div>
            </div>
            <div class="mb-4">
                <label class="form-label">Fichier du rapport (PDF, 2 Mo max)</label>
                <label class="dropzone d-block">
                    <input type="file" name="rapport" accept=".pdf" required>
                    <i class="bi bi-file-earmark-arrow-up fs-1 text-primary"></i>
                    <div class="fw-semibold mt-2" data-file-name>Glissez votre rapport ici ou cliquez pour choisir</div>
                    <div class="small text-muted">Format PDF uniquement</div>
                </label>
                @error('rapport')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex flex-column flex-sm-row gap-2 justify-content-between">
                <a href="{{ route('etudiant.rapports') }}" class="btn btn-ghost">Voir mes rapports</a>
                <button type="submit" class="btn btn-primary px-5"><i class="bi bi-send me-2"></i>Soumettre</button>
            </div>
        </form>
    </div>
</div>
@endsection
