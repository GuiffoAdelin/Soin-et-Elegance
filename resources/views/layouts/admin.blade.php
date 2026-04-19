<!DOCTYPE html>
<html lang="fr"
      x-data="{
        sidebarOpen: window.innerWidth >= 1024,
        isCollapsed: false,
        isMobile: window.innerWidth < 1024,
        init() {
            window.addEventListener('resize', () => {
                this.isMobile = window.innerWidth < 1024;

                if (!this.isMobile) {
                    this.sidebarOpen = true;
                } else {
                    this.isCollapsed = false;
                }
            });
        },
        toggleSidebar() {
            if (this.isMobile) {
                this.sidebarOpen = !this.sidebarOpen;
            } else {
                this.isCollapsed = !this.isCollapsed;
            }
        }
      }"
      class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#fff7ef">

    <title>@yield('title', 'Soin & Élégance - Dashboard')</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
</head>

<body class="h-full se-shell font-sans antialiased text-[color:var(--se-text)]">
@php
    $user = auth()->user();
    $role = $user->role ?? 'client';

    $roleLabels = [
        'admin' => 'Administration',
        'tailleur' => 'Maison de couture',
        'estheticien' => 'Espace beauté',
        'client' => 'Espace client',
    ];

    $roleLabel = $roleLabels[$role] ?? ucfirst($role);
    $initial = strtoupper(substr($user->prenom ?? $user->name ?? 'U', 0, 1));
@endphp

