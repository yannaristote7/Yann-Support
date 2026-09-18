<x-guest-layout>
    <h2 class="h5 mb-3 text-center">Confirmation requise</h2>

    <div class="text-muted small mb-3">
        {{ __('Ceci est une zone sécurisée. Merci de confirmer votre mot de passe avant de continuer.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="password" :value="__('Mot de passe')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="d-flex justify-content-end">
            <x-primary-button>
                <i class="bi bi-shield-check me-1"></i> {{ __('Confirmer') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
