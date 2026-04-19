@extends('layouts.admin')

@section('title', 'Nouveau Service - Esthéticien')

@section('content')
<div class="max-w-4xl mx-auto p-6 lg:p-10">
    <h1 class="text-4xl font-bold text-amber-900 dark:text-amber-100 mb-2">Nouveau Service (Esthétique)</h1>
    <p class="text-gray-600 dark:text-gray-400 mb-10">Ajoutez une prestation de soin (pose d'ongles, etc.)</p>

    <form action="{{ route('prestataire.produits.store') }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-10">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Nom du service *</label>
                <input type="text" name="nom_produit" placeholder="ex: Pose d'ongles en gel" required 
                       class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Description du service *</label>
                <textarea name="description" rows="5" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Prix (FCFA) *</label>
                <input type="number" name="prix" required class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Durée (minutes)</label>
                <input type="number" name="duree_minutes" placeholder="60" class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-orange-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-3">Images / Photos du service</label>
                <input type="file" name="images[]" multiple accept="image/*" class="w-full px-6 py-4 rounded-2xl border border-dashed border-gray-300">
                <div id="preview" class="grid grid-cols-4 gap-4 mt-6"></div>
            </div>
        </div>

        <div class="mt-12 flex justify-end gap-4">
            <a href="{{ route('prestataire.produits.index') }}" class="px-8 py-4 text-gray-600 hover:bg-gray-100 rounded-2xl">Annuler</a>
            <button type="submit" class="px-12 py-4 bg-gradient-to-r from-orange-500 to-amber-600 text-white font-bold rounded-2xl hover:shadow-xl">
                Publier le service
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.querySelector('input[type="file"]').addEventListener('change', function(e) {
        const preview = document.getElementById('preview');
        preview.innerHTML = '';
        [...e.target.files].forEach(file => {
            const reader = new FileReader();
            reader.onload = ev => {
                const div = document.createElement('div');
                div.innerHTML = `<img src="${ev.target.result}" class="w-full h-24 object-cover rounded-2xl border">`;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush