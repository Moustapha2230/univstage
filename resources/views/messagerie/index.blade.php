@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">📬 Vos Conversations</h3>
        <a href="{{ route('messagerie.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Nouveau message
        </a>
    </div>

    @if ($conversations->isEmpty())
        <div class="alert alert-info text-center">Aucune conversation pour le moment.</div>
    @else
        <div class="list-group shadow rounded-4">
            @foreach ($conversations as $id => $messages)
                @php
                    $dernier = $messages->last();
                    $autre = $dernier->expediteur_id == auth()->id() ? $dernier->destinataire : $dernier->expediteur;
                @endphp
                <a href="{{ route('messagerie.conversation', $autre->id) }}"
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-semibold">{{ $autre->name }}</h6>
                        <small class="text-muted">{{ $autre->email }}</small>
                    </div>
                    <small class="text-muted">{{ $dernier->created_at->diffForHumans() }}</small>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection













