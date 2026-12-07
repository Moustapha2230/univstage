@extends('layouts.app')

@section('title', __('Messagerie'))

@section('content')
<x-page-header :titre="__('Messagerie')" :sous-titre="__('Vos échanges entre étudiants et entreprises.')" :fil="['Messagerie' => null]">
    <x-slot:actions>
        <a href="{{ route('messagerie.create') }}" class="btn btn-primary"><i class="bi bi-pencil-square me-1"></i>{{ __('Nouveau message') }}</a>
    </x-slot:actions>
</x-page-header>

<div class="container" style="max-width: 900px">
    @if ($conversations->isEmpty())
        <x-empty icone="chat-dots" :titre="__('Aucune conversation')" :texte="__('Démarrez un échange avec une entreprise ou un étudiant.')">
            <a href="{{ route('messagerie.create') }}" class="btn btn-soft">{{ __('Écrire un message') }}</a>
        </x-empty>
    @else
        <div class="input-icon mb-3">
            <i class="bi bi-search"></i>
            <input type="search" id="rechercheConv" class="form-control" placeholder="{{ __('Rechercher une conversation…') }}" aria-label="{{ __('Rechercher une conversation') }}">
        </div>
        <div class="surface overflow-hidden" id="listeConv">
            @foreach ($conversations as $id => $messages)
                @php
                    $dernier = $messages->first();
                    $autre = $dernier->expediteur_id == auth()->id() ? $dernier->destinataire : $dernier->expediteur;
                @endphp
                @if ($autre)
                    @php $nl = $nonLus[$autre->id] ?? 0; @endphp
                    <a href="{{ route('messagerie.conversation', $autre->id) }}" class="conv-item {{ $nl ? 'unread' : '' }}">
                        <x-avatar :user="$autre" />
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between gap-2">
                                <span class="fw-semibold text-truncate">{{ $autre->nom_affiche }}</span>
                                <span class="small text-muted text-nowrap">{{ $dernier->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="small text-muted text-truncate">
                                @if ($dernier->expediteur_id == auth()->id())<span class="text-body">{{ __('Vous :') }}</span>@endif
                                {{ $dernier->contenu }}
                            </div>
                        </div>
                        @if ($nl)<span class="badge-dot" title="{{ $nl }} non lu(s)">{{ $nl }}</span>@endif
                    </a>
                @endif
            @endforeach
        </div>
        <p class="text-center text-muted small mt-3 d-none" id="aucuneConv">{{ __('Aucune conversation ne correspond.') }}</p>
    @endif
</div>
@push('scripts')
<script>
    document.getElementById('rechercheConv')?.addEventListener('input', function () {
        const q = this.value.toLowerCase();
        let visibles = 0;
        document.querySelectorAll('#listeConv .conv-item').forEach((el) => {
            const ok = el.textContent.toLowerCase().includes(q);
            el.classList.toggle('d-none', !ok);
            visibles += ok;
        });
        document.getElementById('aucuneConv').classList.toggle('d-none', visibles > 0);
    });
</script>
@endpush
@endsection
