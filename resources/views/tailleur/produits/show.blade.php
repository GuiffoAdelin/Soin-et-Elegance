@extends('layouts.admin')

@section('title', 'Détail - ' . $produit->nom_produit)

@section('content')
<div class="max-w-5xl mx-auto p-6 lg:p-10">
    <a href="{{ route('tailleur.produits.index') }}" class="text-amber-600 hover:underline mb-6 inline-block">← Retour à mes produits</a>

    <div class="grid md:grid-cols-2 gap-12">
        <!-- Image principale -->
        <div>
            @if($produit->image_url)
                <img src="{{ asset('storage/' . $produit->image_url) }}" 
                     class="w-full rounded-3xl shadow-2xl" alt="{{ $produit->nom_produit }}">
            @else
                <div class="bg-gray-200 dark:bg-gray-700 rounded-3xl h-96 flex items-center justify-center">
                    Pas d'image
                </div>
            @endif
        </div>

        <!-- Infos -->
        <div>
            <h1 class="text-4xl font-bold text-amber-900 dark:text-amber-100">{{ $produit->nom_produit }}</h1>
            <p class="text-2xl text-orange-600 font-bold mt-2">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>

            <div class="mt-6 flex gap-3">
                <span class="px-4 py-1 bg-green-100 text-green-700 rounded-full text-sm">
                    {{ ucfirst($produit->statut) }}
                </span>
                <span class="px-4 py-1 bg-amber-100 text-amber-700 rounded-full text-sm">
                    {{ $produit->categorie }}
                </span>
            </div>

            <div class="mt-8">
                <h3 class="font-semibold text-lg mb-3">Description</h3>
                <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $produit->description }}</p>
            </div>

            @if($produit->tailles)
            <div class="mt-8">
                <h3 class="font-semibold text-lg mb-3">Tailles disponibles</h3>
                <p class="text-gray-700">{{ $produit->tailles }}</p>
            </div>
            @endif

            <div class="mt-10 flex gap-4">
                <a href="{{ route('tailleur.produits.edit', $produit) }}" 
                   class="flex-1 text-center py-4 bg-amber-600 text-white font-bold rounded-2xl hover:bg-amber-700">
                    Modifier le produit
                </a>
                <form action="{{ route('tailleur.produits.destroy', $produit) }}" method="POST" class="flex-1">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Supprimer ce produit ?')" 
                            class="w-full py-4 bg-red-600 text-white font-bold rounded-2xl hover:bg-red-700">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection