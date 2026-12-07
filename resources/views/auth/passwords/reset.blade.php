@extends('layouts.app')

@section('title', __('Nouveau mot de passe'))

@section('content')
<div class="container py-5" style="max-width: 520px">
    <div class="surface p-4 p-md-5">
        <span class="icon-box bg-soft-primary mb-3"><i class="bi bi-shield-lock"></i></span>
        <h3 class="mb-4">{{ __('Choisir un nouveau mot de passe') }}</h3>
        <form method="POST" action="{{ route('password.update') }}" data-loading>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Adresse email') }}</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">{{ __('Nouveau mot de passe') }}</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="password-confirm" class="form-label">{{ __('Confirmation') }}</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">{{ __('Réinitialiser') }}</button>
        </form>
    </div>
</div>
@endsection
