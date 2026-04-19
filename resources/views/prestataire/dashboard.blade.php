@extends('layouts.admin')

@section('title', 'Dashboard Esthéticien')

@section('content')
<div class="p-6 lg:p-10">
    <h1 class="text-4xl font-bold text-amber-900 dark:text-white">Bienvenue, {{ auth()->user()->prenom }} 💅</h1>
    <p class="text-gray-600 dark:text-gray-400">Gestion de vos prestations beauté</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
        <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow">
            <p class="text-sm text-gray-500">Services publiés</p>
            <p class="text-5xl font-bold text-amber-600 mt-3">{{ $servicesCount ?? 0 }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow">
            <p class="text-sm text-gray-500">RDV aujourd’hui</p>
            <p class="text-5xl font-bold text-orange-600 mt-3">{{ $rdvAujourdHui ?? 0 }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow">
            <p class="text-sm text-gray-500">RDV confirmés</p>
            <p class="text-5xl font-bold text-green-600 mt-3">{{ $rdvConfirmes ?? 0 }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow">
            <p class="text-sm text-gray-500">Revenus ce mois</p>
            <p class="text-5xl font-bold text-amber-700 mt-3">{{ number_format($revenusMois ?? 0, 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <!-- Prochains RDV -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold mb-6">Prochains rendez-vous</h2>
        @if($prochainsRdv->isEmpty())
            <p class="text-gray-500">Aucun rendez-vous prévu.</p>
        @else
            <!-- Liste des RDV ici -->
        @endif
    </div>

    <div class="mt-10">
        <a href="{{ route('prestataire.produits.create') }}" 
           class="inline-flex items-center gap-3 bg-gradient-to-r from-orange-500 to-amber-600 text-white px-10 py-5 rounded-2xl font-bold hover:shadow-xl transition">
            + Ajouter un nouveau service
        </a>
    </div>
</div>
@endsection