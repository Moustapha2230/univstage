<div class="auth-side">
    <a class="us-brand text-white text-decoration-none position-relative" href="{{ route('accueil') }}">
        <span class="us-logo" style="background: rgba(255,255,255,.2)"><i class="bi bi-mortarboard-fill"></i></span> UnivStage
    </a>
    <div class="position-relative">
        <h2 class="text-white display-6 fw-800 mb-3">{{ __($titre ?? 'Votre stage commence ici.') }}</h2>
        <p class="opacity-75 mb-4" style="max-width: 440px">{{ __('Des offres vérifiées, un suivi clair de vos candidatures et un contact direct avec les entreprises qui recrutent.') }}</p>
        <div class="d-grid gap-3" style="max-width: 400px">
            @foreach ([['search', 'Recherche et filtres avancés'], ['bell', 'Notifications en temps réel'], ['chat-dots', 'Messagerie intégrée']] as [$i, $t])
                <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background: rgba(255,255,255,.12)">
                    <i class="bi bi-{{ $i }} fs-5"></i><span class="fw-semibold">{{ __($t) }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="small opacity-75 position-relative">&copy; {{ date('Y') }} UnivStage</div>
</div>
