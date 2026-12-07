@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 560px">
    <x-empty icone="check2-circle" :titre="__('Vous êtes connecté')" :texte="__('Accédez à votre espace depuis le menu.')">
        <a href="{{ route('home') }}" class="btn btn-primary">{{ __('Mon espace') }}</a>
    </x-empty>
</div>
@endsection
