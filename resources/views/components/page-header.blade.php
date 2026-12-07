@props(['titre', 'sousTitre' => null, 'fil' => []])
<header class="page-header">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
            <div class="min-w-0">
                @if ($fil)
                    <nav aria-label="{{ __('Fil d\'Ariane') }}">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('accueil') }}"><i class="bi bi-house"></i></a></li>
                            @foreach ($fil as $libelle => $lien)
                                @if ($lien)
                                    <li class="breadcrumb-item"><a href="{{ $lien }}">{{ __($libelle) }}</a></li>
                                @else
                                    <li class="breadcrumb-item active">{{ __($libelle) }}</li>
                                @endif
                            @endforeach
                        </ol>
                    </nav>
                @endif
                <h1>{{ __($titre) }}</h1>
                @if ($sousTitre)<p class="text-muted mb-0 mt-1">{{ __($sousTitre) }}</p>@endif
            </div>
            @isset($actions)
                <div class="d-flex flex-wrap gap-2">{{ $actions }}</div>
            @endisset
        </div>
    </div>
</header>
