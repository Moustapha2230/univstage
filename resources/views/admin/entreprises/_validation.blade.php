{{-- Boutons de validation d'un compte entreprise. Variables : $u (utilisateur), $petit (bool, facultatif) --}}
@php $taille = ($petit ?? false) ? 'btn-sm' : ''; @endphp
@if ($u->role === 'entreprise')
    @if ($u->en_attente_de_validation)
        <form method="POST" action="{{ route('admin.entreprise.valider', $u->id) }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success {{ $taille }}" title="Valider ce compte"><i class="bi bi-check-lg me-1"></i>Valider</button>
        </form>
        <form method="POST" action="{{ route('admin.entreprise.refuser', $u->id) }}" class="d-inline"
              onsubmit="return confirm('Refuser cette entreprise ? Son compte sera supprimé définitivement.')">
            @csrf
            <button type="submit" class="btn btn-ghost text-danger {{ $taille }}" title="Refuser et supprimer ce compte"><i class="bi bi-x-lg me-1"></i>Refuser</button>
        </form>
    @else
        <form method="POST" action="{{ route('admin.entreprise.suspendre', $u->id) }}" class="d-inline"
              onsubmit="return confirm('Suspendre cette entreprise ? Ses offres ne seront plus visibles et elle ne pourra plus publier.')">
            @csrf
            <button type="submit" class="btn btn-ghost {{ $taille }}" title="Suspendre ce compte"><i class="bi bi-pause-circle me-1"></i>Suspendre</button>
        </form>
    @endif
@endif
