@extends('layouts.admin')

@section('content')
<div class="pt-24 pb-16 max-w-4xl mx-auto px-6" x-data="appointmentHandler()">
    <h1 class="text-4xl font-bold mb-8 font-serif text-amber-900">Réserver votre soin</h1>

    <form method="POST" action="{{ route('rendez-vous.store') }}" class="bg-white rounded-[2.5rem] p-10 shadow-2xl border border-orange-50">
        @csrf
        <input type="hidden" name="id_soin" value="{{ $service->id }}">

        <div class="space-y-8">
            {{-- Résumé du service --}}
            <div class="flex items-center gap-6 p-6 bg-amber-50 rounded-3xl">
                <div class="w-20 h-20 rounded-2xl bg-orange-200 overflow-hidden">
                     <img src="{{ $service->image_soin ? asset('storage/'.$service->image_soin) : asset('images/default.jpg') }}" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="text-sm text-amber-800 font-bold uppercase tracking-wider">Prestation</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $service->nom_soin }}</p>
                    <p class="text-orange-600 font-semibold">{{ number_format($service->prix, 0) }} FCFA • {{ $service->duree_minutes }} min</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Choix de la Date --}}
                <div>
                    <label class="block text-sm font-bold mb-3 text-gray-700">1. Choisir le jour</label>
                    <input type="date" id="date_rdv" min="{{ date('Y-m-d') }}" 
                           @change="updateHours()"
                           class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:ring-2 focus:ring-orange-500 outline-none transition-all">
                </div>

                {{-- Choix de l'Heure --}}
                <div>
                    <label class="block text-sm font-bold mb-3 text-gray-700">2. Créneaux disponibles</label>
                    <select name="heure_rdv" id="heure_rdv" required x-model="selectedHour"
                            :disabled="!hours.length"
                            class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:ring-2 focus:ring-orange-500 outline-none transition-all disabled:opacity-50">
                        <option value="">Sélectionnez d'abord une date</option>
                        <template x-for="hour in hours" :key="hour">
                            <option :value="hour" x-text="hour"></option>
                        </template>
                    </select>
                </div>
            </div>

            {{-- Input caché pour envoyer le format complet datetime à Laravel --}}
            <input type="hidden" name="date_heure_rdv" :value="formatFinalDateTime()">

            <div x-show="hours.length === 0 && dateSelected" class="p-4 bg-red-50 text-red-600 rounded-xl text-sm">
                Aucune disponibilité pour cette date. Veuillez en choisir une autre.
            </div>

            <button type="submit" :disabled="!selectedHour"
                    class="w-full bg-gradient-to-r from-orange-600 to-amber-600 text-white py-5 rounded-2xl font-bold text-lg shadow-lg hover:shadow-orange-200 transition-all disabled:grayscale">
                Confirmer mon rendez-vous
            </button>
        </div>
    </form>
</div>

<script>
function appointmentHandler() {
    return {
        hours: [],
        dateSelected: '',
        selectedHour: '',
        async updateHours() {
            this.dateSelected = document.getElementById('date_rdv').value;
            this.selectedHour = '';
            if(!this.dateSelected) return;

            try {
                const response = await fetch(`{{ route('api.disponibilites') }}?date=${this.dateSelected}&service_id={{ $service->id }}`);
                this.hours = await response.json();
            } catch (error) {
                console.error("Erreur lors de la récupération des créneaux", error);
            }
        },
        formatFinalDateTime() {
            if(this.dateSelected && this.selectedHour) {
                return `${this.dateSelected} ${this.selectedHour}:00`;
            }
            return '';
        }
    }
}
</script>
@endsection