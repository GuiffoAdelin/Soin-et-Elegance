@extends('layouts.admin')

@section('title', 'Nouveau Produit - Soin & Élégance')

@section('content')
<div class="max-w-5xl mx-auto p-6 lg:p-10">
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-amber-900 dark:text-amber-100 tracking-tight">
            Création de contenu
        </h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2 text-lg">
            Enrichissez votre boutique avec une nouvelle création ou un nouveau service.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-8 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-2xl animate-pulse">
            <div class="flex items-center mb-2">
                <svg class="w-5 h-5 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                <span class="font-bold text-red-800">Veuillez corriger les erreurs suivantes :</span>
            </div>
            <ul class="list-disc ml-10 text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tailleur.produits.store') }}" method="POST" enctype="multipart/form-data" 
          class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-2xl border border-amber-50 dark:border-gray-700 overflow-hidden">
        @csrf

        <div class="p-8 lg:p-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">

                <div class="md:col-span-2 border-b border-gray-100 dark:border-gray-700 pb-4">
                    <h2 class="text-xl font-semibold text-amber-800 dark:text-amber-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Informations Générales
                    </h2>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Nom de l'article ou du service *</label>
                    <input type="text" name="nom_produit" value="{{ old('nom_produit') }}" required
                           placeholder="Ex: Robe de soirée en soie ou Pose de vernis permanent"
                           class="w-full px-6 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 focus:border-orange-400 focus:ring-0 transition-all bg-gray-50 dark:bg-gray-900">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Description narrative</label>
                    <textarea name="description" rows="4" 
                              placeholder="Racontez l'histoire de ce produit, les matériaux utilisés..."
                              class="w-full px-6 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 focus:border-orange-400 focus:ring-0 transition-all bg-gray-50 dark:bg-gray-900">{{ old('description') }}</textarea>
                </div>

                <div class="md:col-span-2 border-b border-gray-100 dark:border-gray-700 pb-4 mt-4">
                    <h2 class="text-xl font-semibold text-amber-800 dark:text-amber-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Tarification & Catégorie
                    </h2>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Prix standard (FCFA) *</label>
                    <div class="relative">
                        <input type="number" name="prix" value="{{ old('prix') }}" required
                               class="w-full pl-6 pr-16 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 font-mono text-lg text-orange-600">
                        <span class="absolute right-6 top-1/2 -translate-y-1/2 text-gray-400 font-bold">CFA</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Catégorie *</label>
                    <select name="categorie" id="category_selector" required 
                            class="w-full px-6 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 appearance-none">
                        <option value="Vêtements" {{ old('categorie') == 'Vêtements' ? 'selected' : '' }}>Vêtements</option>
                        <option value="Tenues traditionnelles" {{ old('categorie') == 'Tenues traditionnelles' ? 'selected' : '' }}>Tenues traditionnelles</option>
                        <option value="Soins Esthétiques" {{ old('categorie') == 'Soins Esthétiques' ? 'selected' : '' }}>Soins Esthétiques</option>
                    </select>
                </div>

                <div class="tailleur-only">
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Prix sur mesure (FCFA)</label>
                    <input type="number" name="prix_sur_mesure" value="{{ old('prix_sur_mesure') }}"
                           class="w-full px-6 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                </div>

                <div class="tailleur-only">
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Délai de confection (jours)</label>
                    <input type="number" name="delai_confection_jours" value="{{ old('delai_confection_jours', 7) }}"
                           class="w-full px-6 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Statut opérationnel *</label>
                    <select name="statut" required 
                            class="w-full px-6 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                        <option value="disponible" class="text-green-600" {{ old('statut') == 'disponible' ? 'selected' : '' }}>✅ Disponible / Prêt</option>
                        <option value="en_cours_de_confection" class="text-orange-600" {{ old('statut') == 'en_cours_de_confection' ? 'selected' : '' }}>🧵 En cours de confection</option>
                        <option value="indisponible" class="text-red-600" {{ old('statut') == 'indisponible' ? 'selected' : '' }}>❌ Indisponible</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Stock disponible</label>
                    <input type="number" name="quantite_stock" value="{{ old('quantite_stock', 1) }}"
                           class="w-full px-6 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                </div>

                <div class="md:col-span-2 tailleur-only">
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Grille des tailles (Séparez par des virgules)</label>
                    <input type="text" name="tailles" value="{{ old('tailles') }}" placeholder="S, M, L, XL, XXL"
                           class="w-full px-6 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                </div>

                <div class="md:col-span-2 mt-4">
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-4">Galerie Photo (Impact visuel maximum)</label>
                    <div class="relative border-4 border-dashed border-orange-100 dark:border-gray-700 rounded-[2rem] p-10 flex flex-col items-center justify-center hover:bg-orange-50 dark:hover:bg-gray-700 transition-all group cursor-pointer"
                         onclick="document.getElementById('imageInput').click()">
                        <svg class="w-16 h-16 text-orange-300 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p class="mt-4 text-gray-500 font-medium text-center">Glissez vos photos ici ou <span class="text-orange-600 underline">cliquez pour parcourir</span></p>
                        <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="hidden">
                    </div>
                    <div id="preview" class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-8">
                        </div>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 dark:bg-gray-900/50 p-8 flex justify-end gap-6">
            <a href="{{ route('tailleur.produits.index') }}" 
               class="px-8 py-4 text-gray-500 font-bold hover:text-gray-800 transition">
                Abandonner
            </a>
            <button type="submit" 
                    class="px-12 py-4 bg-gradient-to-br from-orange-400 to-amber-600 text-white font-extrabold rounded-2xl shadow-lg shadow-orange-200 dark:shadow-none hover:shadow-2xl hover:-translate-y-1 transition-all">
                Mettre en ligne
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Preview des images avec bouton supprimer (optionnel)
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const preview = document.getElementById('preview');
        preview.innerHTML = '';
        [...e.target.files].forEach(file => {
            const reader = new FileReader();
            reader.onload = ev => {
                const div = document.createElement('div');
                div.className = "relative group";
                div.innerHTML = `
                    <img src="${ev.target.result}" class="w-full h-32 object-cover rounded-2xl border-2 border-white shadow-md">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition rounded-2xl flex items-center justify-center">
                        <span class="text-white text-xs font-bold uppercase tracking-widest">Aperçu</span>
                    </div>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });

    // Logique pour adapter le formulaire au type de produit (Tailleur vs Soin)
    const categorySelector = document.getElementById('category_selector');
    const tailleurFields = document.querySelectorAll('.tailleur-only');

    categorySelector.addEventListener('change', function() {
        if(this.value === 'Soins Esthétiques') {
            tailleurFields.forEach(f => f.style.display = 'none');
        } else {
            tailleurFields.forEach(f => f.style.display = 'block');
        }
    });
</script>
@endpush