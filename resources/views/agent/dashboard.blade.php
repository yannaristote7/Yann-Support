@extends('layouts.app')

@section('content')
<x-page-header title="Tableau de bord Agent" icon="bi-speedometer2" />

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <i class="bi bi-ticket-perforated fs-1 text-primary mb-2 d-block"></i>
                <h5 class="card-title">Voir les tickets</h5>
                <p class="card-text">Consulter les tickets attribués.</p>
                <a href="{{ route('agent.tickets.index') }}" class="btn btn-primary">Accéder</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <i class="bi bi-person-circle fs-1 text-primary mb-2 d-block"></i>
                <h5 class="card-title">Mon profil</h5>
                <p class="card-text">Modifier mes informations ou mon mot de passe.</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">Modifier</a>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('logout') }}" method="POST" class="mt-4 text-center">
    @csrf
    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i> Se déconnecter</button>
</form>
@endsection
