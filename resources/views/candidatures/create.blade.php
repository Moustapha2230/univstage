@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h2>Postuler à une offre</h2>
        <form action="{{ route('candidatures.store') }}" method="POST">
            @csrf
            <label for="offre_id">Offre :</label>
            <input type="text" name="offre_id" required class="form-control mb-3">
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
    </div>
@endsection
