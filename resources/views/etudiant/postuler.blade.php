@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Postuler à : {{ $offre->titre }}</h2>

    <div class="card p-4">
        <h5><strong>Description :</strong></h5>
        <p>{{ $offre->description }}</p>

        <h5><strong>Lieu :</strong> {{ $offre->lieu }}</h5>
        <h5><strong>Dates :</strong> {{ $offre->date_debut }} → {{ $offre->date_fin }}</h5>

        <h5><strong>Entreprise :</strong></h5>
        <ul>
            <li>Email : {{ $offre->entreprise->email }}</li>
            <li>Adresse : {{ $offre->entreprise->adresse }}</li>
        </ul>

        <hr>

        <form action="{{ route('etudiant.postuler.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="offre_id" value="{{ $offre->id }}">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Lettre de motivation</label>
                <textarea name="motivation" class="form-control" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">CV (PDF uniquement)</label>
                <input type="file" name="cv" accept=".pdf" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Soumettre la candidature</button>
        </form>
    </div>
</div>
@endsection
