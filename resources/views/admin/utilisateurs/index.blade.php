@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0 fw-bold">Liste des Utilisateurs</h2>
        <a href="{{ route('admin.utilisateur.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Ajouter un utilisateur
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($utilisateurs as $utilisateur)
                    <tr>
                        <td>{{ $utilisateur->id }}</td>
                        <td>{{ $utilisateur->name }}</td>
                        <td>{{ $utilisateur->email }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($utilisateur->role) }}</span></td>
                        <td class="text-end d-flex justify-content-end gap-2">
                            {{-- Bouton Modifier --}}
                            <a href="{{ route('admin.utilisateur.edit', $utilisateur->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </a>

                            {{-- Formulaire Supprimer --}}
                            <form method="POST" action="{{ route('admin.utilisateur.supprimer', $utilisateur->id) }}" onsubmit="return confirm('Confirmer la suppression ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash3"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection




