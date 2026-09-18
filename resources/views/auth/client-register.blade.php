@extends('layouts.app')

@section('content')
<div id="register-client" class="container py-5">
    <x-page-header title="Inscription client" icon="bi-person-plus" />

    <form @submit.prevent="submitForm">
        <div class="mb-3">
            <label for="name">Nom complet</label>
            <input type="text" v-model="form.name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email">Adresse email</label>
            <input type="email" v-model="form.email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password">Mot de passe</label>
            <input type="password" v-model="form.password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password_confirmation">Confirmer mot de passe</label>
            <input type="password" v-model="form.password_confirmation" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100"><i class="bi bi-check-circle me-1"></i> Créer mon compte</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
const app = Vue.createApp({
    data() {
        return {
            form: {
                name: '',
                email: '',
                password: '',
                password_confirmation: '',
            }
        }
    },
    methods: {
        async submitForm() {
            try {
                const response = await fetch('{{ route("client.register.submit") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(this.form)
                });

                if (response.redirected) {
                    window.location.href = response.url;
                } else {
                    alert('Erreur lors de l’inscription.');
                }
            } catch (error) {
                console.error(error);
                alert('Erreur réseau.');
            }
        }
    }
});
app.mount('#register-client');
</script>
@endpush
