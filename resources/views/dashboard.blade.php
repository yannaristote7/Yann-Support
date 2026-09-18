@extends('layouts.app')

@section('content')
<x-page-header title="Bienvenue sur le tableau de bord" icon="bi-speedometer2" />

<p>
    Vous êtes connecté en tant que <strong>{{ auth()->user()->role }}</strong>.
</p>

@if (auth()->user()->role === 'admin')
    <p><i class="bi bi-arrow-right me-1"></i> Accès au <a href="{{ route('admin.dashboard') }}">dashboard admin</a></p>
@elseif (auth()->user()->role === 'agent')
    <p><i class="bi bi-arrow-right me-1"></i> Voir les <a href="{{ route('agent.dashboard') }}">tickets à traiter</a></p>
@else
    <p><i class="bi bi-arrow-right me-1"></i> Voir vos <a href="{{ route('client.tickets.index') }}">tickets envoyés</a></p>
@endif
@endsection
