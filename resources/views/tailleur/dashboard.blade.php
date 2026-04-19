@extends('layouts.admin')

@section('title', 'Dashboard Tailleur')

@section('content')
<div class="p-6 lg:p-10">
    <h1 class="text-4xl font-bold text-amber-900 dark:text-white">Bienvenue, {{ auth()->user()->prenom }} 👋</h1>
    <p class="text-gray-600 dark:text-gray-400">Voici l'état de votre atelier</p>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
        <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow">
            <p class="text-sm text-gray-500">Produits publiés</p>
            <p class="text-5xl font-bold text-amber-600 mt-3">{{ $produitsCount ?? 0 }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow">
            <p class="text-sm text-gray-500">Commandes en cours</p>
            <p class="text-5xl font-bold text-orange-600 mt-3">{{ $commandesEnCours ?? 0 }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow">
            <p class="text-sm text-gray-500">Commandes livrées</p>
            <p class="text-5xl font-bold text-green-600 mt-3">{{ $commandesLivrees ?? 0 }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow">
            <p class="text-sm text-gray-500">Revenus ce mois</p>
            <p class="text-5xl font-bold text-amber-700 mt-3">{{ number_format($revenusMois ?? 0, 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <!-- Dernières commandes -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold mb-6">Dernières commandes</h2>
        @if($dernieresCommandes->isEmpty())
            <p class="text-gray-500">Aucune commande pour le moment.</p>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-3xl overflow-hidden">
                <table class="w-full">
                    <thead class="bg-amber-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-left">Commande</th>
                            <th class="px-6 py-4 text-left">Client</th>
                            <th class="px-6 py-4 text-left">Montant</th>
                            <th class="px-6 py-4 text-left">Statut</th>
                            <th class="px-6 py-4 text-center">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dernieresCommandes as $cmd)
                        <tr class="border-t dark:border-gray-700">
                            <td class="px-6 py-4">#{{ $cmd->id }}</td>
                            <td class="px-6 py-4">{{ $cmd->client?->nom ?? 'Client' }}</td>
                            <td class="px-6 py-4 font-bold text-orange-600">{{ number_format($cmd->montant_total, 0, ',', ' ') }} FCFA</td>
                            <td class="px-6 py-4">
                                <span class="px-4 py-1 rounded-full text-xs font-bold
                                    @if($cmd->statut_commande == 'livree') bg-green-100 text-green-700
                                    @else bg-amber-100 text-amber-700 @endif">
                                    {{ ucfirst($cmd->statut_commande) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm">{{ $cmd->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-10">
        <a href="{{ route('tailleur.produits.create') }}" 
           class="inline-flex items-center gap-3 bg-gradient-to-r from-orange-500 to-amber-600 text-white px-10 py-5 rounded-2xl font-bold hover:shadow-xl transition">
            + Ajouter un nouveau produit
        </a>
    </div>
</div>
@endsection