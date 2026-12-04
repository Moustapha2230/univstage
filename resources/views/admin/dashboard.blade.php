@extends('admin.layout')

@section('content')
<div class="container-fluid py-4">
    <h1 class="mb-4 fw-bold">Tableau de bord Administrateur</h1>

    <div class="row g-4">
        <!-- Carte Utilisateurs -->
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Utilisateurs</h5>
                    <p class="display-6">{{ $usersCount }}</p>
                </div>
            </div>
        </div>

        <!-- Carte Offres -->
        <div class="col-md-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Offres de stage</h5>
                    <p class="display-6">{{ $offresCount }}</p>
                </div>
            </div>
        </div>

        <!-- Carte Candidatures -->
        <div class="col-md-4">
            <div class="card text-white bg-warning shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Candidatures</h5>
                    <p class="display-6">{{ $candidaturesCount }}</p>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


