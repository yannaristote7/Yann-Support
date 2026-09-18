@extends('layouts.app')

@section('content')
<x-page-header title="Ticket #{{ $ticket->id }}" icon="bi-ticket-perforated" />

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>{{ $ticket->subject }}</strong>
        <x-status-badge :status="$ticket->status" />
    </div>
    <div class="card-body">
        <p><strong>Client :</strong> {{ $ticket->user->name }} ({{ $ticket->user->email }})</p>
        <p><strong>Service :</strong> {{ $ticket->service->name }}</p>
        <p><strong>Message :</strong></p>
        <p class="bg-light p-3 rounded">{{ $ticket->message }}</p>

        @if($ticket->attachments->count())
            <hr>
            <p class="fw-semibold"><i class="bi bi-paperclip me-1"></i> Pièces jointes :</p>
            <ul>
                @foreach ($ticket->attachments as $file)
                    <li>
                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">
                            {{ basename($file->file_path) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>

@if ($ticket->responses->count())
    <div class="mb-4">
        <h5 class="d-flex align-items-center gap-2"><i class="bi bi-chat-left-text text-primary"></i> Réponses précédentes</h5>
        @foreach ($ticket->responses as $response)
            <div class="alert alert-secondary">
                <div class="small text-muted">
                    {{ $response->created_at->format('d/m/Y H:i') }} -
                    <strong>{{ $response->user->name }}</strong>
                </div>
                <p class="mb-0">{{ $response->message }}</p>
            </div>
        @endforeach
    </div>
@endif

<hr class="my-4">
<h5 class="d-flex align-items-center gap-2"><i class="bi bi-reply text-primary"></i> Répondre au ticket</h5>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('agent.tickets.respond', $ticket) }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="message" class="form-label">Votre réponse</label>
        <textarea name="message" id="message" rows="4" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Statut du ticket</label>
        <select name="status" id="status" class="form-select" required>
            <option value="ouvert" {{ $ticket->status === 'ouvert' ? 'selected' : '' }}>Ouvert</option>
            <option value="en_attente" {{ $ticket->status === 'en_attente' ? 'selected' : '' }}>En attente</option>
            <option value="resolu" {{ $ticket->status === 'resolu' ? 'selected' : '' }}>Résolu</option>
        </select>
    </div>

    <button class="btn btn-success"><i class="bi bi-send-check me-1"></i> Envoyer la réponse</button>
</form>
@endsection
