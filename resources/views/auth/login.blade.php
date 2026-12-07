@extends('layouts.app')

@section('title', __('Connexion'))

@section('content')
<div class="auth-wrap">
    @include('partials.auth-side', ['titre' => 'Content de vous revoir 👋'])
    <div class="auth-form">
        <div class="auth-card">
            <h2 class="mb-1">{{ __('Connexion') }}</h2>
            <p class="text-muted mb-4">{{ __('Pas encore de compte ?') }} <a href="{{ route('register') }}" class="fw-semibold">{{ __('Inscrivez-vous gratuitement') }}</a></p>

            <form method="POST" action="{{ route('login') }}" data-loading>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('Adresse email') }}</label>
                    <div class="input-icon">
                        <i class="bi bi-envelope"></i>
                        <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="{{ __('vous@exemple.com') }}" required autofocus autocomplete="email">
                    </div>
                    @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label for="password" class="form-label">{{ __('Mot de passe') }}</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small">{{ __('Mot de passe oublié ?') }}</a>
                        @endif
                    </div>
                    <div class="input-icon">
                        <i class="bi bi-lock"></i>
                        <input id="password" type="password" class="form-control form-control-lg" name="password" placeholder="••••••••" required autocomplete="current-password">
                    </div>
                </div>
                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember" @checked(old('remember'))>
                    <label class="form-check-label" for="remember">{{ __('Se souvenir de moi') }}</label>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">{{ __('Se connecter') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
