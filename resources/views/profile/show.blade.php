@extends('layouts.admin')  <!-- Utilise ton layout avec sidebar collapsible -->

@section('title', 'Mon Profil - Soin & Élégance')

@section('content')
<div class="min-h-screen bg-orange-50 dark:bg-gray-900 py-10 px-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-12 text-center">
            <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-orange-400 to-amber-600 flex items-center justify-center text-white font-bold text-4xl shadow-2xl mb-4">
                {{ auth()->user()->prenom[0] ?? 'A' }}
            </div>
            <h1 class="text-4xl font-extrabold text-amber-900 dark:text-amber-100">
                {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
            </h1>
            <p class="mt-2 text-lg text-gray-600 dark:text-gray-400">
                {{ ucfirst(auth()->user()->role) }} • {{ auth()->user()->email }}
            </p>
        </div>

        <!-- Messages flash -->
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded-xl">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <!-- Formulaire de modification profil -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border border-amber-200 dark:border-amber-800/50">
            <div class="bg-gradient-to-r from-amber-600 to-orange-600 p-8 text-white">
                <h2 class="text-2xl font-bold">Modifier mes informations</h2>
            </div>

            <form method="POST" action="{{ route('user-profile-information.update') }}" class="p-8 space-y-8">
                @csrf
                @method('PUT')

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Prénom -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Prénom</label>
                        <input type="text" name="prenom" value="{{ old('prenom', auth()->user()->prenom) }}" required 
                               class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                        @error('prenom') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Nom -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nom</label>
                        <input type="text" name="nom" value="{{ old('nom', auth()->user()->nom) }}" required 
                               class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                        @error('nom') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required 
                               class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                        @error('email') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Téléphone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Téléphone</label>
                        <input type="text" name="telephone" value="{{ old('telephone', auth()->user()->telephone) }}" 
                               class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                        @error('telephone') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Date de naissance -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date de naissance</label>
                        <input type="date" name="date_naissance" value="{{ old('date_naissance', auth()->user()->date_naissance ? auth()->user()->date_naissance->format('Y-m-d') : '') }}" 
                               class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                        @error('date_naissance') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Sexe -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sexe</label>
                        <select name="sexe" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                            <option value="">Non précisé</option>
                            <option value="M" {{ old('sexe', auth()->user()->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('sexe', auth()->user()->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                        @error('sexe') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Mot de passe -->
                <div class="mt-10 border-t border-gray-200 dark:border-gray-700 pt-8">
                    <h3 class="text-xl font-semibold text-amber-800 dark:text-amber-200 mb-6">Modifier le mot de passe (facultatif)</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nouveau mot de passe</label>
                            <input type="password" name="password" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                            @error('password') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Confirmation</label>
                            <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                        </div>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="mt-12 flex justify-end gap-6">
                    <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-medium rounded-xl hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                        Annuler
                    </a>
                    <button type="submit" class="px-10 py-3 bg-gradient-to-r from-orange-500 to-amber-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:from-orange-600 hover:to-amber-700 transition transform hover:scale-105">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection