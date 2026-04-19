@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto p-6 lg:p-10">
    <h1 class="text-4xl font-bold text-amber-900 mb-8 font-serif">Nouveau Soin Esthétique</h1>

    <form action="{{ route('prestataire.services.store') }}" method="POST" enctype="multipart/form-data" 
          class="bg-white p-10 rounded-[2.5rem] shadow-xl border border-orange-50"
          x-data="{ imagePreview: null }"> {{-- Initialisation de l'aperçu --}}
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            {{-- Zone d'upload avec Aperçu --}}
            <div class="md:col-span-2 flex flex-col items-center">
                <label class="block font-bold mb-4 text-gray-700 w-full text-center">Image de la prestation</label>
                
                <div class="relative group">
                    {{-- Rond de prévisualisation --}}
                    <div class="w-48 h-48 rounded-[2rem] border-4 border-dashed border-amber-200 flex items-center justify-center overflow-hidden bg-amber-50 group-hover:border-orange-400 transition-colors">
                        <template x-if="!imagePreview">
                            <div class="text-center p-4">
                                <svg class="w-12 h-12 mx-auto text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs text-amber-600 font-medium mt-2 block">Cliquer pour choisir</span>
                            </div>
                        </template>
                        
                        <template x-if="imagePreview">
                            <img :src="imagePreview" class="w-full h-full object-cover">
                        </template>
                    </div>

                    {{-- Input invisible recouvrant la zone --}}
                    <input type="file" name="image_soin" accept="image/*" required
                           class="absolute inset-0 opacity-0 cursor-pointer"
                           @change="const file = $event.target.files[0]; if (file) { 
                               const reader = new FileReader();
                               reader.onload = (e) => { imagePreview = e.target.result; };
                               reader.readAsDataURL(file);
                           }">
                </div>
                <p class="text-xs text-gray-400 mt-4 italic">Format recommandé : JPG ou PNG (max 2Mo)</p>
            </div>

            {{-- Autres champs --}}
            <div class="md:col-span-2">
                <label class="block font-bold mb-2 text-gray-700">Nom de la prestation *</label>
                <input type="text" name="nom_soin" required placeholder="ex: Pose de vernis semi-permanent"
                       class="w-full px-6 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-orange-500 outline-none transition-all">
            </div>

            <div>
                <label class="block font-bold mb-2 text-gray-700">Prix (FCFA) *</label>
                <input type="number" name="prix" required placeholder="0"
                       class="w-full px-6 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-orange-500 outline-none transition-all">
            </div>

            <div>
                <label class="block font-bold mb-2 text-gray-700">Durée (minutes) *</label>
                <input type="number" name="duree_minutes" required placeholder="45"
                       class="w-full px-6 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-orange-500 outline-none transition-all">
            </div>

            <div class="md:col-span-2">
                <label class="block font-bold mb-2 text-gray-700">Description détaillée</label>
                <textarea name="description" rows="4" placeholder="Décrivez le soin, les produits utilisés..."
                          class="w-full px-6 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-orange-500 outline-none transition-all"></textarea>
            </div>
        </div>

        <div class="mt-12 flex items-center justify-end gap-6">
            <a href="{{ route('prestataire.services.index') }}" class="text-gray-400 hover:text-gray-600 font-semibold transition">Annuler</a>
            <button type="submit" class="px-10 py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-orange-200 hover:-translate-y-1 transition-all">
                Enregistrer la prestation
            </button>
        </div>
    </form>
</div>
@endsection