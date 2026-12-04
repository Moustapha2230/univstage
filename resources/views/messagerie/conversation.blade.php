@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">💬 Conversation avec {{ $destinataire->name }}</h5>
        </div>

        <div class="card-body p-4" style="height: 450px; overflow-y: auto; background: #f8f9fa;">
            @forelse($messages as $message)
                <div class="mb-3">
                    <div class="fw-semibold {{ $message->expediteur_id == auth()->id() ? 'text-end' : 'text-start' }}">
                        <span class="badge bg-{{ $message->expediteur_id == auth()->id() ? 'info' : 'secondary' }}">
                            {{ $message->expediteur_id == auth()->id() ? 'Vous' : $destinataire->name }}
                        </span>
                    </div>
                    <div class="px-3 py-2 rounded-3 mt-1 {{ $message->expediteur_id == auth()->id() ? 'bg-light text-end ms-auto' : 'bg-white text-start me-auto' }}" style="max-width: 75%;">
                        {{ $message->contenu }}
                        <div class="text-muted small mt-1">
                            {{ $message->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center">Aucun message pour le moment.</p>
            @endforelse
        </div>

        <div class="card-footer bg-white">
            <form action="{{ route('messagerie.messages.envoyer', $destinataire->id) }}" method="POST">
                @csrf
                <div class="d-flex">
                    <input type="text" name="contenu" class="form-control" placeholder="Écrire un message..." required>
                    <button type="submit" class="btn btn-primary ms-2">
                        <i class="bi bi-send"></i> Envoyer
                    </button>
                </div>
            </form>
        </div>

</div>
@endsection





