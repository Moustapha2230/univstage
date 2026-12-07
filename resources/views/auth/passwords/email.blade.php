@extends('layouts.app')

@section('title', __('Mot de passe oublié'))

@section('content')
<div class="container py-5" style="max-width: 520px">
    <div class="surface p-4 p-md-5">
        <span class="icon-box bg-soft-primary mb-3"><i class="bi bi-key"></i></span>
        <h3 class="mb-1">{{ __('Mot de passe oublié ?') }}</h3>
        <p class="text-muted mb-4">{{ __('Indiquez votre email, nous vous enverrons un lien de réinitialisation.') }}</p>
        <form method="POST" action="{{ route('password.email') }}" data-loading>
            @csrf
            <label for="email" class="form-label">{{ __('Adresse email') }}</label>
            <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">{{ __('Envoyer le lien') }}</button>
        </form>
        <div class="text-center mt-3"><a href="{{ route('login') }}" class="small"><i class="bi bi-arrow-left me-1"></i>{{ __('Retour à la connexion') }}</a></div>
    </div>
</div>
@endsection
