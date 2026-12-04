@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(to right, #74ebd5, #acb6e5);
    }
    .card-form {
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        padding: 40px;
        margin-top: 50px;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card-form">
                <h3 class="text-center mb-4 text-primary">📄 Soumettre un Rapport de Stage</h3>

                @if (session('success'))
                    <div class="alert alert-success text-center">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('etudiant.rapport.envoyer') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email de l'enseignant</label>
                        <input type="email" name="enseignant_email" class="form-control" placeholder="ex: prof@univ.tn" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fichier PDF du Rapport</label>
                        <input type="file" name="rapport" class="form-control" accept=".pdf" required>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary px-5 py-2">Soumettre</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection




