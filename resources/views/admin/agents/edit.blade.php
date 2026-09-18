@extends('layouts.app')

@section('content')
<x-page-header title="Modifier l'agent" icon="bi-pencil-square" />

<div class="card shadow-sm border-0 mb-4" style="max-width: 560px;">
    <div class="card-body">
        <form action="{{ route('admin.agents.update', $agent) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $agent->name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $agent->email) }}" required>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Enregistrer les modifications</button>
                <a href="{{ route('admin.agents.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>

<form action="{{ route('admin.agents.reset-password', $agent) }}" method="POST" onsubmit="return confirm('Réinitialiser le mot de passe de cet agent ?')">
    @csrf
    <button type="submit" class="btn btn-outline-warning">
        <i class="bi bi-arrow-repeat me-1"></i> Réinitialiser le mot de passe
    </button>
</form>
@endsection
