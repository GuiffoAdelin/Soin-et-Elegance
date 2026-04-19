@extends('layouts.admin')

@section('title', 'Mes Produits - Soin & Élégance')

@section('content')
<div class="p-6 lg:p-10">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
        <div>
            <h1 class="text-4xl font-extrabold text-amber-900 dark:text-amber-100">Mes Produits</h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">
                {{ $produits->total() }} produit(s)
            </p>
        </div>
        <a href="{{ route('tailleur.produits.create') }}" 
           class="bg-gradient-to-r from-orange-500 to-amber-600 text-white px-8 py-4 rounded-xl shadow-lg hover:shadow-xl hover:from-orange-600 hover:to-amber-700 transition transform hover:scale-105">
            + Créer un nouveau produit
        </a>
        <a href="{{ route('tailleur.dashboard') }}" 
           class="bg-gradient-to-r from-orange-500 to-amber-600 text-white px-8 py-4 rounded-xl shadow-lg hover:shadow-xl hover:from-orange-600 hover:to-amber-700 transition transform hover:scale-105">
            Tableau de bord
        </a>
    </div>

    @if($produits->isEmpty())
        <div class="text-center py-20 bg-white dark:bg-gray-800 rounded-3xl shadow-xl">
            <h3 class="text-2xl font-semibold text-gray-600 dark:text-gray-400">Aucun produit pour le moment</h3>
            <a href="{{ route('tailleur.produits.create') }}" class="mt-8 inline-block px-10 py-4 bg-orange-500 text-white font-bold rounded-xl hover:bg-orange-600 transition">
                Ajouter mon premier produit
            </a>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($produits as $produit)
                <div class="bg-white dark:bg-gray-800 rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    
                    <!-- Image -->
                    @if($produit->image_url)
                        <div class="h-48 bg-cover bg-center" 
                             style="background-image: url('{{ asset('storage/' . $produit->image_url) }}')"></div>
                    @else
                        <div class="h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-400">
                            Pas d'image
                        </div>
                    @endif

                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-amber-900 dark:text-amber-100 line-clamp-2">
                                {{ $produit->nom_produit }}
                            </h3>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                @if($produit->statut === 'disponible') bg-green-100 text-green-700 
                                @elseif($produit->statut === 'indisponible') bg-red-100 text-red-700 
                                @else bg-amber-100 text-amber-700 @endif">
                                {{ ucfirst(str_replace('_', ' ', $produit->statut)) }}
                            </span>
                        </div>

                        <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-3 mb-4">
                            {{ $produit->description ?? 'Aucune description' }}
                        </p>

                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-orange-600">
                                {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
                            </span>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <a href="{{ route('tailleur.produits.edit', $produit) }}" 
                               class="flex-1 text-center py-3 bg-amber-100 text-amber-800 rounded-xl hover:bg-amber-200 transition">
                                Modifier
                            </a>
                            <form action="{{ route('tailleur.produits.destroy', $produit) }}" method="POST" class="flex-1">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Supprimer ce produit ?')" 
                                        class="w-full py-3 bg-red-100 text-red-700 rounded-xl hover:bg-red-200 transition">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $produits->links() }}
        </div>
    @endif
</div>
@endsection