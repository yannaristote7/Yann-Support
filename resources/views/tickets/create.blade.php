@extends('layouts.app')

@section('content')
<div id="ticket-form" data-services='@json($services)'>
    <x-page-header title="Créer un ticket" icon="bi-ticket-perforated" />

    <!-- Affichage des erreurs -->
    <div v-if="errors.length" class="alert alert-danger">
        <ul class="mb-0">
            <li v-for="error in errors">@{{ error }}</li>
        </ul>
    </div>

    <div class="card shadow-sm border-0" style="max-width: 640px;">
        <div class="card-body">
            <form @submit.prevent="submitForm" enctype="multipart/form-data">
                <!-- Étape 1 -->
                <div v-if="step === 1">
                    <label class="form-label">Quel service est concerné ?</label>
                    <select v-model="form.service_id" class="form-select">
                        <option value="" disabled selected>Sélectionnez un service</option>
                        <option v-for="service in services" :value="service.id">@{{ service.name }}</option>
                    </select>
                    <button class="btn btn-primary mt-3" @click="step++" :disabled="!form.service_id">
                        Suivant <i class="bi bi-arrow-right"></i>
                    </button>
                </div>

                <!-- Étape 2 -->
                <div v-if="step === 2">
                    <label class="form-label">Sujet de votre demande :</label>
                    <input type="text" v-model="form.subject" class="form-control" required>
                    <div class="mt-3 d-flex gap-2">
                        <button class="btn btn-outline-secondary" @click="step--"><i class="bi bi-arrow-left"></i> Retour</button>
                        <button class="btn btn-primary" @click="step++" :disabled="!form.subject">
                            Suivant <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Étape 3 -->
                <div v-if="step === 3">
                    <label class="form-label">Expliquez votre problème :</label>
                    <textarea v-model="form.message" class="form-control" required></textarea>

                    <label class="form-label mt-3">Ajoutez vos fichiers (PDF/JPG/PNG, max 3 Mo chacun) :</label>
                    <input type="file" @change="handleFiles" multiple class="form-control" accept=".jpg,.jpeg,.png,.pdf">

                    <ul v-if="files.length" class="mt-2">
                        <li v-for="file in files">@{{ file.name }}</li>
                    </ul>

                    <div class="mt-3 d-flex gap-2">
                        <button class="btn btn-outline-secondary" @click="step--"><i class="bi bi-arrow-left"></i> Retour</button>
                        <button class="btn btn-primary" @click="step++" :disabled="!form.message">
                            Suivant <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Étape 4 -->
                <div v-if="step === 4">
                    <h5 class="d-flex align-items-center gap-2"><i class="bi bi-clipboard-check text-primary"></i> Récapitulatif</h5>
                    <ul>
                        <li><strong>Service :</strong> @{{ getServiceName() }}</li>
                        <li><strong>Sujet :</strong> @{{ form.subject }}</li>
                        <li><strong>Message :</strong> @{{ form.message }}</li>
                        <li><strong>Fichiers :</strong> @{{ files.length }} fichier(s)</li>
                    </ul>
                    <div class="mt-3 d-flex gap-2">
                        <button class="btn btn-outline-secondary" @click="step--"><i class="bi bi-arrow-left"></i> Retour</button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-send-check me-1"></i> Envoyer le ticket</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const TICKET_STORE_URL = "{{ route('tickets.store') }}";

const app = Vue.createApp({
    data() {
        return {
            step: 1,
            services: [],
            form: {
                service_id: '',
                subject: '',
                message: ''
            },
            files: [],
            errors: []
        }
    },
    mounted() {
        const data = document.getElementById('ticket-form').dataset.services;
        this.services = JSON.parse(data);
    },
    methods: {
        handleFiles(e) {
            this.files = Array.from(e.target.files);
        },
        getServiceName() {
            const s = this.services.find(s => s.id == this.form.service_id);
            return s ? s.name : '';
        },
        async submitForm() {
            const data = new FormData();

            for (let key in this.form) {
                data.append(key, this.form[key]);
            }

            this.files.forEach(file => {
                data.append('files[]', file);
            });

            try {
                const response = await fetch(TICKET_STORE_URL, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: data
                });

                if (response.redirected) {
                    window.location.href = response.url;
                } else if (response.status === 422) {
                    const result = await response.json();
                    this.errors = Object.values(result.errors).flat();
                } else {
                    alert('Erreur lors de l\'envoi du ticket.');
                }
            } catch (error) {
                console.error(error);
                alert('Erreur réseau.');
            }
        }
    }
});

app.mount('#ticket-form');
</script>
@endpush
