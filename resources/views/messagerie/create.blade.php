@extends('layouts.app')

@section('title', 'Nouveau message')

@section('content')
<x-page-header titre="Nouveau message" :fil="['Messagerie' => route('messagerie.index'), 'Nouveau' => null]" />

<div class="container" style="max-width: 760px">
    <form action="{{ route('messagerie.nouveau.envoyer') }}" method="POST" class="surface p-4 p-md-5" data-loading>
        @csrf
        <div class="mb-4">
            <label for="email" class="form-label">Destinataire</label>
            <div class="input-icon">
                <i class="bi bi-at"></i>
                <input type="email" id="email" name="email" value="{{ old('email', request('email')) }}" class="form-control" list="contacts" placeholder="Tapez un nom ou un email…" autocomplete="off" required>
            </div>
            <datalist id="contacts">
                @foreach ($contacts as $c)
                    <option value="{{ $c->email }}">{{ $c->nom_affiche }} — {{ ucfirst($c->role) }}</option>
                @endforeach
            </datalist>
            <div class="form-text">Commencez à taper : les étudiants, entreprises et enseignants inscrits vous sont proposés.</div>
        </div>
        <div class="mb-4">
            <label for="contenu" class="form-label">Message</label>
            <textarea id="contenu" name="contenu" class="form-control" rows="6" maxlength="1000" placeholder="Bonjour…" required>{{ old('contenu') }}</textarea>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('messagerie.index') }}" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send-fill me-2"></i>Envoyer</button>
        </div>
    </form>
</div>
@endsection
