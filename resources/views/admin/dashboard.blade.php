@extends('layouts.app')

@section('content')
<x-page-header title="Tableau de bord Administrateur" icon="bi-speedometer2" />

{{-- Cartes de navigation --}}
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <i class="bi bi-person-badge fs-1 text-primary mb-2 d-block"></i>
                <h5 class="card-title">Gestion des agents</h5>
                <p class="card-text">Créer, modifier et gérer les comptes agents.</p>
                <a href="{{ route('admin.agents.index') }}" class="btn btn-primary">Accéder</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <i class="bi bi-gear fs-1 text-primary mb-2 d-block"></i>
                <h5 class="card-title">Services</h5>
                <p class="card-text">Ajouter, modifier ou supprimer les services proposés.</p>
                <a href="{{ route('admin.services.index') }}" class="btn btn-primary">Accéder</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <i class="bi bi-ticket-perforated fs-1 text-primary mb-2 d-block"></i>
                <h5 class="card-title">Tous les tickets</h5>
                <p class="card-text">Consulter l'ensemble des tickets créés par les clients.</p>
                <a href="{{ route('admin.tickets.index') }}" class="btn btn-primary">Accéder</a>
            </div>
        </div>
    </div>
</div>

{{-- Section Statistiques --}}
<h2 class="h5 mb-4 d-flex align-items-center gap-2">
    <i class="bi bi-bar-chart-line text-primary"></i> Statistiques générales
</h2>

<div class="row g-4">
    <x-admin.statbox
        title="Total tickets"
        :value="$totalTickets"
        icon="bi-ticket-perforated"
        link="{{ route('admin.tickets.index') }}"
    />

    <x-admin.statbox
        title="Résolus"
        :value="$ticketsResolus"
        icon="bi-check-circle-fill"
        link="{{ route('admin.tickets.index', ['status' => 'resolu']) }}"
    />

    <x-admin.statbox
        title="En attente"
        :value="$ticketsAttente"
        icon="bi-hourglass-split"
        link="{{ route('admin.tickets.index', ['status' => 'en_attente']) }}"
    />

    <x-admin.statbox
        title="Ouverts"
        :value="$ticketsOuverts"
        icon="bi-exclamation-circle-fill"
        link="{{ route('admin.tickets.index', ['status' => 'ouvert']) }}"
    />

    <x-admin.statbox
        title="Agents"
        :value="$totalAgents"
        icon="bi-people-fill"
        link="{{ route('admin.agents.index') }}"
    />

    <x-admin.statbox
        title="Clients"
        :value="$totalClients"
        icon="bi-person-badge-fill"
        link="{{ route('admin.clients.index') }}"
    />
</div>
@endsection
