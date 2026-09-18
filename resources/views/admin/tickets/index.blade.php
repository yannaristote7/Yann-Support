@extends('layouts.app')

@section('content')
<x-page-header title="Tous les tickets" icon="bi-ticket-perforated" />

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(request('status'))
    <div class="alert alert-info">
        Tickets affichés :
        <strong>{{ str_replace('_', ' ', ucfirst(request('status'))) }}</strong>
    </div>
@endif

@forelse($tickets as $ticket)
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $ticket->subject }}</h5>
            <p class="card-text">
                <strong>Client :</strong> {{ $ticket->user->name }} <br>
                <strong>Service :</strong> {{ $ticket->service->name }} <br>
                <strong>Statut :</strong>
                <x-status-badge :status="$ticket->status" />
            </p>
            <a href="{{ route('admin.tickets.show', $ticket) }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-eye me-1"></i> Voir le ticket
            </a>
        </div>
    </div>
@empty
    <p class="text-muted">Aucun ticket trouvé.</p>
@endforelse
@endsection
