@extends('layouts.app')

@section('content')
<x-page-header title="Modifier le service" icon="bi-pencil-square" />

<div class="card shadow-sm border-0" style="max-width: 560px;">
    <div class="card-body">
        <form action="{{ route('admin.services.update', $service) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nom du service</label>
                <input type="text" name="name" value="{{ old('name', $service->name) }}" class="form-control" required>
                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Mettre à jour</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Retour</a>
            </div>
        </form>
    </div>
</div>
@endsection
