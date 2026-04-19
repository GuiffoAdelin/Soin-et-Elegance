@extends('layouts.admin')

@section('title', $produit->nom_produit)

@section('content')
<div class="pt-32 pb-16 bg-white dark:bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        
        {{-- Fil d'ariane --}}
        <nav class="flex mb-8 text-sm text-gray-500">
            <a href="{{ route('boutique.index') }}" class="hover:text-orange-600">Boutique</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 dark:text-gray-100 font-medium">{{ $produit->nom_produit }}</span>
        </nav>

        <div class="grid lg:grid-cols-2 gap-16 items-start">
            
            {{-- Galerie Image --}}
            <div class="relative group">
                <div class="aspect-square rounded-[3rem] overflow-hidden shadow-2xl bg-gray-100">
                    <img src="{{ $produit->image_url ? asset('storage/' . $produit->image_url) : asset('images/placeholder.jpg') }}" 
                         alt="{{ $produit->nom_produit }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                </div>
                {{-- Badge Catégorie --}}
                <div class="absolute -top-4 -left-4 bg-orange-600 text-white px-6 py-2 rounded-full font-bold shadow-xl">
                    {{ $produit->categorie }}
                </div>
            </div>

            {{-- Informations Produit --}}
            <div class="flex flex-col">
                <h1 class="text-5xl font-black text-gray-900 dark:text-white leading-tight">
                    {{ $produit->nom_produit }}
                </h1>
                
                <div class="flex items-center gap-6 mt-6">
                    <p class="text-4xl font-bold text-amber-900 dark:text-amber-500">
                        {{ number_format($produit->prix, 0, ',', ' ') }} <span class="text-lg">FCFA</span>
                    </p>
                    @if($produit->delai_confection_jours)
                        <span class="px-4 py-1 bg-green-50 text-green-700 border border-green-100 rounded-lg text-sm font-bold">
                            Prêt en {{ $produit->delai_confection_jours }} jours
                        </span>
                    @endif
                </div>

                <div class="mt-10 border-t border-gray-100 pt-10">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Description de l'artisan</h3>
                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed text-lg">
                        {{ $produit->description ?: 'Aucune description disponible pour ce produit unique.' }}
                    </p>
                </div>

                {{-- Section Créateur --}}
                <div class="mt-8 p-6 bg-amber-50 dark:bg-gray-800 rounded-3xl flex items-center gap-4 border border-amber-100 dark:border-gray-700">
                    <div class="w-12 h-12 rounded-full bg-orange-200 flex items-center justify-center font-bold text-orange-700">
                        {{ substr($produit->tailleur->name ?? 'A', 0, 1) }}
                    </div>
                    <div>
                        <p class="text-xs text-amber-800 dark:text-amber-400 font-bold uppercase tracking-widest">Confectionné par</p>
                        <p class="font-bold text-gray-900 dark:text-white">{{ $produit->tailleur->name ?? 'Artisan Partenaire' }}</p>
                    </div>
                </div>

                {{-- Action --}}
                <div class="mt-12 flex flex-col sm:flex-row gap-4">
                    <button onclick="addToCart({{ $produit->id }}, '{{ addslashes($produit->nom_produit) }}', {{ $produit->prix }})"
                            class="flex-1 bg-orange-600 hover:bg-orange-700 text-white py-5 rounded-2xl font-black text-xl shadow-xl shadow-orange-200 transition-all hover:-translate-y-1">
                        Ajouter au panier
                    </button>
                    <button class="px-8 py-5 border-2 border-gray-200 dark:border-gray-700 rounded-2xl hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection