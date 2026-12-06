<!DOCTYPE html>
<html lang="fr">
<head>
    @include('partials.head')
</head>
<body>
<div class="hero d-flex align-items-center" style="min-height: 100vh">
    <div class="container" style="max-width: 440px">
        <div class="text-center mb-4">
            <span class="us-logo mx-auto mb-3" style="width:56px;height:56px;font-size:1.5rem"><i class="bi bi-shield-lock-fill"></i></span>
            <h2 class="mb-1">Administration</h2>
            <p class="text-muted">Accès réservé aux administrateurs UnivStage.</p>
        </div>
        <div class="surface p-4 p-md-5">
            @if (session('error'))
                <div class="status bg-soft-danger w-100 mb-3 py-2"><span>{{ session('error') }}</span></div>
            @endif
            <form method="POST" action="{{ route('admin.authenticate') }}" data-loading>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse email</label>
                    <div class="input-icon"><i class="bi bi-envelope"></i>
                        <input type="email" class="form-control form-control-lg" name="email" id="email" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Mot de passe</label>
                    <div class="input-icon"><i class="bi bi-lock"></i>
                        <input type="password" class="form-control form-control-lg" name="password" id="password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">Se connecter</button>
            </form>
        </div>
        <div class="text-center mt-3"><a href="{{ route('accueil') }}" class="small"><i class="bi bi-arrow-left me-1"></i>Retour au site</a></div>
    </div>
</div>
<script src="{{ asset('js/univstage.js') }}?v=2"></script>
</body>
</html>
