@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto p-6 lg:p-10">
    <h1 class="text-4xl font-bold text-amber-900 mb-8">Modifier le soin : {{ $service->nom_soin }}</h1>

    <form action="{{ route('prestataire.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="bg-white p-10 rounded-3xl shadow-xl">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="md:col-span-2 text-center mb-4">
                @if($service->image_soin)
                    <img src="{{ asset('storage/' . $service->image_soin) }}" class="w-32 h-32 mx-auto rounded-2xl object-cover border-4 border-amber-100">
                    <p class="text-xs text-gray-400 mt-2">Image actuelle</p>
                @endif
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium mb-2 text-gray-700">Nom de la prestation *</label>
                <input type="text" name="nom_soin" value="{{ $service->nom_soin }}" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 outline-none focus:border-orange-500">
            </div>

            <div>
                <label class="block font-medium mb-2 text-gray-700">Prix (FCFA) *</label>
                <input type="number" name="prix" value="{{ intval($service->prix) }}" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 outline-none focus:border-orange-500">
            </div>

            <div>
                <label class="block font-medium mb-2 text-gray-700">Durée (minutes) *</label>
                <input type="number" name="duree_minutes" value="{{ $service->duree_minutes }}" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 outline-none focus:border-orange-500">
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium mb-2 text-gray-700">Description</label>
                <textarea name="description" rows="4" class="w-full px-6 py-4 rounded-2xl border border-gray-200 outline-none focus:border-orange-500">{{ $service->description }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium mb-2 text-gray-700">Remplacer la photo</label>
                <input type="file" name="image_soin" accept="image/*" class="w-full px-6 py-4 border-2 border-dashed rounded-2xl border-gray-200">
            </div>
        </div>

        <div class="mt-10 flex justify-end gap-4">
            <a href="{{ route('prestataire.services.index') }}" class="px-8 py-4 text-gray-500 hover:text-gray-700 transition">Annuler</a>
            <button type="submit" class="px-12 py-4 bg-orange-600 text-white font-bold rounded-2xl hover:bg-orange-700 shadow-lg transition">
                Sauvegarder les modifications
            </button>
        </div>
    </form>
</div>
@endsection