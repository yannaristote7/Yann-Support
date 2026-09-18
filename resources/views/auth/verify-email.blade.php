<x-guest-layout>
    <h2 class="h5 mb-3 text-center">Vérification de l'email</h2>

    <div class="text-muted small mb-3">
        {{ __("Merci de votre inscription ! Avant de commencer, pouvez-vous vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer ? Si vous n'avez pas reçu l'email, nous pouvons vous en envoyer un autre.") }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small">
            {{ __('Un nouveau lien de vérification a été envoyé à l\'adresse email fournie lors de votre inscription.') }}
        </div>
    @endif

    <div class="d-flex align-items-center justify-content-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                <i class="bi bi-envelope-check me-1"></i> {{ __("Renvoyer l'email de vérification") }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link btn-sm text-decoration-none">
                {{ __('Déconnexion') }}
            </button>
        </form>
    </div>
</x-guest-layout>
