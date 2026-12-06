@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<section class="hero py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
            <x-avatar :user="$enseignant" size="xl" />
            <div class="flex-grow-1">
                <div class="section-kicker mb-1">Espace enseignant</div>
                <h1 class="mb-2" style="font-size: clamp(1.8rem, 4vw, 2.6rem)">{{ $enseignant->name }}</h1>
                <div class="d-flex flex-wrap gap-2">
                    <span class="chip"><i class="bi bi-envelope"></i>{{ $enseignant->email }}</span>
                    @if ($enseignant->specialite)<span class="chip chip-primary"><i class="bi bi-bookmark"></i>{{ $enseignant->specialite }}</span>@endif
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('enseignant.profil.edit') }}" class="btn btn-ghost"><i class="bi bi-pencil me-1"></i>Modifier</a>
                <a href="{{ route('enseignant.rapports.index') }}" class="btn btn-primary"><i class="bi bi-journal-check me-1"></i>Rapports</a>
            </div>
        </div>
    </div>
</section>
<div class="container mt-4">
    <div class="row g-3">
        <div class="col-md-4"><x-stat icone="inbox" :valeur="$stats['recus']" libelle="Rapports reçus" /></div>
        <div class="col-md-4"><x-stat icone="check2-circle" :valeur="$stats['notes']" libelle="Rapports notés" couleur="success" /></div>
        <div class="col-md-4"><x-stat icone="award" :valeur="$stats['notes'] ? $stats['moyenne'] . '/20' : '—'" libelle="Moyenne attribuée" couleur="warning" /></div>
    </div>
</div>
@endsection
