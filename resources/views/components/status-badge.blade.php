@props(['status'])

@php
    $map = [
        'ouvert' => ['bg-primary', 'Ouvert'],
        'en_attente' => ['bg-warning text-dark', 'En attente'],
        'resolu' => ['bg-success', 'Résolu'],
    ];
    [$class, $label] = $map[$status] ?? ['bg-secondary', ucfirst($status)];
@endphp

<span {{ $attributes->merge(['class' => "badge $class"]) }}>{{ $label }}</span>
