@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f0f4f8;
    }

    .offre-card {
        border-radius: 12px;
        background-color: white;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
        padding: 20px;
        height: 100%;
    }

    .offre-card:hover {
        transform: translateY(-5px);
    }

    .offre-title {
        font-size: 1.25rem;
        font-weight: bold;
        color: #007bff;
    }

    .offre-info {
        margin-bottom: 10px;
        font-size: 0.95rem;
    }

    .btn-postuler {
        background-color: #007bff;
        color: white;
        border: none;
    }

    .btn-postuler:hover {
        background-color: #0056b3;
    }

    .filter-box {
        background-color: #ffffff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
    }
</style>

<div class="container my-5">
    <h2 class="text-center mb-4">Trouver un stage</h2>

    {{-- 🔍 Filtres --}}
    <form method="GET" action="{{ route('etudiant.trouver_stage') }}" class="row filter-box">
        <div class="col-md-5">
            <label class="form-label">Spécialité</label>
            <select name="specialite" class="form-select">
                <option value="">-- Toutes les spécialités --</option>
                @foreach ($specialites as $spec)
                    <option value="{{ $spec }}" {{ request('specialite') == $spec ? 'selected' : '' }}>
                        {{ $spec }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-5">
            <label class="form-label">Lieu</label>
            <select name="lieu" class="form-select">
                <option value="">-- Tous les lieux --</option>
                @foreach ($lieux as $lieu)
                    <option value="{{ $lieu }}" {{ request('lieu') == $lieu ? 'selected' : '' }}>
                        {{ $lieu }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Rechercher</button>
        </div>
    </form>

    {{-- 📦 Cartes des offres --}}
    <div class="row">
        @forelse ($offres as $offre)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="offre-card h-100">
                    <div class="offre-title">{{ $offre->titre }}</div>
                    <div class="offre-info"><strong>Spécialité :</strong> {{ $offre->specialite ?? 'Non spécifiée' }}</div>
                    <div class="offre-info"><strong>Lieu :</strong> {{ $offre->lieu }}</div>
                    <div class="offre-info"><strong>Date début :</strong> {{ $offre->date_debut }}</div>
                    <div class="offre-info"><strong>Date fin :</strong> {{ $offre->date_fin }}</div>
                    <div class="offre-info"><strong>Entreprise :</strong> {{ $offre->entreprise->nom ?? 'N/A' }}</div>

                    <div class="mt-3">
                        <a href="{{ route('etudiant.offres.show', $offre->id) }}" class="btn btn-postuler w-100">Voir et postuler</a>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-warning">Aucune offre disponible pour le moment.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection







