@props(['user', 'size' => ''])
@php $classes = 'avatar ' . ($size ? 'avatar-' . $size : '') . ' c' . ((($user->id ?? 0) % 6) + 1); @endphp
@if ($user?->photo)
    <img src="{{ $user->photo_url }}" alt="{{ $user->nom_affiche }}" {{ $attributes->merge(['class' => $classes . ' avatar-img']) }}>
@else
    <span {{ $attributes->merge(['class' => $classes]) }} title="{{ $user->nom_affiche ?? '' }}">{{ $user->initiales ?? '?' }}</span>
@endif
