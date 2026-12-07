@extends('layouts.app')

@section('title', __('Entreprises'))

@section('content')
<x-page-header :titre="__('Entreprises partenaires')" :sous-titre="__('Découvrez les entreprises qui accueillent des stagiaires sur UnivStage.')" :fil="['Entreprises' => null]" />

<div class="container">
    <form method="GET" class="surface p-2 d-flex flex-column flex-md-row gap-2 mb-4">
        <div class="input-icon flex-grow-1">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control border-0 shadow-none" placeholder="{{ __('Rechercher une entreprise…') }}">
        </div>
        <select name="domaine" class="form-select border-0 shadow-none" style="max-width: 260px" onchange="this.form.submit()">
            <option value="">{{ __('Tous les domaines') }}</option>
            @foreach ($domaines as $d)
                <option value="{{ $d }}" @selected(request('domaine') == $d)>{{ __($d) }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary px-4">{{ __('Rechercher') }}</button>
    </form>

    @if ($entreprises->isEmpty())
        <x-empty icone="buildings" :titre="__('Aucune entreprise trouvée')" :texte="__('Modifiez votre recherche pour voir plus de résultats.')" />
    @else
        <div class="row g-4">
            @foreach ($entreprises as $e)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('entreprises.show', $e->id) }}" class="card card-hover h-100 p-4 text-decoration-none text-center">
                        <x-avatar :user="$e" size="lg" class="mx-auto mb-3" />
                        <h5 class="mb-1 text-body text-truncate">{{ $e->nom_affiche }}</h5>
                        <div class="small text-muted mb-3">{{ __($e->domaine_travail ?? 'Entreprise') }}</div>
                        <div class="d-flex justify-content-center flex-wrap gap-2 mt-auto">
                            @if ($e->adresse)<span class="chip"><i class="bi bi-geo-alt"></i>{{ __($e->adresse) }}</span>@endif
                            <span class="chip chip-primary"><i class="bi bi-briefcase"></i>{{ trans_choice(':count offre|:count offres', $e->offres_count) }}</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $entreprises->links() }}</div>
    @endif
</div>
@endsection
