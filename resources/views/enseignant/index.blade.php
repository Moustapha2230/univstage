@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center">Rapports reçus</h2>

    <div class="row">
        @foreach ($rapports as $rapport)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Étudiant : {{ $rapport->etudiant->nom ?? 'Inconnu' }}</h5>
                        <p><strong>Email :</strong> {{ $rapport->etudiant->email ?? 'Non fourni' }}</p>
                        <p><strong>Soumis le :</strong> {{ $rapport->created_at->format('d/m/Y') }}</p>
                        <p><strong>Note :</strong> {{ $rapport->note ?? 'Non noté' }}</p>

                        <div class="mt-3 d-flex justify-content-between">
                            <a href="{{ route('enseignant.rapports.telecharger', $rapport->id) }}" class="btn btn-sm btn-success">Télécharger</a>

                            <form action="{{ route('enseignant.rapports.noter', $rapport->id) }}" method="POST">
                                @csrf
                                <input type="number" name="note" min="0" max="20" class="form-control form-control-sm d-inline w-auto" placeholder="Note">
                                <input type="text" name="commentaire" class="form-control form-control-sm d-inline w-auto" placeholder="Commentaire">
                                <button type="submit" class="btn btn-sm btn-primary">Noter</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection


