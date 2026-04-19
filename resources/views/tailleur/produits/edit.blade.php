@extends('layouts.admin')

@section('title', 'Modifier - ' . $produit->nom_produit)

@section('content')
<div class="max-w-4xl mx-auto p-6 lg:p-10">
    <h1 class="text-4xl font-bold text-amber-900 dark:text-amber-100 mb-2">Modifier le produit</h1>
    <p class="text-gray-600 dark:text-gray-400 mb-8">Mise à jour de : <strong>{{ $produit->nom_produit }}</strong></p>

    @if ($errors->any())
        <div class="mb-8 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-2xl">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tailleur.produits.update', $produit) }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-10">
        @csrf 
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Nom du produit *</label>
                <input type="text" name="nom_produit" value="{{ old('nom_produit', $produit->nom_produit) }}" required
                       class="w-full px-6 py-4 rounded-2xl border @error('nom_produit') border-red-500 @else border-gray-200 dark:border-gray-700 @enderror bg-gray-50 dark:bg-gray-900">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Description détaillée</label>
                <textarea name="description" rows="4" class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">{{ old('description', $produit->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Prix de base (FCFA) *</label>
                <input type="number" name="prix" value="{{ old('prix', $produit->prix) }}" required
                       class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Catégorie *</label>
                <select name="categorie" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                    <option value="Vêtements" {{ old('categorie', $produit->categorie) == 'Vêtements' ? 'selected' : '' }}>Vêtements</option>
                    <option value="Accessoires" {{ old('categorie', $produit->categorie) == 'Accessoires' ? 'selected' : '' }}>Accessoires</option>
                    <option value="Tenues traditionnelles" {{ old('categorie', $produit->categorie) == 'Tenues traditionnelles' ? 'selected' : '' }}>Tenues traditionnelles</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Statut *</label>
                <select name="statut" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                    <option value="disponible" {{ old('statut', $produit->statut) == 'disponible' ? 'selected' : '' }}>Disponible</option>
                    <option value="indisponible" {{ old('statut', $produit->statut) == 'indisponible' ? 'selected' : '' }}>Indisponible</option>
                    <option value="en_cours_de_confection" {{ old('statut', $produit->statut) == 'en_cours_de_confection' ? 'selected' : '' }}>En cours de confection</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Quantité en stock</label>
                <input type="number" name="quantite_stock" value="{{ old('quantite_stock', $produit->quantite_stock) }}"
                       class="w-full px-6 py-4 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
            </div>

            <div class="md:col-span-2 border-t border-gray-100 dark:border-gray-700 pt-6">
                <label class="block text-sm font-medium mb-3">Images du produit</label>
                
                @if($produit->images)
                    <div class="flex gap-4 mb-6">
                        @foreach($produit->images as $img)
                            <div class="relative">
                                <img src="{{ asset('storage/' . $img) }}" class="w-20 h-20 object-cover rounded-xl border">
                            </div>
                        @endforeach
                    </div>
                @endif

                <input type="file" name="images[]" multiple accept="image/*" 
                       class="w-full px-6 py-4 rounded-2xl border border-dashed border-gray-300 dark:border-gray-600">
                <p class="text-xs text-gray-400 mt-2 italic">Laissez vide pour conserver les images actuelles.</p>
            </div>
        </div>

        <div class="mt-12 flex justify-end gap-4">
            <a href="{{ route('tailleur.produits.index') }}" 
               class="px-8 py-4 text-gray-500 hover:bg-gray-100 rounded-2xl transition">Annuler</a>
            <button type="submit" 
                    class="px-12 py-4 bg-gradient-to-r from-orange-500 to-amber-600 text-white font-bold rounded-2xl hover:shadow-lg transition-all">
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>
@endsection