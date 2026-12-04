@extends('layouts.app')

@section('content')

<style>
    .hero-section {
        background-image: url('{{ asset('images/univstageimage3.jpg') }}');
        background-size: cover;
        background-position: center;
        height: 450px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.7);
    }

    .section-bg-light {
        background: #f4f7fa;
        padding: 60px 0;
    }

    .section-title {
        font-size: 2rem;
        font-weight: bold;
        color: #1e3c72;
        margin-bottom: 40px;
    }

    .card-offre {
        border: none;
        border-radius: 16px;
        background-color: #ffffff;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        transition: 0.3s ease;
        height: 100%;
        overflow: hidden;
    }

    .card-offre:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .card-offre .card-body {
        padding: 25px;
    }

    .badge-duree {
        background-color: #28a745;
        color: #fff;
        font-size: 0.85rem;
        padding: 5px 10px;
        border-radius: 20px;
    }

    .btn-info-small {
        background-color: #0d6efd;
        color: white;
        padding: 8px 14px;
        font-size: 0.9rem;
        border-radius: 10px;
        text-decoration: none;
    }

    .btn-info-small:hover {
        background-color: #0b5ed7;
    }
</style>

{{-- HERO --}}
<section class="hero-section">
    <div class="container">
        <h1 class="display-5 fw-bold">Bienvenue sur UnivStage</h1>
        <p class="lead">Découvrez les offres, trouvez le bon stage et transformez-le en opportunité d’emploi.</p>
    </div>
</section>

{{-- OFFRES --}}
<section class="section-bg-light">
    <div class="container">
        <h2 class="section-title text-center">Les dernières offres de stage</h2>
        <div class="row">
            @forelse($offres as $offre)
                <div class="col-md-6 col-lg-4 mb-4">
                    <a href="{{ route('offres.show', $offre->id) }}" class="text-decoration-none text-dark">
                        <div class="card card-offre h-100">
                            <div class="card-body">
                                <h4 class="card-title fw-bold">{{ $offre->titre }}</h4>
                                <p class="mb-2"><strong>Spécialité :</strong> {{ $offre->specialite ?? 'Non spécifié' }}</p>
                                <p class="mb-2"><strong>Lieu :</strong> {{ $offre->lieu }}</p>
                                <p class="mb-3">
                                    <strong>Date de début :</strong>
                                    <span class="badge badge-duree">
                                        {{ \Carbon\Carbon::parse($offre->date_debut)->format('d/m/Y') }}
                                    </span>
                                </p>
                                <div class="text-end">
                                    <span class="btn btn-info-small">Voir plus</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-warning">Aucune offre disponible pour le moment.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- SECTION FONCTIONNALITÉS --}}
<section class="bg-white py-5">
    <div class="container">
        <h2 class="text-center mb-5 text-primary">Découvrez nos fonctionnalités</h2>
        <div class="row justify-content-center">
            <div class="col-md-4 mb-4">
                <a href="{{ route('etudiant.trouver_stage') }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 text-center">
                        <div class="card-body">
                            <i class="fas fa-search fa-2x text-primary mb-3"></i>
                            <h5 class="card-title text-dark">Trouver un Stage</h5>
                            <p class="card-text text-muted">Consultez les offres publiées par les entreprises et postulez avec votre CV.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-4">
                <a href="{{ route('etudiant.rapport') }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 text-center">
                        <div class="card-body">
                            <i class="fas fa-file-upload fa-2x text-success mb-3"></i>
                            <h5 class="card-title text-dark">Soumettre un Rapport</h5>
                            <p class="card-text text-muted">Remettez facilement votre rapport à l’enseignant via la plateforme.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-4">
                <a href="{{ route('entreprise.offres.create') }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 text-center">
                        <div class="card-body">
                            <i class="fas fa-briefcase fa-2x text-warning mb-3"></i>
                            <h5 class="card-title text-dark">Publier une Offre</h5>
                            <p class="card-text text-muted">Les entreprises peuvent proposer des stages adaptés à leurs besoins.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection




















































