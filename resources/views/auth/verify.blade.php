@extends('layouts.app')

@section('title', __('Vérifiez votre email'))

@section('content')
<div class="container py-5" style="max-width: 560px">
    <div class="surface p-4 p-md-5 text-center">
        <span class="icon-box bg-soft-primary mb-3"><i class="bi bi-envelope-check"></i></span>
        <h3>{{ __('Vérifiez votre adresse email') }}</h3>
        @if (session('resent'))
            <div class="status bg-soft-success my-3">{{ __('Un nouveau lien vient de vous être envoyé.') }}</div>
        @endif
        <p class="text-muted">{{ __('Avant de continuer, cliquez sur le lien de vérification reçu par email.') }}</p>
        <form method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button type="submit" class="btn btn-soft">{{ __('Renvoyer le lien') }}</button>
        </form>
    </div>
</div>
@endsection
