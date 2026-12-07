{{-- Choix de la photo de profil / du logo. Variables : $utilisateur, $libelle (optionnel) --}}
<div class="col-12">
    <label class="form-label">{{ __($libelle ?? 'Photo de profil') }}</label>
    <div class="photo-picker">
        <x-avatar :user="$utilisateur" size="lg" />
        <div>
            <input type="file" name="photo" accept="image/png,image/jpeg,image/webp" class="form-control @error('photo') is-invalid @enderror">
            @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">{{ __('JPG, PNG ou WebP, 2 Mo maximum.') }}</div>
            @if ($utilisateur->photo)
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox" name="supprimer_photo" value="1" id="supprimer_photo">
                    <label class="form-check-label small" for="supprimer_photo">{{ __('Supprimer la photo actuelle') }}</label>
                </div>
            @endif
        </div>
    </div>
</div>
