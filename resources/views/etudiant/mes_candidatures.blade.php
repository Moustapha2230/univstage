@extends('layouts.app')

@section('content')
<style>
    .card-custom {
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease-in-out;
    }
    .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
    }
    .badge-status {
        font-size: 0.85rem;
        padding: 5px 10px;
        border-radius: 50px;
    }
    .badge-validee { background-color: #198754; color: white; }
    .badge-refusee { background-color: #dc3545; color: white; }
    .badge-attente { background-color: #ffc107; color: black; }
</style>

<div class="container my-5">
    <h2 class="text-center mb-4 fw-bold text-primary">📄 Mes Candidatures</h2>

    @if($candidatures->isEmpty())
        <div class="alert alert-warning text-center shadow-sm">
            Aucune candidature envoyée pour le moment.
        </div>
    @else
        <div class="row g-4">
            @foreach ($candidatures as $candidature)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-custom h-100 p-3">
                        <div class="card-body">
                            <h5 class="card-title text-primary">
                                {{ $candidature->offre->titre }}
                            </h5>
                            <p class="mb-1"><strong>Lieu :</strong> {{ $candidature->offre->lieu }}</p>
                            <p class="mb-1"><strong>Entreprise :</strong> {{ $candidature->offre->entreprise->nom ?? 'Inconnue' }}</p>
                            <p class="mb-2">
                                <strong>Statut :</strong>
                                @php
                                    $statut = strtolower($candidature->statut);
                                    $class = match($statut) {
                                        'valider', 'validée' => 'badge-validee',
                                        'refuser', 'refusée' => 'badge-refusee',
                                        default => 'badge-attente'
                                    };
                                @endphp
                                <span class="badge badge-status {{ $class }}">{{ ucfirst($candidature->statut) }}</span>
                            </p>
                            <a href="{{ asset('storage/' . $candidature->cv) }}" target="_blank" class="btn btn-outline-dark btn-sm mt-2">
                                <i class="bi bi-eye"></i> Voir CV
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection




