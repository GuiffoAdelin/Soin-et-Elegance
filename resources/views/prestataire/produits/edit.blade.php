@extends('layouts.dashboard')

@section('title', 'Modifier le Produit / Service')

@section('content')
<div class="max-w-4xl mx-auto p-6 lg:p-10">
    <h1 class="text-4xl font-bold text-amber-900 dark:text-amber-100 mb-2">Modifier : {{ $produit->nom_produit }}</h1>
    <p class="text-gray-600 dark:text-gray-400 mb-10">Mettez à jour les informations de votre produit/service</p>

    <form action="{{ route('prestataire.produits.update', $produit) }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-10">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Nom du produit / service</label>
                <input type="text" name="nom_produit" value="{{ old('nom_produit', $produit->nom_produit) }}" required
                       class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700 focus:border-orange-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Description</label>
                <textarea name="description" rows="5" required
                          class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700 focus:border-orange-500 outline-none">{{ old('description', $produit->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Prix de base (FCFA)</label>
                <input type="number" name="prix" value="{{ old('prix', $produit->prix) }}" required
                       class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700 focus:border-orange-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Prix sur mesure (optionnel)</label>
                <input type="number" name="prix_sur_mesure" value="{{ old('prix_sur_mesure', $produit->prix_sur_mesure) }}"
                       class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700 focus:border-orange-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Délai (jours)</label>
                <input type="number" name="delai_confection_jours" value="{{ old('delai_confection_jours', $produit->delai_confection_jours) }}"
                       class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700 focus:border-orange-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Catégorie</label>
                <select name="categorie" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700">
                    <option value="vetements" {{ $produit->categorie == 'vetements' ? 'selected' : '' }}>Vêtements / Couture</option>
                    <option value="onglerie" {{ $produit->categorie == 'onglerie' ? 'selected' : '' }}>Pose d'Ongles</option>
                    <option value="soins" {{ $produit->categorie == 'soins' ? 'selected' : '' }}>Soins Esthétiques</option>
                    <option value="coiffure" {{ $produit->categorie == 'coiffure' ? 'selected' : '' }}>Coiffure</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-3">Nouvelles images (optionnel)</label>
                <input type="file" name="images[]" multiple accept="image/*" id="images"
                       class="w-full px-6 py-4 rounded-2xl border border-dashed border-gray-300 dark:border-gray-600">
                <div id="preview" class="grid grid-cols-4 gap-4 mt-6"></div>
            </div>
        </div>

        <div class="mt-12 flex justify-end gap-4">
            <a href="{{ route('prestataire.produits.index') }}" class="px-8 py-4 text-gray-600 hover:bg-gray-100 rounded-2xl transition">Annuler</a>
            <button type="submit" class="px-12 py-4 bg-gradient-to-r from-orange-500 to-amber-600 text-white font-bold rounded-2xl hover:shadow-xl transition">
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>
@endsection