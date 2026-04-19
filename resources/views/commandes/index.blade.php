@extends('layouts.admin')

@section('title', 'Mes Commandes')

@section('content')
<div class="p-6 lg:p-10">
    <div class="mb-10">
        <h1 class="text-4xl font-bold text-amber-900 dark:text-white font-serif">Historique des Commandes</h1>
        <p class="text-gray-600 dark:text-gray-400">Suivez l'état de vos achats de vêtements et accessoires</p>
    </div>

    @if($commandes->isEmpty())
        <div class="text-center py-20 bg-white dark:bg-gray-800 rounded-[2.5rem] border border-dashed border-amber-200">
            <p class="text-xl text-gray-500 font-medium">Vous n'avez pas encore passé de commande.</p>
            <a href="{{ route('boutique.index') }}" class="mt-6 inline-block bg-orange-600 text-white px-8 py-3 rounded-xl font-bold hover:scale-105 transition">
                Aller à la boutique
            </a>
        </div>
    @else
        <div class="grid gap-6">
            @foreach($commandes as $commande)
            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex flex-wrap md:flex-nowrap justify-between items-center group hover:shadow-md transition">
                
                <div class="flex items-center gap-6">
                    {{-- Badge ID --}}
                    <div class="w-14 h-14 bg-amber-50 dark:bg-amber-900/20 rounded-2xl flex items-center justify-center text-amber-700 font-bold">
                        #{{ $commande->id }}
                    </div>

                    <div>
                        <p class="text-sm text-gray-400">{{ $commande->created_at->format('d M Y à H:i') }}</p>
                        <p class="font-black text-2xl text-gray-900 dark:text-white">
                            {{ number_format($commande->montant_total, 0, ',', ' ') }} <small class="text-xs">FCFA</small>
                        </p>
                        <div class="flex gap-2 mt-1">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Paiement:</span>
                            <span class="text-[10px] font-bold uppercase {{ $commande->statut_paiement == 'paye' ? 'text-green-600' : 'text-orange-500' }}">
                                {{ $commande->statut_paiement }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4 mt-4 md:mt-0 w-full md:w-auto justify-between">
                    {{-- Badge Statut --}}
                    <span class="px-5 py-2 rounded-full text-xs font-black uppercase tracking-widest
                        @if($commande->statut_commande == 'livree') bg-green-100 text-green-700 
                        @elseif($commande->statut_commande == 'annulee') bg-red-100 text-red-700
                        @else bg-amber-100 text-amber-700 @endif">
                        {{ $commande->statut_commande }}
                    </span>

                    <a href="{{ route('commandes.show', $commande->id) }}" 
                       class="p-3 bg-gray-50 dark:bg-gray-700 rounded-2xl group-hover:bg-orange-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $commandes->links() }}
        </div>
    @endif
</div>
@endsection