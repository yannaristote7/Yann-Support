@extends('layouts.app')

@section('content')
<x-page-header title="Détail du ticket" icon="bi-ticket-perforated" />

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h4>{{ $ticket->subject }}</h4>
        <p>
            <strong>Client :</strong> {{ $ticket->user->name }}<br>
            <strong>Service :</strong> {{ $ticket->service->name }}<br>
            <strong>Statut :</strong> <x-status-badge :status="$ticket->status" />
        </p>
        <p><strong>Message :</strong><br>{!! nl2br(e($ticket->message)) !!}</p>

        @if($ticket->attachments->count())
            <hr>
            <p class="fw-semibold"><i class="bi bi-paperclip me-1"></i> Pièces jointes :</p>
            <ul>
                @foreach($ticket->attachments as $file)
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

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white">
        <i class="bi bi-sliders me-1"></i> Modifier le statut du ticket
    </div>
    <div class="card-body">
        <form action="{{ route('admin.tickets.updateStatus', $ticket) }}" method="POST" class="d-flex gap-3 align-items-center">
            @csrf
            @method('PATCH')
            <select name="status" class="form-select w-auto">
                <option value="ouvert" {{ $ticket->status === 'ouvert' ? 'selected' : '' }}>Ouvert</option>
                <option value="en_attente" {{ $ticket->status === 'en_attente' ? 'selected' : '' }}>En attente</option>
                <option value="resolu" {{ $ticket->status === 'resolu' ? 'selected' : '' }}>Résolu</option>
            </select>
            <button class="btn btn-sm btn-primary"><i class="bi bi-check-lg me-1"></i> Mettre à jour</button>
        </form>
    </div>
</div>

@if($ticket->responses->count())
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white"><i class="bi bi-chat-left-text me-1"></i> Réponses</div>
        <ul class="list-group list-group-flush">
            @foreach($ticket->responses as $response)
                <li class="list-group-item">
                    <strong>{{ $response->user->name }}</strong> <span class="text-muted">({{ $response->created_at->diffForHumans() }})</span>
                    <p class="mb-0">{{ $response->message }}</p>
                </li>
            @endforeach
        </ul>
    </div>
@endif
@endsection
