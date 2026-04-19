@extends('layouts.admin')

@section('title', 'Mes Prestations')

@section('content')
<div class="p-6 lg:p-10">
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-4xl font-bold text-amber-900 dark:text-amber-100">Mes Services Esthétiques</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Gérez vos prestations de soins et beauté</p>
        </div>
        <a href="{{ route('prestataire.services.create') }}" 
           class="bg-gradient-to-r from-rose-500 to-orange-600 text-white px-8 py-4 rounded-2xl font-bold flex items-center gap-3 shadow-lg hover:scale-105 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M12 4v16m8-8H4"/></svg>
            Nouveau Soin
        </a>
        <a href="{{ route('prestataire.dashboard') }}" 
           class="bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 px-6 py-4 rounded-2xl font-bold flex items-center gap-3 shadow-md hover:bg-gray-50 transition border border-gray-100 dark:border-gray-700">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            Dashboard
        </a>
    </div>

    @if($services->isEmpty())
        <div class="text-center py-20 bg-white dark:bg-gray-800 rounded-3xl shadow-sm">
            <p class="text-xl text-gray-400">Aucun service enregistré pour le moment.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
                <div class="bg-white dark:bg-gray-800 rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all border border-gray-100 dark:border-gray-700">
                    <div class="h-56 bg-cover bg-center" 
                         style="background-image: url('{{ $service->image_soin ? asset('storage/' . $service->image_soin) : asset('images/default-beauty.jpg') }}')">
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-2 text-gray-900 dark:text-white">{{ $service->nom_soin }}</h3>
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-orange-600 font-bold text-lg">{{ number_format($service->prix, 0, ',', ' ') }} FCFA</span>
                            <span class="text-sm text-gray-500 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $service->duree_minutes }} min
                            </span>
                        </div>
                        <div class="flex gap-3">
                            <a href="{{ route('prestataire.services.edit', $service) }}" class="flex-1 text-center py-3 bg-amber-50 text-amber-700 rounded-xl font-semibold hover:bg-amber-100">Modifier</a>
                            <form action="{{ route('prestataire.services.destroy', $service) }}" method="POST" class="flex-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full py-3 bg-rose-50 text-rose-600 rounded-xl font-semibold hover:bg-rose-100" onclick="return confirm('Supprimer ce soin ?')">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection