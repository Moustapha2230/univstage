@extends('layouts.app')

@section('title', __('Publier une offre'))

@section('content')
<x-page-header :titre="__('Publier une offre de stage')" :sous-titre="__('Votre offre sera visible immédiatement par tous les étudiants.')" :fil="['Espace entreprise' => route('entreprise.offres.index'), 'Nouvelle offre' => null]" />

<div class="container" style="max-width: 900px">
    <form method="POST" action="{{ route('entreprise.offres.store') }}" class="surface p-4 p-md-5" data-loading>
        @csrf
        @include('entreprise.offres._form', ['offre' => null])
        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-4 border-top">
            <a href="{{ route('entreprise.offres.index') }}" class="btn btn-ghost">{{ __('Annuler') }}</a>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-megaphone me-2"></i>{{ __('Publier l\'offre') }}</button>
        </div>
    </form>
</div>
@endsection
