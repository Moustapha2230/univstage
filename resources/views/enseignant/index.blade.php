@extends('layouts.app')

@section('title', 'Rapports à corriger')

@section('content')
@php
    $aCorriger = $rapports->whereNull('note');
    $notes = $rapports->whereNotNull('note');
@endphp
<x-page-header titre="Rapports de stage" sous-titre="Téléchargez, notez et commentez les rapports de vos étudiants." :fil="['Espace enseignant' => null]" />

<div class="container">
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-4"><x-stat icone="inbox" :valeur="$rapports->count()" libelle="Rapports reçus" /></div>
        <div class="col-6 col-lg-4"><x-stat icone="hourglass-split" :valeur="$aCorriger->count()" libelle="À corriger" couleur="warning" /></div>
        <div class="col-12 col-lg-4"><x-stat icone="award" :valeur="$notes->count() ? number_format($notes->avg('note'), 1) . '/20' : '—'" libelle="Moyenne des notes" couleur="success" /></div>
    </div>

    @if ($rapports->isEmpty())
        <x-empty icone="journal-check" titre="Aucun rapport reçu" texte="Les étudiants peuvent vous envoyer leur rapport en indiquant votre adresse email." />
    @else
        <div class="row g-4">
            @foreach ($rapports as $rapport)
                <div class="col-lg-6">
                    <div class="card h-100 p-4">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            @if ($rapport->etudiant)<x-avatar :user="$rapport->etudiant" />@endif
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold">{{ $rapport->etudiant->name ?? 'Étudiant inconnu' }}</div>
                                <div class="small text-muted text-truncate">{{ $rapport->etudiant->email ?? '' }} · {{ $rapport->created_at->translatedFormat('d M Y') }}</div>
                            </div>
                            @if (is_null($rapport->note))
                                <span class="status bg-soft-warning">À corriger</span>
                            @else
                                <span class="status bg-soft-success">{{ $rapport->note }}/20</span>
                            @endif
                        </div>
                        @if ($rapport->commentaire)
                            <div class="p-3 rounded-3 small mb-3" style="background: var(--us-surface-2)"><i class="bi bi-quote text-primary me-1"></i>{{ $rapport->commentaire }}</div>
                        @endif
                        <form action="{{ route('enseignant.rapports.noter', $rapport->id) }}" method="POST" class="mt-auto pt-3 border-top">
                            @csrf
                            <div class="row g-2 align-items-end">
                                <div class="col-4 col-sm-3">
                                    <label class="form-label small mb-1">Note /20</label>
                                    <input type="number" name="note" min="0" max="20" value="{{ $rapport->note }}" class="form-control" placeholder="—" required>
                                </div>
                                <div class="col-8 col-sm-9">
                                    <label class="form-label small mb-1">Commentaire</label>
                                    <input type="text" name="commentaire" value="{{ $rapport->commentaire }}" class="form-control" placeholder="Votre appréciation…">
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <a href="{{ route('enseignant.rapports.telecharger', $rapport->id) }}" class="btn btn-ghost btn-sm"><i class="bi bi-download me-1"></i>Télécharger</a>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto"><i class="bi bi-check2 me-1"></i>{{ is_null($rapport->note) ? 'Noter' : 'Mettre à jour' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
