<div class="min-h-screen bg-orange-50 dark:bg-gray-950 flex items-center justify-center py-10 px-6 relative overflow-hidden">
    <!-- Toggle dark/light (même que ci-dessus) -->

    <div class="w-full max-w-7xl">
        <div class="grid md:grid-cols-2 gap-16 lg:gap-24 items-center relative">
            <!-- Colonne GAUCHE : Bienvenue + image -->
            <div class=" lg:-translate-y-2 order-2 md:order-1 flex flex-col justify-center items-center text-center space-y-8 lg:space-y-10 animate-fade-in">
    
    <div class="space-y-4">
        <h1 class="text-5xl lg:text-6xl font-extrabold text-amber-800 dark:text-gray-100 tracking-tight leading-tight drop-shadow-sm">
            Soin <span class="text-orange-500">&</span> Élégance
        </h1>
        <div class="h-1.5 w-24 bg-gradient-to-r from-orange-400 to-amber-600 mx-auto rounded-full"></div>
    </div>

    <div class="lg:-translate-y-6 space-y-4 max-w-xl">
        <p class="text-2xl lg:text-3xl font-bold text-amber-700 dark:text-gray-200">
            Bienvenue ! Découvrez nos offres
        </p>
        
        <p class="text-lg lg:text-xl text-gray-700 dark:text-gray-400 leading-relaxed mx-auto px-4">
            Offrez-vous l'excellence : commandez des <span class="font-semibold text-orange-600 dark:text-orange-400">vêtements sur mesure</span> 
            et réservez vos <span class="font-semibold text-orange-600 dark:text-orange-400">soins beauté</span> auprès d'artisans passionnés.
        </p>
    </div>

                <!-- Image -->
                <div class="mt-8 lg:translate-x-4 lg:-translate-y-12 rounded-3xl overflow-hidden shadow-2xl border-2 border-amber-200/40 dark:border-gray-700/60">
                    <img 
                        src="https://thumbs.dreamstime.com/b/fashionable-clothes-hanging-rack-modern-boutique-interior-design-display-women-s-apparel-stylish-store-with-elegant-385721192.jpg" 
                        alt="Vêtements élégants et soins beauté" 
                        class="w-full h-80 lg:h-96 object-cover transition-transform duration-700 hover:scale-105"
                    />
                </div>
            </div>

            <!-- Séparateur -->
            <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-px bg-gradient-to-b from-transparent via-amber-300/40 dark:via-gray-600/40 to-transparent transform -translate-x-1/2 z-10"></div>

            <!-- Colonne DROITE : Formulaire (sans role) -->
            <div class="order-1 md:order-2 bg-white dark:bg-gray-900 rounded-3xl shadow-2xl p-8 md:p-12 border border-amber-100 dark:border-gray-800 animate-fade-in-up">
                <h2 class="text-3xl font-bold text-center mb-8 text-amber-800 dark:text-gray-100 md:hidden">
                    Inscription client
                </h2>

                <form method="POST" action="{{ route('register.client') }}"class="space-y-5">
                    <!-- Nom + Prénom -->
                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Nom</label>
                            <input type="text" wire:model.lazy="nom" class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" required />
                            @error('nom') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Prénom</label>
                            <input type="text" wire:model.lazy="prenom" class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" required />
                            @error('prenom') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Email</label>
                        <input type="email" wire:model.lazy="email" class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" required />
                        @error('email') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Password -->
                    <div class="grid grid-cols-2 gap-5">
                        <div class="relative" x-data="{ show: false }">
    <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Mot de passe</label>
    
    <div class="relative">
        <input :type="show ? 'text' : 'password'" 
               wire:model="password" 
               class="w-full px-4 py-2.5 pr-12 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" 
               required />
        
        <button type="button" 
                @click="show = !show" 
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-amber-600 dark:text-amber-500 hover:text-orange-500 transition">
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
        <input :type="show ? 'text' : 'password'" 
               wire:model="password_confirmation" 
               class="w-full px-4 py-2.5 pr-12 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" 
               required />
        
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
</div>
                    </div>

                    <!-- Téléphone -->
                    <div>
                        <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Téléphone (optionnel)</label>
                        <input type="text" wire:model.lazy="telephone" class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" />
                    </div>
                    <!-- Date de naissance -->
<div class="mb-6">
    <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Date de naissance (optionnel)</label>
    <input type="date" wire:model.lazy="date_naissance" class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base" />
    @error('date_naissance') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
</div>

<!-- Sexe -->
<div class="mb-6">
    <label class="block text-sm font-medium text-amber-800 dark:text-gray-300 mb-1.5">Sexe (optionnel)</label>
    <select wire:model="sexe" class="w-full px-4 py-2.5 rounded-xl bg-orange-50 dark:bg-gray-800 border border-amber-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-400 dark:focus:ring-orange-500 transition text-base">
        <option value="">Non précisé</option>
        <option value="M">Masculin</option>
        <option value="F">Féminin</option>
    </select>
    @error('sexe') <span class="text-red-500 dark:text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
</div>
                    <!-- Bouton -->
                    <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-amber-600 dark:from-orange-600 dark:to-amber-700 text-white font-bold py-3.5 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-300 mt-4">
                        S'inscrire comme client
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                    Vous êtes prestataire ? 
                    <a href="{{ route('register.prestataire') }}" class="text-orange-600 dark:text-orange-400 hover:underline font-medium">
                        Devenir prestataire
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>