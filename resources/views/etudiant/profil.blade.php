@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<section class="hero py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
            <x-avatar :user="$etudiant" size="xl" />
            <div class="flex-grow-1">
                <div class="section-kicker mb-1">Espace étudiant</div>
                <h1 class="mb-2" style="font-size: clamp(1.8rem, 4vw, 2.6rem)">Bonjour, {{ $etudiant->prenom }} 👋</h1>
                <div class="d-flex flex-wrap gap-2">
                    @if ($etudiant->specialite)<span class="chip chip-primary"><i class="bi bi-bookmark"></i>{{ $etudiant->specialite }}</span>@endif
                    @if ($etudiant->niveau_etude)<span class="chip"><i class="bi bi-mortarboard"></i>{{ $etudiant->niveau_etude }}</span>@endif
                    @if ($etudiant->etablissement)<span class="chip"><i class="bi bi-bank"></i>{{ $etudiant->etablissement }}</span>@endif
                </div>
            </div>
            <a href="{{ route('etudiant.profil.edit') }}" class="btn btn-ghost"><i class="bi bi-pencil me-1"></i>Modifier le profil</a>
        </div>
    </div>
</section>

<div class="container mt-4">
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><x-stat icone="send" :valeur="$stats['candidatures']" libelle="Candidatures" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="check2-circle" :valeur="$stats['acceptees']" libelle="Acceptées" couleur="success" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="heart" :valeur="$stats['favoris']" libelle="Favoris" couleur="danger" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="file-earmark-text" :valeur="$stats['rapports']" libelle="Rapports" couleur="info" /></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <h5 class="mb-3">Accès rapides</h5>
            <div class="row g-3">
                @foreach ([
                    ['search', 'primary', 'Trouver un stage', 'Filtrer et postuler aux offres', route('etudiant.trouver_stage')],
                    ['send', 'info', 'Mes candidatures', 'Suivre leur avancement', route('etudiant.candidatures')],
                    ['heart', 'danger', 'Mes favoris', 'Les offres mises de côté', route('etudiant.favoris')],
                    ['cloud-arrow-up', 'success', 'Soumettre un rapport', 'Envoyer le PDF à l\'enseignant', route('etudiant.rapport')],
                    ['file-earmark-text', 'warning', 'Mes rapports', 'Notes et commentaires', route('etudiant.rapports')],
                    ['chat-dots', 'primary', 'Messagerie', 'Échanger avec les entreprises', route('messagerie.index')],
                ] as [$icone, $couleur, $titre, $texte, $lien])
                    <div class="col-sm-6">
                        <a href="{{ $lien }}" class="card card-hover p-3 d-flex flex-row gap-3 align-items-center text-decoration-none h-100">
                            <span class="icon-box bg-soft-{{ $couleur }}"><i class="bi bi-{{ $icone }}"></i></span>
                            <span>
                                <span class="d-block fw-semibold text-body">{{ $titre }}</span>
                                <span class="small text-muted">{{ $texte }}</span>
                            </span>
                            <i class="bi bi-chevron-right ms-auto text-muted"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-4">
            <h5 class="mb-3">Informations</h5>
            <div class="surface p-4">
                <dl class="mb-0 d-grid gap-3">
                    <div>
                        <dt class="small text-muted fw-normal">CV</dt>
                        <dd class="mb-0">
                            @if ($etudiant->cv)
                                <a href="{{ route('fichiers.cv_profil', $etudiant->id) }}" target="_blank" class="fw-semibold"><i class="bi bi-file-earmark-pdf me-1"></i>Voir mon CV</a>
                            @else
                                <a href="{{ route('etudiant.profil.edit') }}" class="fw-semibold">Ajouter mon CV</a>
                            @endif
                        </dd>
                    </div>
                    @foreach (['Nom complet' => $etudiant->name, 'Email' => $etudiant->email, 'Niveau d\'études' => $etudiant->niveau_etude, 'Spécialité' => $etudiant->specialite, 'Établissement' => $etudiant->etablissement] as $libelle => $valeur)
                        <div>
                            <dt class="small text-muted fw-normal">{{ $libelle }}</dt>
                            <dd class="mb-0 fw-semibold text-break">{{ $valeur ?: '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
