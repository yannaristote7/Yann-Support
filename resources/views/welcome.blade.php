@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <div class="mx-auto mb-4" style="max-width: 200px;">
        <img src="{{ asset('images/support.svg') }}" alt="Logo YamsSupport" class="img-fluid shadow-sm rounded">
    </div>

    <h1 class="mb-3 fw-bold d-flex align-items-center justify-content-center gap-2">
        <i class="bi bi-headset text-primary"></i> Bienvenue sur <span class="text-primary">YamsSupport</span>
    </h1>
    <p class="lead mb-4 text-muted">La plateforme interne de gestion de tickets pour vos équipes.</p>

    @guest
        <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
            <a href="{{ route('login') }}" class="btn btn-lg btn-outline-primary px-4">
                <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
            </a>

            <a href="{{ route('client.register') }}" class="btn btn-lg btn-outline-success px-4">
                <i class="bi bi-person-plus me-1"></i> Créer un compte client
            </a>
        </div>
    @else
        <p class="mb-2">
            Bonjour, <strong>{{ Auth::user()->name }}</strong><br>
            <span class="text-muted small">Rôle : {{ ucfirst(Auth::user()->role) }}</span>
        </p>

        <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
            <a href="{{ route('redirect.role') }}" class="btn btn-lg btn-success px-4">
                <i class="bi bi-speedometer2 me-1"></i> Accéder à mon tableau de bord
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger btn-lg px-4"><i class="bi bi-box-arrow-right me-1"></i> Se déconnecter</button>
            </form>
        </div>
    @endguest

    <footer class="mt-5 text-muted small">
        &copy; {{ now()->year }} <strong>YamsSupport</strong> — Tous droits réservés.
    </footer>
</div>
@endsection