<div class="flex h-screen overflow-hidden">

    {{-- ==================== SIDEBAR ==================== --}}
    <aside
        class="fixed lg:relative inset-y-0 left-0 z-50 flex flex-col border-r border-[color:var(--se-border)] bg-[color:rgba(255,253,249,0.92)] backdrop-blur-xl shadow-[0_20px_60px_rgba(74,44,24,0.10)] transition-all duration-300"
        :class="{
            'translate-x-0': sidebarOpen,
            '-translate-x-full lg:translate-x-0': !sidebarOpen,
            'w-72': !isCollapsed,
            'w-24': isCollapsed
        }"
    >
        {{-- Logo --}}
        <div class="h-20 flex items-center px-4 border-b border-[color:var(--se-border)] transition-all duration-300"
     :class="isCollapsed ? 'justify-center' : 'justify-between'">
            <a href="{{ route('accueil') }}" class="flex items-center gap-3 min-w-0">
                

                <div x-show="!isCollapsed" x-cloak class="min-w-0">
                    <p class="font-serif text-xl sm:text-2xl font-bold tracking-wide text-[color:var(--se-text)] truncate">
                        Soin <span class="text-[color:var(--se-orange)]">&</span> Élégance
                    </p>
                    <!-- <p class="text-[10px] uppercase tracking-[0.28em] text-[color:var(--se-muted)] truncate">
                       Mon Dashboard 
                    </p> -->
                </div>
            </a>

            <button
                @click="toggleSidebar()"
                class="shrink-0 w-10 h-10 rounded-2xl border border-[color:var(--se-border)] bg-white text-[color:var(--se-orange)] hover:bg-[color:var(--se-cream)] transition flex items-center justify-center"
            >
                <template x-if="isCollapsed || isMobile">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                    </svg>
                </template>
                <template x-if="!isCollapsed && !isMobile">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                </template>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-5 overflow-y-auto se-scrollbar">

            {{-- Vue d’ensemble --}}
            <div>
                <p x-show="!isCollapsed" x-cloak class="se-nav-section-title">Navigation</p>

                <a href="{{ route('dashboard') }}"
                   class="se-nav-link {{ request()->routeIs('dashboard') ? 'se-nav-link-active' : '' }}"
                   :class="isCollapsed ? 'justify-center' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1v-5m10-10l2 2m-2-2v10a1 1 0 01-1 1v-5m-6 0a1 1 0 001-1v5"/>
                    </svg>
                    <span x-show="!isCollapsed" x-cloak>Vue d’ensemble</span>
                </a>
            </div>

            {{-- Client --}}
            <div>
                <p x-show="!isCollapsed" x-cloak class="se-nav-section-title">Mon espace client</p>

                <a href="{{ route('boutique.index') }}"
                   class="se-nav-link {{ request()->routeIs('boutique.*') ? 'se-nav-link-active-soft' : '' }}"
                   :class="isCollapsed ? 'justify-center' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span x-show="!isCollapsed" x-cloak>Boutique</span>
                </a>

                <a href="{{ route('commandes.index') }}"
                   class="se-nav-link {{ request()->routeIs('commandes.*') ? 'se-nav-link-active-soft' : '' }}"
                   :class="isCollapsed ? 'justify-center' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span x-show="!isCollapsed" x-cloak>Mes achats</span>
                </a>

                <a href="{{ route('rendez-vous.index') }}"
                   class="se-nav-link {{ request()->routeIs('rendez-vous.*') ? 'se-nav-link-active-soft' : '' }}"
                   :class="isCollapsed ? 'justify-center' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span x-show="!isCollapsed" x-cloak>Mes RDV beauté</span>
                </a>
            </div>

            {{-- Métier --}}
            @if($role !== 'client')
            <div class="pt-4 border-t border-[color:var(--se-border)]">
                <p x-show="!isCollapsed" x-cloak class="se-nav-section-title text-[color:var(--se-orange)]">Gestion professionnelle</p>

                @if($role === 'tailleur' || $role === 'admin')
                    <a href="{{ route('tailleur.produits.index') }}"
                       class="se-nav-link {{ request()->routeIs('tailleur.produits.*') ? 'se-nav-link-active-soft' : '' }}"
                       :class="isCollapsed ? 'justify-center' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span x-show="!isCollapsed" x-cloak>Catalogue couture</span>
                    </a>
                @endif

                @if($role === 'estheticien' || $role === 'admin')
                    <a href="{{ route('prestataire.services.index') }}"
                       class="se-nav-link {{ request()->routeIs('prestataire.services.*') ? 'se-nav-link-active-soft' : '' }}"
                       :class="isCollapsed ? 'justify-center' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2"/>
                        </svg>
                        <span x-show="!isCollapsed" x-cloak>Mes soins beauté</span>
                    </a>
                @endif
            </div>
            @endif

            {{-- Admin --}}
            @if($role === 'admin')
            <div class="pt-4 border-t border-[color:var(--se-border)]">
                <p x-show="!isCollapsed" x-cloak class="se-nav-section-title">Administration</p>

                <a href="{{ route('admin.users.index') }}"
                   class="se-nav-link {{ request()->routeIs('admin.users.*') ? 'se-nav-link-active-soft' : '' }}"
                   :class="isCollapsed ? 'justify-center' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span x-show="!isCollapsed" x-cloak>Utilisateurs</span>
                </a>
            </div>
            @endif
        </nav>

        {{-- Footer sidebar --}}
        <div class="p-3 border-t border-[color:var(--se-border)]">
            <a href="{{ route('profile.show') }}"
               class="se-nav-link mb-2"
               :class="isCollapsed ? 'justify-center' : ''">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span x-show="!isCollapsed" x-cloak>Mon profil</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full se-logout-btn"
                        :class="isCollapsed ? 'justify-center' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span x-show="!isCollapsed" x-cloak>Déconnexion</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Overlay mobile --}}
    <div x-show="sidebarOpen && isMobile"
         @click="sidebarOpen = false"
         x-cloak
         class="fixed inset-0 z-40 bg-[rgba(30,20,12,0.45)] backdrop-blur-sm lg:hidden"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
    </div>

    {{-- ==================== MAIN CONTENT ==================== --}}
    <main class="flex-1 min-w-0 flex flex-col overflow-hidden">
        {{-- Topbar --}}
        <header class="sticky top-0 z-30 border-b border-[color:var(--se-border)] bg-[color:rgba(255,250,244,0.80)] backdrop-blur-xl">
            <div class="h-20 px-4 lg:px-8 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true"
                            class="lg:hidden w-11 h-11 rounded-2xl bg-gradient-to-r from-[var(--se-orange)] to-[var(--se-orange-deep)] text-white flex items-center justify-center shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" d="M4 6h16M4 12h16m-7 6h7"/>
                        </svg>
                    </button>

                    <button @click="toggleSidebar()"
                            class="hidden lg:flex w-11 h-11 rounded-2xl  transition items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div class="min-w-0">
                      
                        <h1 class="font-serif text-lg lg:text-3xl font-semibold text-[color:var(--se-text)] truncate">
                            @yield('title', 'Dashboard')
                        </h1>
                    </div>
                </div>

                <div class="hidden sm:flex items-center gap-3">
                    <div class="se-topbar-chip">
                        <span class="w-2 h-2 rounded-full bg-[color:var(--se-orange)]"></span>
                        {{ $roleLabel }}
                    </div>

                    <div class="flex items-center gap-3 rounded-full border border-[color:var(--se-border)] bg-white px-3 py-2 shadow-sm">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[var(--se-orange)] to-[var(--se-orange-deep)] text-white flex items-center justify-center text-sm font-bold">
                            {{ $initial }}
                        </div>
                        <div class="hidden lg:block">
                            <p class="text-sm font-semibold leading-none text-[color:var(--se-text)]">
                                {{ $user->prenom ?? $user->name }}
                            </p>
                            <p class="text-xs mt-1 text-[color:var(--se-muted)]">
                                {{ $roleLabel }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <div class="flex-1 overflow-y-auto se-scrollbar">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
                @yield('content')
            </div>
        </div>
    </main>
</div>

@livewireScripts
@stack('scripts')

<style>
    :root{
        --se-bg: #fffaf4;
        --se-cream: #fff7ef;
        --se-cream-2: #f9efe3;
        --se-surface: #fffdf9;
        --se-border: #eadac7;
        --se-border-strong: #ddc4a9;

        --se-text: #2f241d;
        --se-text-soft: #5f4a3d;
        --se-muted: #866f60;

        --se-orange: #c96f2d;
        --se-orange-deep: #a7551f;
        --se-gold: #e7b26a;
    }

    [x-cloak] {
        display: none !important;
    }

    html, body {
        height: 100%;
    }

    .se-shell {
        background:
            radial-gradient(circle at top left, rgba(231,178,106,0.16), transparent 26%),
            radial-gradient(circle at bottom right, rgba(201,111,45,0.08), transparent 28%),
            var(--se-bg);
    }

    .se-nav-section-title {
        padding: 0 0.85rem;
        margin-bottom: 0.7rem;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.22em;
        color: var(--se-muted);
    }

    .se-nav-link {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        width: 100%;
        min-height: 3.2rem;
        padding: 0.9rem 1rem;
        border-radius: 1rem;
        color: var(--se-text-soft);
        transition: all .22s ease;
        font-weight: 500;
    }

    .se-nav-link:hover {
        background: var(--se-cream);
        color: var(--se-orange);
    }

    .se-nav-link-active {
        background: linear-gradient(135deg, var(--se-orange), var(--se-orange-deep));
        color: white;
        box-shadow: 0 14px 28px rgba(201,111,45,0.22);
    }

    .se-nav-link-active:hover {
        color: white;
        background: linear-gradient(135deg, var(--se-orange), var(--se-orange-deep));
    }

    .se-nav-link-active-soft {
        background: rgba(201,111,45,0.09);
        color: var(--se-orange-deep);
        font-weight: 700;
        border: 1px solid rgba(201,111,45,0.14);
    }

    .se-logout-btn {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        min-height: 3rem;
        padding: 0.8rem 1rem;
        border-radius: 1rem;
        color: #b64242;
        transition: all .22s ease;
        font-weight: 600;
    }

    .se-logout-btn:hover {
        background: rgba(182, 66, 66, 0.08);
    }

    .se-topbar-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        border-radius: 9999px;
        border: 1px solid var(--se-border);
        background: rgba(255,255,255,0.8);
        padding: 0.7rem 0.95rem;
        color: var(--se-text-soft);
        font-size: 0.88rem;
        font-weight: 600;
    }

    .se-scrollbar::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .se-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .se-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(201,111,45,0.18);
        border-radius: 9999px;
    }

    .se-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(201,111,45,0.28);
    }
</style>
</body>
</html>
