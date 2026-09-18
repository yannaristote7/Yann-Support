@extends('layouts.app')

@section('content')
<x-page-header title="Ticket #{{ $ticket->id }} – {{ $ticket->subject }}" icon="bi-ticket-perforated" />

<div class="card shadow-sm border-0">
    <div class="card-body">
        <p><strong>Service :</strong> {{ $ticket->service->name }}</p>
        <p><strong>Message :</strong> {{ $ticket->message }}</p>
        <p><strong>Statut :</strong> <x-status-badge :status="$ticket->status" /></p>

        @if($ticket->attachments->count())
            <p class="fw-semibold"><i class="bi bi-paperclip me-1"></i> Fichiers joints :</p>
            <ul>
                @foreach($ticket->attachments as $file)
                    <li><a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">Voir fichier</a></li>
                @endforeach
            </ul>
        @endif

        @if($ticket->responses->count())
            <hr>
            <h5 class="d-flex align-items-center gap-2"><i class="bi bi-chat-left-text text-primary"></i> Réponses de l'agent</h5>
            @foreach($ticket->responses as $response)
                <div class="border rounded p-2 mb-2">
                    <strong>{{ $response->user->name }}</strong> :
                    {{ $response->message }}
                    <br>
                    <small class="text-muted">{{ $response->created_at->format('d/m/Y H:i') }}</small>
                </div>
            @endforeach
        @endif
    </div>
</div>

<a href="{{ route('client.tickets.index') }}" class="btn btn-outline-secondary mt-3">
    <i class="bi bi-arrow-left me-1"></i> Retour
</a>
@endsection
