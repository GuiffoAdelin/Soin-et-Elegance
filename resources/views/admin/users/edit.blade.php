@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-orange-50 dark:bg-gray-900 py-10 px-6">
    <div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border border-amber-200 dark:border-amber-800/50">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-amber-600 to-orange-600 p-8 text-white">
            <h1 class="text-3xl font-bold">
                Modifier le profil de {{ $user->prenom }} {{ $user->nom }}
            </h1>
            <p class="mt-2 opacity-90">
                ID utilisateur : #{{ $user->id }} • Inscrit le {{ $user->created_at->format('d/m/Y') }}
            </p>
        </div>

        <!-- Formulaire -->
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="p-8 space-y-8">
            @csrf
            @method('PUT')

            <!-- Alertes -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Prénom -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Prénom</label>
                    <input type="text" name="prenom" value="{{ old('prenom', $user->prenom) }}" required class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 focus:border-orange-400 transition">
                    @error('prenom') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Nom -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom', $user->nom) }}" required class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 focus:border-orange-400 transition">
                    @error('nom') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 focus:border-orange-400 transition">
                    @error('email') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Téléphone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Téléphone</label>
                    <input type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 focus:border-orange-400 transition">
                    @error('telephone') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Date de naissance -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date de naissance</label>
                    <input type="date" name="date_naissance" value="{{ old('date_naissance', $user->date_naissance ? $user->date_naissance->format('Y-m-d') : '') }}" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 focus:border-orange-400 transition">
                    @error('date_naissance') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Sexe -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sexe</label>
                    <select name="sexe" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 focus:border-orange-400 transition">
                        <option value="">Non précisé</option>
                        <option value="M" {{ old('sexe', $user->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                        <option value="F" {{ old('sexe', $user->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                    </select>
                    @error('sexe') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Mot de passe (optionnel) -->
            <div class="mt-10 border-t border-gray-200 dark:border-gray-700 pt-8">
                <h3 class="text-xl font-semibold text-amber-800 dark:text-amber-200 mb-6">Changer le mot de passe (facultatif)</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nouveau mot de passe</label>
                        <input type="password" name="password" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 focus:border-orange-400 transition">
                        @error('password') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Confirmation</label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 focus:border-orange-400 transition">
                    </div>
                </div>
            </div>

            <!-- Rôle -->
            <div class="mt-10">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Rôle</label>
                <select name="role" class="w-full md:w-1/2 px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 focus:border-orange-400 transition" required>
                    <option value="client" {{ $user->role == 'client' ? 'selected' : '' }}>Client</option>
                    <option value="tailleur" {{ $user->role == 'tailleur' ? 'selected' : '' }}>Tailleur</option>
                    <option value="estheticien" {{ $user->role == 'estheticien' ? 'selected' : '' }}>Esthéticien</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Boutons -->
            <div class="mt-12 flex justify-end gap-6">
                <a href="{{ route('admin.users.index') }}" 
                   class="px-8 py-3 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-medium rounded-xl hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                    Annuler
                </a>
                <button type="submit" 
                        class="px-10 py-3 bg-gradient-to-r from-orange-500 to-amber-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:from-orange-600 hover:to-amber-700 transition transform hover:scale-105">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection