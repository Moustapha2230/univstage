@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">Toutes les candidatures reçues</h2>

    @if ($candidatures->isEmpty())
        <div class="alert alert-info">Aucune candidature reçue pour vos offres.</div>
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

                            <p>
                                <strong>CV :</strong>
                                <a href="{{ asset('storage/' . $candidature->cv) }}" target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                                    Voir le CV
                                </a>
                            </p>

                            <p>
                                <strong>Lettre de motivation :</strong>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#lettreModal{{ $candidature->id }}">
                                    Voir
                                </a>
                            </p>

                            <!-- Modal Bootstrap -->
                            <div class="modal fade" id="lettreModal{{ $candidature->id }}" tabindex="-1" aria-labelledby="lettreModalLabel{{ $candidature->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="lettreModalLabel{{ $candidature->id }}">Lettre de motivation</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                        </div>
                                        <div class="modal-body">
                                            {{ $candidature->lettre_motivation }}
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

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

