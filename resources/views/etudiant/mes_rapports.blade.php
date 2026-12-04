@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Mes Rapports</h2>

    @foreach ($rapports as $rapport)
        <div class="card mb-3">
            <div class="card-body">
                <p><strong>Soumis le :</strong> {{ $rapport->created_at->format('d/m/Y') }}</p>
                <p><strong>Note :</strong> {{ $rapport->note ?? 'Non noté' }}</p>
                <p><strong>Commentaire :</strong> {{ $rapport->commentaire ?? 'Aucun' }}</p>
                <a href="{{ asset('storage/' . $rapport->fichier) }}" class="btn btn-primary" target="_blank">Télécharger</a>
            </div>
        </div>
    @endforeach
</div>
@endsection

