@extends('layouts.app')

@section('title', __('Tableau de bord entreprise'))

@section('content')
<x-page-header :titre="__('Bonjour, :nom', ['nom' => auth()->user()->nom_affiche])" :sous-titre="__('Gérez vos offres de stage et suivez les candidatures reçues.')" :fil="['Espace entreprise' => null]">
    @unless (auth()->user()->en_attente_de_validation)
    <x-slot:actions>
        <a href="{{ route('entreprises.show', auth()->id()) }}" class="btn btn-ghost"><i class="bi bi-globe2 me-1"></i>{{ __('Page publique') }}</a>
        <a href="{{ route('entreprise.offres.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ __('Publier une offre') }}</a>
    </x-slot:actions>
    @endunless
</x-page-header>

<div class="container">
    @if (auth()->user()->en_attente_de_validation)
        <div class="surface p-4 mb-4 d-flex flex-column flex-md-row gap-3 align-items-md-center" style="border-color: var(--bs-warning)">
            <span class="icon-box bg-soft-warning"><i class="bi bi-hourglass-split"></i></span>
            <div class="flex-grow-1">
                <h5 class="mb-1">{{ __('Votre compte est en attente de validation') }}</h5>
                <p class="text-muted mb-0">{{ __('L\'administrateur d\'UnivStage vérifie chaque entreprise pour protéger les étudiants contre les fausses offres. Dès que votre compte sera validé, vous recevrez une notification et vous pourrez publier vos offres. En attendant, vous pouvez compléter votre profil.') }}</p>
            </div>
            <a href="{{ route('entreprise.profil.edit') }}" class="btn btn-soft">{{ __('Compléter mon profil') }}</a>
        </div>
    @endif
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><x-stat icone="briefcase" :valeur="$stats['offres']" :libelle="__('Offres publiées')" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="people" :valeur="$stats['candidatures']" :libelle="__('Candidatures reçues')" couleur="info" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="hourglass-split" :valeur="$stats['en_attente']" :libelle="__('À traiter')" couleur="warning" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="check2-circle" :valeur="$stats['acceptees']" :libelle="__('Stagiaires acceptés')" couleur="success" /></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('Mes offres') }}</h4>
        @if ($stats['en_attente'])
            <a href="{{ route('entreprise.candidatures', ['statut' => 'en attente']) }}" class="btn btn-soft btn-sm">{{ trans_choice(':count candidature à traiter|:count candidatures à traiter', $stats['en_attente']) }} <i class="bi bi-arrow-right ms-1"></i></a>
        @endif
    </div>

    @if ($offres->isEmpty())
        <x-empty icone="briefcase" :titre="__('Aucune offre publiée')" :texte="__('Publiez votre première offre de stage pour recevoir des candidatures.')">
            @unless (auth()->user()->en_attente_de_validation)
                <a href="{{ route('entreprise.offres.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ __('Publier une offre') }}</a>
            @endunless
        </x-empty>
    @else
        <div class="surface table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('Offre') }}</th>
                            <th class="d-none d-md-table-cell">{{ __('Lieu') }}</th>
                            <th class="d-none d-lg-table-cell">{{ __('Période') }}</th>
                            <th>{{ __('Candidats') }}</th>
                            <th class="text-end">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($offres as $offre)
                            <tr>
                                <td style="min-width: 220px">
                                    <a href="{{ route('offres.show', $offre->id) }}" class="fw-semibold text-body text-decoration-none">{{ $offre->titre }}</a>
                                    <div class="small text-muted">{{ __($offre->specialite) }} · {{ __('publiée :temps', ['temps' => $offre->created_at?->diffForHumans()]) }}</div>
                                </td>
                                <td class="d-none d-md-table-cell"><span class="chip"><i class="bi bi-geo-alt"></i>{{ __($offre->lieu) }}</span></td>
                                <td class="d-none d-lg-table-cell small text-muted text-nowrap">
                                    {{ \Carbon\Carbon::parse($offre->date_debut)->translatedFormat('d M') }} → {{ \Carbon\Carbon::parse($offre->date_fin)->translatedFormat('d M Y') }}
                                </td>
                                <td>
                                    <a href="{{ route('entreprise.candidatures.recues', $offre->id) }}" class="chip chip-primary text-decoration-none"><i class="bi bi-people"></i>{{ $offre->candidatures_count }}</a>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('entreprise.candidatures.recues', $offre->id) }}" class="btn btn-ghost btn-sm" title="{{ __('Candidatures') }}"><i class="bi bi-person-lines-fill"></i></a>
                                    <a href="{{ route('entreprise.offres.edit', $offre->id) }}" class="btn btn-ghost btn-sm" title="{{ __('Modifier') }}"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('entreprise.offres.destroy', $offre->id) }}" method="POST" class="d-inline" onsubmit="return confirm(@js(__('Supprimer cette offre et ses candidatures ?')))">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-ghost btn-sm text-danger" type="submit" title="{{ __('Supprimer') }}"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
