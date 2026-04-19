@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-orange-50 dark:bg-gray-900 py-10 px-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-4xl font-extrabold text-amber-800 dark:text-orange-300">
                    Gestion des Utilisateurs
                </h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    Connecté en tant que {{ auth()->user()->prenom }} ({{ ucfirst(auth()->user()->role) }})
                </p>
            </div>
        </div>

        <!-- Filtres -->
        <form method="GET" action="{{ route('admin.users.index') }}" class="mb-8 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-xl border border-amber-200 dark:border-amber-800/50">
            <h1 class="text-2xl lg:-translate-y-3 font-extrabold text-orange-800 dark:text-orange-300">
                    Recherche
                </h1>
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher nom, prénom, email..." class="w-full px-5 py-3.5 rounded-xl bg-gray-50 dark:bg-gray-700 border border-amber-300 dark:border-amber-600 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                </div>
                <div>
                    <select name="role" class="w-full px-5 py-3.5 rounded-xl bg-gray-50 dark:bg-gray-700 border border-amber-300 dark:border-amber-600 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                        <option value="">Tous les rôles</option>
                        <option value="client" {{ request('role') == 'client' ? 'selected' : '' }}>Client</option>
                        <option value="tailleur" {{ request('role') == 'tailleur' ? 'selected' : '' }}>Tailleur</option>
                        <option value="estheticien" {{ request('role') == 'estheticien' ? 'selected' : '' }}>Esthéticien</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-amber-600 text-white font-bold py-3.5 rounded-xl shadow-lg hover:shadow-xl hover:from-orange-600 hover:to-amber-700 transition transform hover:scale-[1.02]">
                        Filtrer
                    </button>
                </div>
            </div>
            
        </form>
        
        <div class="w-full flex justify-center py-6">
    
    <p class="inline-flex items-center justify-center px-1 py-1 bg-orange-200 text-gray-250 rounded-full hover:bg-amber-800 transition-all duration-300 transform hover:-translate-y-1 gap-3">
    <span class="relative flex h-3 w-3">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-300 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-400 border-2 border-amber-500"></span>
        </span>    
    <span>
            {{ $users->total() }} utilisateurs • Inscrit(s)
        </span>
        
    </p>
</div>
        <!-- Tableau -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden border border-amber-200 dark:border-amber-800/50">
            <table class="w-full text-left">
                <thead class="bg-gradient-to-r from-amber-100 to-orange-100 dark:from-orange-500 dark:to-gray-700">
                    <tr>
                        <th class="px-8 py-5 text-amber-800 dark:text-amber-200 font-semibold">Nom complet</th>
                        <th class="px-8 py-5 text-amber-800 dark:text-amber-200 font-semibold">Email</th>
                        <th class="px-8 py-5 text-amber-800 dark:text-amber-200 font-semibold">Rôle</th>
                        <th class="px-8 py-5 text-amber-800 dark:text-amber-200 font-semibold">Inscrit le</th>
                        <th class="px-8 py-5 text-center text-amber-800 dark:text-amber-200 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($users as $user)
                        <tr class="hover:bg-orange-50 dark:hover:bg-orange-900 transition duration-200">
                            <td class="px-8 py-6 font-medium text-gray-900 dark:text-gray-100">
                                {{ $user->prenom }} {{ $user->nom }}
                            </td>
                            <td class="px-8 py-6 text-gray-700 dark:text-gray-300">
                                {{ $user->email }}
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-4 py-1.5 rounded-full text-sm font-medium
                                    {{ $user->role == 'admin' ? 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-200' : '' }}
                                    {{ $user->role == 'tailleur' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' : '' }}
                                    {{ $user->role == 'estheticien' ? 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-200' : '' }}
                                    {{ $user->role == 'client' ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-200' : '' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-gray-700 dark:text-gray-300">
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-8 py-6 text-center space-x-5">
                                <a href="{{ route('admin.users.edit', $user) }}" 
                                   class="text-orange-600 dark:text-orange-400 hover:text-orange-800 dark:hover:text-orange-300 font-medium transition">
                                    Modifier
                                </a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Confirmer la suppression de {{ $user->prenom }} {{ $user->nom }} ?')"
                                            class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 font-medium transition">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-12 text-center text-gray-500 dark:text-gray-400 text-lg">
                                Aucun utilisateur trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-6 bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                {{ $users->links('vendor.pagination.tailwind') }}
            </div>
        </div>
    </div>
</div>
@endsection