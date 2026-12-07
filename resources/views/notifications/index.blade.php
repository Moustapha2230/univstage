@extends('layouts.app')

@section('title', __('Notifications'))

@section('content')
<x-page-header :titre="__('Notifications')" :sous-titre="__('Toutes les mises à jour de votre compte.')" :fil="['Notifications' => null]">
    @if (auth()->user()->unreadNotifications()->count())
        <x-slot:actions>
            <form method="POST" action="{{ route('notifications.tout_lire') }}">
                @csrf
                <button class="btn btn-soft"><i class="bi bi-check2-all me-1"></i>{{ __('Tout marquer comme lu') }}</button>
            </form>
        </x-slot:actions>
    @endif
</x-page-header>

<div class="container" style="max-width: 820px">
    @if ($notifications->isEmpty())
        <x-empty icone="bell-slash" :titre="__('Aucune notification')" :texte="__('Vous serez prévenu ici dès qu\'il se passe quelque chose : candidature, message, entretien…')" />
    @else
        <div class="surface overflow-hidden">
            @foreach ($notifications as $n)
                <a href="{{ route('notifications.ouvrir', $n->id) }}" class="conv-item {{ $n->read_at ? '' : 'notif-item unread' }}">
                    <span class="icon-box sm bg-soft-{{ $n->data['couleur'] ?? 'primary' }}"><i class="bi bi-{{ $n->data['icone'] ?? 'bell' }}"></i></span>
                    <span class="flex-grow-1 min-w-0">
                        <span class="d-block fw-semibold">{{ __($n->data['titre'] ?? '') }}</span>
                        <span class="d-block text-muted small">{{ __($n->data['message'] ?? '', $n->data['params'] ?? []) }}</span>
                    </span>
                    <span class="text-muted small text-nowrap">{{ $n->created_at->diffForHumans() }}</span>
                    @unless ($n->read_at)<span class="rounded-circle bg-primary" style="width:8px;height:8px"></span>@endunless
                </a>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
