<x-guest-layout>
    <h2 class="h5 mb-3 text-center">Mot de passe oublié</h2>

    <div class="text-muted small mb-3">
        {{ __('Indiquez votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.') }}
    </div>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="d-flex justify-content-end">
            <x-primary-button>
                <i class="bi bi-envelope me-1"></i> {{ __('Envoyer le lien') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
