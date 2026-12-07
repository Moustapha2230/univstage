@props(['icone' => 'inbox', 'titre', 'texte' => null])
<div {{ $attributes->merge(['class' => 'surface empty-state']) }}>
    <span class="icon-box bg-soft-primary"><i class="bi bi-{{ $icone }}"></i></span>
    <h5 class="mb-1">{{ __($titre) }}</h5>
    @if ($texte)<p class="text-muted mb-0 mx-auto" style="max-width: 420px">{{ __($texte) }}</p>@endif
    @if (trim($slot))<div class="mt-3">{{ $slot }}</div>@endif
</div>
