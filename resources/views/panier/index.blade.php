@extends('layouts.admin')

@section('content')
<div class="pt-24 pb-16 bg-gradient-to-br from-orange-50 to-amber-50 dark:from-gray-950 dark:to-gray-900 min-h-screen">
    <div class="max-w-6xl mx-auto px-6">
        
        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl overflow-hidden border border-orange-100">
            {{-- En-tête --}}
            <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-8 py-6">
                <h1 class="text-3xl font-bold text-white flex items-center gap-3">
                    <span class="text-4xl">🛒</span> Mon Panier
                </h1>
                <p class="text-amber-100 mt-1">Vérifiez vos articles avant de finaliser votre commande d'élégance.</p>
            </div>

            @if($panierItems->isEmpty())
                {{-- Panier Vide --}}
                <div class="text-center py-20">
                    <div class="bg-orange-50 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <p class="text-xl text-gray-500 font-medium">Votre panier est encore vide...</p>
                    <a href="{{ route('boutique.index') }}" class="mt-8 inline-block bg-orange-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-orange-700 transition shadow-lg">
                        🛍️ Aller à la boutique
                    </a>
                </div>
            @else
                {{-- Tableau des Produits --}}
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="px-8 py-5 text-left text-xs font-black uppercase tracking-widest text-gray-400">Produit</th>
                                <th class="px-8 py-5 text-left text-xs font-black uppercase tracking-widest text-gray-400">Prix</th>
                                <th class="px-8 py-5 text-center text-xs font-black uppercase tracking-widest text-gray-400">Quantité</th>
                                <th class="px-8 py-5 text-left text-xs font-black uppercase tracking-widest text-gray-400">Sous-total</th>
                                <th class="px-8 py-5 text-center text-xs font-black uppercase tracking-widest text-gray-400">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($panierItems as $item)
                            <tr class="hover:bg-orange-50/30 transition">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-20 h-20 rounded-2xl overflow-hidden shadow-sm">
                                            <img src="{{ $item->produit->image_url ? asset('storage/' . $item->produit->image_url) : asset('images/placeholder.jpg') }}" 
                                                 class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900 dark:text-white">{{ $item->produit->nom_produit }}</h3>
                                            <span class="text-xs px-2 py-1 bg-gray-100 rounded-md text-gray-500 uppercase">{{ $item->produit->categorie }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-gray-600 font-medium">
                                    {{ number_format($item->produit->prix, 0, ',', ' ') }} <small>FCFA</small>
                                </td>
                                <td class="px-8 py-6 text-center font-bold text-gray-900">
                                    {{ $item->quantite }}
                                </td>
                                <td class="px-8 py-6 font-black text-orange-600">
                                    {{ number_format($item->quantite * $item->produit->prix, 0, ',', ' ') }} <small>FCFA</small>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <form action="{{ route('panier.supprimer', $item->id) }}" method="POST" onsubmit="return confirm('Retirer cet article ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Barre de Total Simple --}}
                <div class="px-8 py-6 bg-orange-50/50 flex justify-between items-center border-t border-orange-100">
                    <span class="text-gray-500 font-bold uppercase tracking-widest text-sm">Montant Total :</span>
                    <span class="text-3xl font-black text-amber-900">{{ number_format($total, 0, ',', ' ') }} <small class="text-sm">FCFA</small></span>
                </div>

                {{-- FORMULAIRE DE COMMANDE UNIQUE --}}
                <div class="p-8 lg:p-12 bg-white">
                    <form action="{{ route('commandes.store') }}" method="POST" class="max-w-3xl mx-auto bg-gray-50 rounded-[2rem] p-8 border border-gray-100">
                        @csrf
                        <h2 class="text-2xl font-bold text-gray-900 mb-8 flex items-center gap-2">
                            📍 Détails de livraison
                        </h2>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700 ml-2">Adresse précise</label>
                                <input type="text" name="adresse_livraison" required 
                                       class="w-full px-6 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 shadow-sm"
                                       placeholder="Ex: Yaoundé, Quartier Bastos, Rue 1.022">
                            </div>
                            
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-700 ml-2">Numéro de téléphone</label>
                                <input type="text" name="telephone" required 
                                       class="w-full px-6 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 shadow-sm"
                                       placeholder="Ex: 699 00 11 22">
                            </div>
                        </div>

                        <div class="mt-6 space-y-2">
                            <label class="text-sm font-bold text-gray-700 ml-2">Mode de paiement préféré</label>
                            <select name="mode_paiement" class="w-full px-6 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 shadow-sm bg-white">
                                <option value="cash">Paiement Cash à la livraison</option>
                                <option value="orange_money">Orange Money</option>
                                <option value="mtn_money">MTN MoMo</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full mt-10 bg-gradient-to-r from-orange-600 to-amber-600 text-white py-5 rounded-[1.5rem] font-black text-xl hover:scale-[1.02] transition shadow-xl shadow-orange-200">
                            VALIDER MA COMMANDE ({{ number_format($total, 0, ',', ' ') }} FCFA)
                        </button>
                    </form>

                    <div class="flex justify-center mt-8 gap-6">
                        <form action="{{ route('panier.vider') }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment vider votre panier ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-400 font-bold hover:text-red-600 underline decoration-2 underline-offset-4">
                                Vider le panier
                            </button>
                        </form>
                        <a href="{{ route('boutique.index') }}" class="text-sm text-gray-400 font-bold hover:text-orange-600 underline decoration-2 underline-offset-4">
                            Continuer mes achats
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection