@extends('layouts.app')

@section('content')
<style>
    .form-section {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }
    .form-section h2 {
        font-weight: 700;
        color: #0d6efd;
    }
    label {
        font-weight: 500;
        margin-bottom: 6px;
    }
    .btn-rounded {
        border-radius: 50px;
        padding: 10px 25px;
    }
</style>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-section">
                <h2 class="text-center mb-4">✏️ Modifier l'offre de stage</h2>

                <form method="POST" action="{{ route('entreprise.offres.update', $offre->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" name="titre" class="form-control" value="{{ $offre->titre }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="specialite" class="form-label">Spécialité</label>
                        <select name="specialite" id="specialite" class="form-select" required>
                            @foreach ([
                                'Informatique', 'Communication', 'Marketing', 'Finance',
                                'Ressources Humaines', 'Logistique', 'Design', 'Droit',
                                'Génie Civil', 'Électronique', 'IA & Data Science'
                            ] as $spec)
                                <option value="{{ $spec }}" {{ $offre->specialite == $spec ? 'selected' : '' }}>
                                    {{ $spec }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" required>{{ $offre->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lieu</label>
                        <input type="text" name="lieu" class="form-control" value="{{ $offre->lieu }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de Début</label>
                            <input type="date" name="date_debut" class="form-control" value="{{ $offre->date_debut }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de Fin</label>
                            <input type="date" name="date_fin" class="form-control" value="{{ $offre->date_fin }}" required>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-rounded">
                            <i class="bi bi-save"></i> Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection



