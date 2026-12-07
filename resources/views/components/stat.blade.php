@props(['icone', 'valeur', 'libelle', 'couleur' => 'primary'])
<div {{ $attributes->merge(['class' => 'surface stat-tile']) }}>
    <span class="icon-box bg-soft-{{ $couleur }}"><i class="bi bi-{{ $icone }}"></i></span>
    <div>
        <div class="value">{{ $valeur }}</div>
        <div class="label">{{ __($libelle) }}</div>
    </div>
</div>
