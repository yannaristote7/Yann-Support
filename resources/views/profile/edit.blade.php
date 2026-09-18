@extends('layouts.app')

@section('content')
<x-page-header title="Modifier mon profil" icon="bi-person-circle" />

<div class="card shadow-sm border-0" style="max-width: 560px;">
    <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label for="name" class="form-label">Nom</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Adresse email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Enregistrer</button>
        </form>
    </div>
</div>
@endsection
