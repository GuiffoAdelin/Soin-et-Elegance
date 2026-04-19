<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Soin & Élégance - Inscription Prestataire</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-orange-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100">

    <div class="min-h-screen flex items-center justify-center py-2 px-6 relative overflow-hidden">
        <!-- Toggle dark/light -->

        <div class="w-full max-w-7xl">
            <div class="grid md:grid-cols-2 gap-16 lg:gap-24 items-center relative">
                <!-- Colonne GAUCHE : Bienvenue + image -->
                <div class=" order-2 md:order-1 flex flex-col justify-center items-center text-center space-y-8 lg:space-y-10 animate-fade-in">
                    <div class="space-y-4 lg:-translate-y-6">
                        <h1 class="text-5xl lg:text-6xl font-extrabold text-amber-800 dark:text-gray-100 tracking-tight leading-tight drop-shadow-sm">
                            Soin <span class="text-orange-500">&</span> Élégance
                        </h1>
                        <div class="h-1 w-24 bg-gradient-to-r from-orange-400 to-amber-600 mx-auto rounded-full"></div>
                    </div>
                    <div class="space-y-4 max-w-xl">
                        <p class="text-2xl lg:text-3xl font-bold text-amber-700 dark:text-gray-200">
                            Bienvenue parmi nos artisans d’exception
                        </p>
                        <p class="text-lg lg:text-xl text-gray-700 dark:text-gray-400 leading-relaxed mx-auto">
                            Rejoignez une communauté sélectionnée de <span class="font-semibold text-orange-600 dark:text-orange-400">tailleurs</span>,
                            <span class="font-semibold text-orange-600 dark:text-orange-400">couturières</span> et
                            <span class="font-semibold text-orange-600 dark:text-orange-400">esthéticiennes</span> passionnés.
                        </p>
                    </div>
                    <!-- Image -->
                    <div class="mt-8 rounded-3xl overflow-hidden shadow-2xl border-2 border-amber-200/40 dark:border-gray-700/60">
                        <img
                            src="https://thumbs.dreamstime.com/b/modern-hairdressing-salon-interior-design-mirrors-stylish-space-chairs-tables-green-plants-natural-light-cosy-comfortable-385721191.jpg"
                            alt="Espace élégant de soins et bien-être"
                            class="w-full h-80 lg:h-96 object-cover transition-transform duration-700 hover:scale-105"
                        />
                    </div>
                </div>

                <!-- Séparateur vertical -->
                <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-px bg-gradient-to-b from-transparent via-amber-300/40 dark:via-gray-600/40 to-transparent transform -translate-x-1/2 z-10"></div>

                <!-- Colonne DROITE : Formulaire -->
                <div class="order-1 md:order-2 bg-white dark:bg-gray-900 rounded-3xl shadow-2xl p-8 md:p-12 border border-amber-100 dark:border-gray-800 animate-fade-in-up">
                    <h2 class="text-3xl font-bold text-center mb-8 text-amber-800 dark:text-gray-100 md:hidden">
                        Devenir prestataire
                    </h2>

                    <form method="POST" action="{{ route('register.prestataire') }}" class="space-y-2 lg:-translate-y-4">
                        @csrf

                        <!-- Affichage erreurs -->
                        @if ($errors->any())
                            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Nom + Prénom -->
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Nom</label>
                                <input type="text" name="nom" value="{{ old('nom') }}" required class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" />
                                @error('nom') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Prénom</label>
                                <input type="text" name="prenom" value="{{ old('prenom') }}" required class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" />
                                @error('prenom') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" />
                            @error('email') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Password -->
                        <div class="grid grid-cols-2 gap-5">
                            <div class="relative" x-data="{ show: false }">
                                <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Mot de passe</label>
                                <div class="relative">
                                    <input :type="show ? 'text' : 'password'" name="password" required class="w-full px-4 py-2.5 pr-12 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" />
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-amber-600 dark:text-amber-500 hover:text-orange-500 transition">
                                        <svg x-show="show" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="!show" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="relative" x-data="{ show: false }">
                                <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Confirmation</label>
                                <div class="relative">
                                    <input :type="show ? 'text' : 'password'" name="password_confirmation" required class="w-full px-4 py-2.5 pr-12 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" />
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-amber-600 dark:text-amber-500 hover:text-orange-500 transition">
                                        <svg x-show="show" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="!show" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Téléphone -->
                        <div>
                            <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Téléphone (optionnel)</label>
                            <input type="text" name="telephone" value="{{ old('telephone') }}" class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" />
                            @error('telephone') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Date de naissance -->
                        <div>
                            <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Date de naissance (optionnel)</label>
                            <input type="date" name="date_naissance" value="{{ old('date_naissance') }}" class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" />
                            @error('date_naissance') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Sexe -->
                        <div>
                            <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Sexe (optionnel)</label>
                            <select name="sexe" class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base">
                                <option value="">Non précisé</option>
                                <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                            @error('sexe') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Role -->
                        <div>
                            <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Votre activité</label>
                            <select name="role" required class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base">
                                <option value="" disabled selected>Choisissez votre domaine</option>
                                <option value="tailleur" {{ old('role') == 'tailleur' ? 'selected' : '' }}>Tailleur / Couturière (vêtements)</option>
                                <option value="estheticien" {{ old('role') == 'estheticien' ? 'selected' : '' }}>Esthéticien(ne) (soins beauté)</option>
                            </select>
                            @error('role') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Bouton -->
                        <button type="submit" class="lg:translate-y-6 w-full bg-gradient-to-r from-orange-500 to-amber-600 dark:from-orange-600 dark:to-amber-700 text-white font-bold py-3.5 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-300 mt-4">
                            Devenir prestataire
                        </button>
                    </form>

                    <p class="lg:translate-y-4 mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                        Vous êtes client ?
                        <a href="{{ route('register.client') }}" class="text-orange-600 dark:text-orange-400 hover:underline font-medium">
                            Inscription client
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>