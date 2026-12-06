{{-- Formulaire d'offre partagé (création / modification). Variable : $offre (ou null) --}}
@php
    $specialites = \App\Models\Offre::SPECIALITES;
    $val = fn ($champ) => old($champ, $offre?->$champ);
    $date = fn ($champ) => old($champ, $offre?->$champ ? \Carbon\Carbon::parse($offre->$champ)->format('Y-m-d') : '');
@endphp
<div class="row g-4">
    <div class="col-12">
        <label class="form-label" for="titre">Titre de l'offre</label>
        <input type="text" id="titre" name="titre" class="form-control form-control-lg @error('titre') is-invalid @enderror" value="{{ $val('titre') }}" placeholder="ex : Développeur web full stack" required>
        @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="specialite">Spécialité</label>
        <select name="specialite" id="specialite" class="form-select @error('specialite') is-invalid @enderror" required>
            <option value="">Choisir…</option>
            @foreach ($specialites as $spec)
                <option value="{{ $spec }}" @selected($val('specialite') == $spec)>{{ $spec }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="lieu">Lieu</label>
        <div class="input-icon">
            <i class="bi bi-geo-alt"></i>
            <input type="text" id="lieu" name="lieu" class="form-control @error('lieu') is-invalid @enderror" value="{{ $val('lieu') }}" placeholder="Ville" required>
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="date_debut">Date de début</label>
        <input type="date" id="date_debut" name="date_debut" class="form-control @error('date_debut') is-invalid @enderror" value="{{ $date('date_debut') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="date_fin">Date de fin</label>
        <input type="date" id="date_fin" name="date_fin" class="form-control @error('date_fin') is-invalid @enderror" value="{{ $date('date_fin') }}" required>
        @error('date_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="description">Description</label>
        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="9" placeholder="Missions, compétences recherchées, environnement de travail…" required>{{ $val('description') }}</textarea>
        <div class="form-text">Astuce : listez les missions avec des tirets, les retours à la ligne sont conservés.</div>
    </div>
</div>
