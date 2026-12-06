@extends('layouts.app')

@section('title', 'Offres de stage')

@section('content')
<x-page-header titre="Offres de stage" sous-titre="Parcourez toutes les offres publiées par nos entreprises partenaires." :fil="['Offres de stage' => null]" />
@include('offres._liste', ['action' => route('offres.index')])
@endsection
