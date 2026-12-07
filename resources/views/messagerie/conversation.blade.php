@extends('layouts.app')

@section('title', __('Conversation avec :nom', ['nom' => $destinataire->nom_affiche]))

@section('content')
<div class="container py-4" style="max-width: 900px">
    <div class="surface overflow-hidden chat-wrap">
        <div class="d-flex align-items-center gap-3 p-3 border-bottom">
            <a href="{{ route('messagerie.index') }}" class="btn btn-ghost btn-icon border-0" aria-label="{{ __('Retour') }}"><i class="bi bi-arrow-left"></i></a>
            <x-avatar :user="$destinataire" />
            <div class="min-w-0 flex-grow-1">
                <div class="fw-bold text-truncate">{{ $destinataire->nom_affiche }}</div>
                <div class="small text-muted">{{ __(ucfirst($destinataire->role)) }}</div>
            </div>
            @if ($destinataire->role === 'entreprise')
                <a href="{{ route('entreprises.show', $destinataire->id) }}" class="btn btn-ghost btn-sm d-none d-sm-inline-flex">{{ __('Voir le profil') }}</a>
            @endif
        </div>

        <div class="chat-body" id="chatBody">
            @forelse ($messages as $message)
                @php $moi = $message->expediteur_id == auth()->id(); @endphp
                <div class="bubble {{ $moi ? 'me' : 'them' }}">{{ $message->contenu }}</div>
                <div class="bubble-time {{ $moi ? 'text-end' : '' }}">{{ $message->created_at->translatedFormat('d M, H:i') }}</div>
            @empty
                <div class="h-100 d-flex flex-column align-items-center justify-content-center text-center text-muted">
                    <i class="bi bi-chat-heart fs-1 mb-2"></i>
                    Envoyez le premier message à {{ $destinataire->nom_affiche }}.
                </div>
            @endforelse
        </div>

        <form action="{{ route('messagerie.messages.envoyer', $destinataire->id) }}" method="POST" class="p-3 border-top d-flex gap-2">
            @csrf
            <input type="text" name="contenu" class="form-control" placeholder="{{ __('Écrire un message…') }}" maxlength="1000" autocomplete="off" required autofocus>
            <button type="submit" class="btn btn-primary px-3" aria-label="{{ __('Envoyer') }}"><i class="bi bi-send-fill"></i></button>
        </form>
    </div>
</div>
@push('scripts')
<script>const c = document.getElementById('chatBody'); c.scrollTop = c.scrollHeight;</script>
@endpush
@endsection
