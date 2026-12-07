@extends('layouts.app')

@section('title', __('Offres de stage'))

@section('content')
<x-page-header :titre="__('Offres de stage')" :sous-titre="__('Parcourez toutes les offres publiées par nos entreprises partenaires.')" :fil="['Offres de stage' => null]" />
@include('offres._liste', ['action' => route('offres.index')])
@endsection
