@extends('layouts.admin')

@section('title', 'Mes Services')

@section('content')
<div class="p-6 lg:p-10">
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-4xl font-bold text-amber-900 dark:text-amber-100">Mes Produits & Services</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Gérez tout ce que vous proposez à vos clients</p>
        </div>
        <a href="{{ route('prestataire.produits.create') }}" 
           class="bg-gradient-to-r from-orange-500 to-amber-600 text-white px-8 py-4 rounded-2xl font-bold flex items-center gap-3 hover:shadow-xl transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M12 4v16m8-8H4"/></svg>
            Ajouter un produit / service
        </a>
    </div>

    @if($produits->isEmpty())
        <div class="text-center py-20 bg-white dark:bg-gray-800 rounded-3xl">
            <p class="text-2xl text-gray-400">Vous n'avez encore rien publié</p>
            <a href="{{ route('prestataire.produits.create') }}" class="mt-6 inline-block text-orange-600 font-bold">Commencer maintenant →</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($produits as $produit)
                <div class="bg-white dark:bg-gray-800 rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all group">
                    <div class="h-64 bg-cover bg-center relative" 
                         style="background-image: url('{{ $produit->image_url ? asset('storage/' . $produit->image_url) : 'https://via.placeholder.com/600x400?text=Pas+d\'image' }}')">
                        <span class="absolute top-4 right-4 px-4 py-1 text-xs font-bold rounded-full 
                            {{ $produit->statut == 'publie' ? 'bg-green-500 text-white' : 'bg-amber-500 text-white' }}">
                            {{ ucfirst($produit->statut) }}
                        </span>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-lg mb-1 line-clamp-2">{{ $produit->nom_produit }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $produit->categorie }}</p>
                        
                        <div class="flex justify-between items-end">
                            <div>
                                <span class="text-2xl font-bold text-orange-600">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                                @if($produit->prix_sur_mesure)
                                    <span class="text-xs text-amber-600 block">Sur mesure : {{ number_format($produit->prix_sur_mesure, 0, ',', ' ') }} FCFA</span>
                                @endif
                            </div>
                            <div class="flex gap-3">
                                <a href="{{ route('prestataire.produits.edit', $produit) }}" 
                                   class="px-4 py-2 text-amber-600 hover:bg-amber-50 rounded-xl transition">Modifier</a>
                                <form action="{{ route('prestataire.produits.destroy', $produit) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 text-red-600 hover:bg-red-50 rounded-xl transition">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection