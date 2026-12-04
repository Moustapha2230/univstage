@extends('layouts.app')

@section('content')
<style>
    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #0d6efd;
    }
    .card-text strong {
        color: #333;
    }
    .card {
        border-radius: 15px;
        transition: transform 0.2s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }
    .btn-outline-primary, .btn-outline-danger {
        border-radius: 30px;
    }
</style>

<div class="container my-5">
    <h2 class="text-center mb-4 fw-bold text-primary">🎯 Mes Offres de Stage</h2>

    <div class="text-end mb-4">
        <a href="{{ route('entreprise.offres.create') }}" class="btn btn-success px-4 py-2 rounded-pill">
            <i class="bi bi-plus-circle"></i> Ajouter une offre
        </a>
    </div>

    @if ($offres->isEmpty())
        <div class="alert alert-info text-center shadow-sm">
            Vous n’avez encore publié aucune offre de stage.
        </div>
    @else
        <div class="row g-4">
            @foreach ($offres as $offre)
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100 bg-light">
                        <div class="card-body">
                            <h5 class="card-title">{{ $offre->titre }}</h5>
                            <p class="card-text">
                                <strong>Spécialité :</strong> {{ $offre->specialite }}<br>
                                <strong>Lieu :</strong> {{ $offre->lieu }}<br>
                                <strong>Date :</strong> {{ $offre->date_debut }} - {{ $offre->date_fin }}
                            </p>
                        </div>
                        <div class="card-footer d-flex justify-content-between bg-white border-top-0">
                            <a href="{{ route('entreprise.offres.edit', $offre->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </a>

                            <form action="{{ route('entreprise.offres.destroy', $offre->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression de cette offre ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">
                                    <i class="bi bi-trash3"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection





