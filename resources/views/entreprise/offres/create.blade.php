@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(to right, #74ebd5, #acb6e5);
    }
    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        padding: 40px;
        margin-top: 60px;
        transition: 0.3s ease;
    }
    .form-card:hover {
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    .form-label {
        font-weight: 600;
        color: #333;
    }
    .form-control,
    .form-select {
        border-radius: 10px;
        box-shadow: none;
    }
    .form-control:focus,
    .form-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
    }
    .btn-publish {
        padding: 10px 30px;
        font-weight: 600;
        border-radius: 30px;
        transition: 0.3s;
    }
    .btn-publish:hover {
        transform: translateY(-2px);
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-card">
                <h3 class="mb-4 text-center text-primary fw-bold">📢 Publier une Offre de Stage</h3>

                @if(session('success'))
                    <div class="alert alert-success text-center">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('entreprise.offres.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" name="titre" class="form-control" placeholder="Titre de l'offre" required>
                    </div>

                    <div class="mb-3">
                        <label for="specialite" class="form-label">Spécialité</label>
                        <select name="specialite" id="specialite" class="form-select" required>
                            <option value="">-- Sélectionnez une spécialité --</option>
                            @foreach ([
                                'Informatique', 'Communication', 'Marketing', 'Finance',
                                'Ressources Humaines', 'Logistique', 'Design', 'Droit',
                                'Génie Civil', 'Électronique', 'IA & Data Science'
                            ] as $spec)
                                <option value="{{ $spec }}">{{ $spec }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Décrivez les missions..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lieu</label>
                        <input type="text" name="lieu" class="form-control" placeholder="Ville / Adresse" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de Début</label>
                            <input type="date" name="date_debut" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de Fin</label>
                            <input type="date" name="date_fin" class="form-control" required>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-publish">Publier l'offre</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection




