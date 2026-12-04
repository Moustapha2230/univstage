@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Créer un utilisateur</h2>

    <form action="{{ route('admin.utilisateur.store') }}" method="POST">
        @csrf

        @include('admin.utilisateurs.form', ['utilisateur' => null])

        <button type="submit" class="btn btn-primary mt-3">Créer</button>
    </form>
    @if ($errors->any())
    <div class="alert alert-danger mt-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

</div>
@endsection

