@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">Candidatures reçues pour : {{ $offre->titre }}</h2>

    @if ($candidatures->isEmpty())
        <div class="alert alert-info">Aucune candidature reçue pour cette offre.</div>
    @else
        <div class="row">
            @foreach ($candidatures as $candidature)
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                {{ $candidature->etudiant->nom }} {{ $candidature->etudiant->prenom }}
                            </h5>
                            <p><strong>Offre :</strong> {{ $candidature->offre->titre }}</p>

                            <p><strong>CV :</strong>
                                <a href="{{ asset('storage/cv/' . $candidature->cv) }}" target="_blank">
                                    Voir le CV
                                </a>
                            </p>

                            <p><strong>Lettre de motivation :</strong></p>
                            <p>{{ $candidature->lettre_motivation }}</p>

                            <form method="POST" action="{{ route('entreprise.candidature.action', $candidature->id) }}">
                                @csrf
                                <div class="input-group mb-3">
                                    <select name="action" class="form-select" required>
                                        <option selected disabled>Choisir une action...</option>
                                        <option value="valider">Valider</option>
                                        <option value="refuser">Refuser</option>
                                        <option value="entretien">Demander un entretien</option>
                                    </select>
                                    <button class="btn btn-primary" type="submit">Confirmer</button>
                                </div>
                            </form>

                            @php
                                $color = match($candidature->statut) {
                                    'valider' => 'success',
                                    'refuser' => 'danger',
                                    'entretien' => 'warning',
                                    default => 'secondary'
                                };
                            @endphp

                            <span class="badge bg-{{ $color }}">
                                Statut : {{ ucfirst($candidature->statut ?? 'en attente') }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection



