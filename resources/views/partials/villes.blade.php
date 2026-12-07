<datalist id="villes">
    @foreach (\App\Models\Offre::VILLES as $ville)
        <option value="{{ $ville }}">
    @endforeach
</datalist>
