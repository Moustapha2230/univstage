@extends('layouts.app')

@section('title', __('Confirmer le mot de passe'))

@section('content')
<div class="container py-5" style="max-width: 520px">
    <div class="surface p-4 p-md-5">
        <span class="icon-box bg-soft-warning mb-3"><i class="bi bi-shield-check"></i></span>
        <h3 class="mb-1">{{ __('Confirmez votre mot de passe') }}</h3>
        <p class="text-muted mb-4">{{ __('Par sécurité, merci de saisir à nouveau votre mot de passe.') }}</p>
        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
            <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">{{ __('Confirmer') }}</button>
        </form>
        @if (Route::has('password.request'))
            <div class="text-center mt-3"><a class="small" href="{{ route('password.request') }}">{{ __('Mot de passe oublié ?') }}</a></div>
        @endif
    </div>
</div>
@endsection
