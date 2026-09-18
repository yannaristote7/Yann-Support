@extends('layouts.app')

@section('content')
<x-page-header title="Ajouter un service" icon="bi-plus-circle" />

<div class="card shadow-sm border-0" style="max-width: 560px;">
    <div class="card-body">
        <form action="{{ route('admin.services.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nom du service</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Enregistrer</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
