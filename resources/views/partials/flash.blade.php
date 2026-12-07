<div class="toast-stack" aria-live="polite">
    @foreach (['success' => ['check-circle-fill', 'success'], 'error' => ['exclamation-octagon-fill', 'danger'], 'status' => ['info-circle-fill', 'primary']] as $cle => [$icone, $couleur])
        @if (session($cle))
            <div class="us-toast" role="alert">
                <span class="icon-box sm bg-soft-{{ $couleur }}"><i class="bi bi-{{ $icone }}"></i></span>
                <div class="flex-grow-1 small pt-1">{{ session($cle) }}</div>
                <button type="button" class="btn-close btn-sm" data-close aria-label="{{ __('Fermer') }}"></button>
            </div>
        @endif
    @endforeach
    @if ($errors->any())
        <div class="us-toast" role="alert">
            <span class="icon-box sm bg-soft-danger"><i class="bi bi-exclamation-triangle-fill"></i></span>
            <div class="flex-grow-1 small pt-1">
                <strong class="d-block mb-1">{{ __('Veuillez corriger le formulaire') }}</strong>
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
            <button type="button" class="btn-close btn-sm" data-close aria-label="{{ __('Fermer') }}"></button>
        </div>
    @endif
</div>
