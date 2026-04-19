@extends('layouts.admin')

@section('content')
<div class="p-6 lg:p-10 max-w-4xl mx-auto">
    <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-gray-100">
        <div class="bg-orange-600 p-8 text-white flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">Commande #{{ $commande->id }}</h1>
                <p class="opacity-80">Passée le {{ $commande->date_commande->format('d/m/Y à H:i') }}</p>
            </div>
            <span class="px-4 py-2 bg-white/20 backdrop-blur rounded-full text-sm font-bold uppercase">
                {{ $commande->statut_commande }}
            </span>
        </div>

        <div class="p-8">
            <div class="mb-8">
                <h3 class="text-lg font-bold mb-4">Articles commandés</h3>
                <div class="space-y-4">
                    @foreach($commande->items as $item)
                    <div class="flex justify-between items-center border-b pb-4">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-gray-100 rounded-xl overflow-hidden">
                                <img src="{{ asset('storage/'.$item->produit->image_url) }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <p class="font-bold">{{ $item->produit->nom_produit }}</p>
                                <p class="text-sm text-gray-500">Qté: {{ $item->quantite }}</p>
                            </div>
                        </div>
                        <p class="font-bold">{{ number_format($item->sous_total, 0) }} FCFA</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-gray-50 rounded-3xl p-6 flex justify-between items-center">
                <span class="text-xl font-bold text-gray-700">Total payé</span>
                <span class="text-3xl font-black text-orange-600">{{ number_format($commande->montant_total, 0) }} FCFA</span>
            </div>
        </div>
    </div>
</div>
@endsection