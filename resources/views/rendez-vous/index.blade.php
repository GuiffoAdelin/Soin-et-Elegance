@extends('layouts.admin')

@section('title', 'Gestion des Rendez-vous')

@section('content')
<div class="p-6 lg:p-10">
    {{-- En-tête Dynamique --}}
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-4xl font-bold text-amber-900 dark:text-amber-100 font-serif">
                {{ auth()->user()->role === 'estheticien' ? 'Planning de Soins' : 'Mes Réservations' }}
            </h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">
                {{ auth()->user()->role === 'estheticien' ? 'Gérez vos rendez-vous clients' : 'Suivez vos sessions de beauté à venir' }}
            </p>
        </div>

        {{-- Le bouton Nouveau RDV n'est visible que pour le Client --}}
        @if(auth()->user()->role === 'client')
            <a href="{{ route('boutique.index') }}" 
               class="bg-orange-600 text-white px-6 py-3 rounded-2xl font-bold shadow-lg hover:bg-orange-700 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Réserver un service
            </a>
        @endif
    </div>

    @if($rendezVous->isEmpty())
        <div class="text-center py-20 bg-white rounded-[2.5rem] border border-dashed border-amber-200">
            <p class="text-xl text-gray-500 font-medium">Aucun rendez-vous trouvé.</p>
        </div>
    @else
        <div class="grid gap-4">
            @foreach($rendezVous as $rdv)
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 flex justify-between items-center">
                    
                    <div class="flex items-center gap-5">
                        {{-- Badge Date --}}
                        <div class="flex flex-col items-center justify-center w-14 h-14 bg-amber-50 rounded-xl text-amber-700 font-bold border border-amber-100">
                            <span class="text-[10px] uppercase">{{ $rdv->date_heure_rdv->format('M') }}</span>
                            <span class="text-lg">{{ $rdv->date_heure_rdv->format('d') }}</span>
                        </div>

                        <div>
                            <h3 class="font-bold text-lg text-gray-900">
                                {{ $rdv->soin->nom_soin ?? 'Service Beauté' }}
                            </h3>
                            <p class="text-sm text-gray-500">
                                <span class="font-medium text-orange-600">
                                    {{-- Si je suis l'esthéticien, je vois le nom du client. Si je suis le client, je vois l'esthéticien --}}
                                    @if(auth()->user()->role === 'estheticien')
                                        Client : {{ $rdv->client->prenom }} {{ $rdv->client->name }}
                                    @else
                                        Expert : {{ $rdv->estheticien->prenom ?? 'Esthéticien' }}
                                    @endif
                                </span>
                                • {{ $rdv->date_heure_rdv->format('H:i') }} ({{ $rdv->soin->duree_minutes ?? '?' }} min)
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest
                            {{ $rdv->statut === 'confirme' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $rdv->statut }}
                        </span>

                        {{-- Actions pour l'esthéticien : Confirmer ou Annuler --}}
                        @if(auth()->user()->role === 'estheticien' && $rdv->statut === 'en_attente')
                             <form action="{{ route('rendez-vous.confirmer', $rdv->id) }}" method="POST">
                                 @csrf @method('PATCH')
                                 <button class="text-green-600 font-bold text-sm">Valider</button>
                             </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection