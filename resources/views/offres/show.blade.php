@extends('layouts.app')

@section('content')
<style>
    .offre-detail {
        background-color: #f0f4f8;
        padding: 40px 20px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: bold;
        color: #007bff;
        margin-bottom: 25px;
    }

    .info-label {
        font-weight: bold;
        color: #333;
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }
</style>

<div class="container my-5">
    <div class="offre-detail">
        <h2 class="text-center section-title">{{ $offre->titre }}</h2>

        <div class="mb-3">
            <span class="info-label">Spécialité :</span> {{ $offre->specialite ?? 'Non spécifiée' }}
        </div>
        <div class="mb-3">
            <span class="info-label">Lieu :</span> {{ $offre->lieu }}
        </div>
        <div class="mb-3">
            <span class="info-label">Date de début :</span> {{ $offre->date_debut }}
        </div>
        <div class="mb-3">
            <span class="info-label">Date de fin :</span> {{ $offre->date_fin }}
        </div>
        <div class="mb-3">
            <span class="info-label">Description :</span> {{ $offre->description }}
        </div>

        <hr>

        <h4 class="section-title">Entreprise</h4>
        <div class="mb-3">
            <span class="info-label">Nom :</span> {{ $offre->entreprise->nom ?? 'Inconnue' }}
        </div>
        <div class="mb-3">
            <span class="info-label">Adresse :</span> {{ $offre->entreprise->adresse ?? 'Non spécifiée' }}
        </div>
        <div class="mb-3">
            <span class="info-label">Email :</span> {{ $offre->entreprise->email ?? 'Non disponible' }}
        </div>

        <hr>

        <h4 class="section-title">Postuler à cette offre</h4>

        <form action="{{ route('etudiant.candidature.envoyer') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="offre_id" value="{{ $offre->id }}">

            <div class="mb-3">
                <label for="cv" class="form-label">CV (PDF uniquement)</label>
                <input type="file" name="cv" class="form-control" accept=".pdf" required>
            </div>

            <div class="mb-3">
                <label for="motivation" class="form-label">Lettre de motivation</label>
                <textarea name="motivation" class="form-control" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Envoyer ma candidature</button>
        </form>
    </div>
</div>
@endsection

