@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Modifier l'utilisateur</h2>

    <form action="{{ route('admin.utilisateur.update', $utilisateur->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('admin.utilisateurs.form', ['utilisateur' => $utilisateur])

        <button type="submit" class="btn btn-success mt-3">Mettre à jour</button>
    </form>
</div>
@endsection

