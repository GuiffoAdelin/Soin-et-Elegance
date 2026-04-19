{{-- resources/views/welcome.blade.php --}}
@extends('layouts.guest')

@section('content')
<div
    x-data="{
        mobileMenu: false,
        searchQuery: '',
        searchResults: [],
        isLoading: false,
        async searchProducts() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }
            this.isLoading = true;
            try {
                const response = await fetch(`/api/search?q=${encodeURIComponent(this.searchQuery)}`);
                this.searchResults = await response.json();
            } catch (error) {
                console.error('Erreur:', error);
            } finally {
                this.isLoading = false;
            }
        }
    }"
    class="se-page min-h-screen"
>
    {{-- Fonds décoratifs très subtils --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="se-orb se-orb-1"></div>
        <div class="se-orb se-orb-2"></div>
        <div class="se-grid"></div>
    </div>

    {{-- Header --}}
    <header class="fixed top-0 left-0 right-0 z-50 border-b border-[color:var(--se-border)] bg-[color:rgba(255,250,244,0.9)] backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-20 flex items-center justify-between gap-4">
                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3 shrink-0 group">
                    
                    <div>
                        <div class="font-serif text-xl sm:text-3xl font-bold tracking-wide text-[color:var(--se-text)]">
                            Soin <span class="text-[color:var(--se-orange)]">&</span> Élégance
                        </div>
                        <p class="hidden sm:block text-[10px] uppercase tracking-[0.32em] text-[color:var(--se-muted)]">
                            Haute couture & beauté
                        </p>
                    </div>
                </a>

                {{-- Navigation desktop --}}
                <nav class="hidden xl:flex items-center gap-8 text-sm font-medium text-[color:var(--se-text-soft)]">
                    <a href="#categories" class="hover:text-[color:var(--se-orange)] transition">Catégories</a>
                    <a href="#recommandations" class="hover:text-[color:var(--se-orange)] transition">Sélection</a>
                    <a href="#services" class="hover:text-[color:var(--se-orange)] transition">Soins</a>
                    <a href="#valeurs" class="hover:text-[color:var(--se-orange)] transition">Pourquoi nous</a>
                </nav>

                {{-- Recherche desktop --}}
                <div class="hidden lg:block flex-1 max-w-md relative">
                    <div class="relative">
                        <input
                            type="text"
                            x-model="searchQuery"
                            @input.debounce.300ms="searchProducts()"
                            placeholder="Rechercher un vêtement, un soin, un artisan..."
                            class="w-full rounded-full border border-[color:var(--se-border-strong)] bg-white/85 px-5 py-3 pr-12 text-sm text-[color:var(--se-text)] placeholder:text-[color:var(--se-muted-light)] outline-none focus:border-[color:var(--se-orange)] focus:ring-4 focus:ring-[color:rgba(201,111,45,0.10)] transition"
                        >
                        <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-gradient-to-r from-[var(--se-orange)] to-[var(--se-orange-deep)] text-white flex items-center justify-center shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0a7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Résultats --}}
                    <div
                        x-show="searchResults.length > 0 || isLoading"
                        x-transition
                        @click.away="searchResults = []"
                        class="absolute top-full left-0 right-0 mt-3 rounded-2xl border border-[color:var(--se-border)] bg-white shadow-[0_30px_80px_rgba(74,44,24,0.12)] overflow-hidden"
                    >
                        <template x-if="isLoading">
                            <div class="px-4 py-4 text-sm text-[color:var(--se-muted)]">Recherche en cours...</div>
                        </template>

                        <template x-for="result in searchResults" :key="result.id">
                            <a :href="result.url" class="flex items-center gap-3 px-4 py-3 hover:bg-[color:var(--se-cream-2)] transition border-b border-[color:var(--se-border)] last:border-b-0">
                                <img :src="result.image" alt="" class="w-12 h-12 rounded-xl object-cover bg-[color:var(--se-cream)]">
                                <div class="min-w-0 flex-1">
                                    <p x-text="result.nom" class="text-sm font-semibold text-[color:var(--se-text)] truncate"></p>
                                    <p x-text="result.prix" class="text-xs text-[color:var(--se-orange)] font-semibold mt-1"></p>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="hidden md:flex items-center gap-3 shrink-0">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="se-link-chip">
                            Mon espace
                        </a>
                        <a href="{{ route('boutique.index') }}" class="se-btn-primary">
                            Explorer
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="se-link-chip">
                            Connexion
                        </a>
                        <a href="{{ route('register.client') }}" class="se-btn-primary">
                            Créer un compte
                        </a>
                    @endauth
                </div>

                {{-- Burger mobile --}}
                <button
                    @click="mobileMenu = !mobileMenu"
                    class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-full border border-[color:var(--se-border-strong)] bg-white/80 text-[color:var(--se-text)]"
                    aria-label="Ouvrir le menu"
                >
                    <svg x-show="!mobileMenu" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2.2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <svg x-show="mobileMenu" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2.2" stroke-linecap="round" d="M6 6l12 12M18 6l-12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Menu mobile --}}
            <div
                x-show="mobileMenu"
                x-transition
                x-cloak
                class="md:hidden pb-5"
            >
                <div class="rounded-3xl border border-[color:var(--se-border)] bg-white/95 shadow-[0_25px_60px_rgba(74,44,24,0.10)] p-4 space-y-4">
                    <div class="relative">
                        <input
                            type="text"
                            x-model="searchQuery"
                            @input.debounce.300ms="searchProducts()"
                            placeholder="Rechercher..."
                            class="w-full rounded-2xl border border-[color:var(--se-border-strong)] bg-[color:var(--se-cream)] px-4 py-3 text-sm text-[color:var(--se-text)] placeholder:text-[color:var(--se-muted-light)] outline-none focus:border-[color:var(--se-orange)]"
                        >
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <a href="#categories" @click="mobileMenu = false" class="se-mobile-link">Catégories</a>
                        <a href="#recommandations" @click="mobileMenu = false" class="se-mobile-link">Sélection</a>
                        <a href="#services" @click="mobileMenu = false" class="se-mobile-link">Soins</a>
                        <a href="#valeurs" @click="mobileMenu = false" class="se-mobile-link">Pourquoi nous</a>
                    </div>

                    <div class="pt-2 border-t border-[color:var(--se-border)] flex flex-col gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="se-link-chip text-center">Accéder à mon espace</a>
                            <a href="{{ route('boutique.index') }}" class="se-btn-primary text-center">Explorer la boutique</a>
                        @else
                            <a href="{{ route('login') }}" class="se-link-chip text-center">Connexion</a>
                            <a href="{{ route('register.client') }}" class="se-btn-primary text-center">Créer un compte</a>
                            <a href="{{ route('register.prestataire') }}" class="se-btn-secondary text-center">Devenir prestataire</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="relative pt-20">
        {{-- HERO --}}
        <section class="relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-14 lg:pt-16 pb-14 lg:pb-20">
                <div class="grid lg:grid-cols-[1.15fr_0.85fr] gap-10 lg:gap-12 items-center">
                    {{-- Colonne gauche --}}
                    <div class="relative z-10">
                        <div class="inline-flex items-center gap-2 rounded-full border border-[color:rgba(201,111,45,0.18)] bg-white/80 px-4 py-2 text-xs sm:text-sm text-[color:var(--se-text-soft)] shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-[color:var(--se-orange)]"></span>
                            Marketplace camerounaise premium — mode sur mesure & beauté
                        </div>

                        @auth
                            <h1 class="mt-6 font-serif text-4xl sm:text-5xl lg:text-7xl leading-[0.98] font-semibold text-[color:var(--se-text)]">
                                Ravi de vous revoir sur
                                <span class="block text-[color:var(--se-orange)] italic">Soin & Élégance</span>
                            </h1>
                            <p class="mt-5 max-w-2xl text-base sm:text-lg lg:text-xl leading-8 text-[color:var(--se-muted)]">
                                Retrouvez des créations sur mesure, des soins raffinés et les meilleurs talents du Cameroun dans une interface pensée comme une maison de luxe.
                            </p>
                            <div class="mt-8 flex flex-wrap gap-4">
                                <a href="{{ url('/dashboard') }}" class="se-btn-primary-lg">
                                    Accéder à mon espace
                                </a>
                                <a href="{{ route('boutique.index') }}" class="se-btn-secondary-lg">
                                    Voir la boutique
                                </a>
                            </div>
                        @else
                            <h1 class="mt-6 font-serif text-4xl sm:text-5xl lg:text-7xl leading-[0.98] font-semibold text-[color:var(--se-text)]">
                                L’élégance
                                <span class="block italic text-[color:var(--se-orange)]">camerounaisement</span>
                            
                            </h1>
                            <p class="mt-5 max-w-2xl text-base sm:text-lg lg:text-xl leading-8 text-[color:var(--se-muted)]">
                                Une vitrine haut de gamme dédiée à la haute couture sur mesure, aux soins esthétiques et au savoir-faire d’exception. Une expérience chaleureuse, raffinée et profondément féminine.
                            </p>
                            <div class="mt-8 flex flex-wrap gap-4">
                                <a href="{{ route('boutique.index') }}" class="se-btn-primary-lg">
                                    Explorer la boutique
                                </a>
                                <a href="{{ route('register.prestataire') }}" class="se-btn-secondary-lg">
                                    Devenir prestataire
                                </a>
                            </div>
                        @endauth

                        <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="se-stat-card">
                                <div class="se-stat-value">{{ $categoriesPopulaires->count() ?: '8+' }}</div>
                                <div class="se-stat-label">Catégories iconiques</div>
                            </div>
                            <div class="se-stat-card">
                                <div class="se-stat-value">{{ $produitsRecommandes->count() ?: '50+' }}</div>
                                <div class="se-stat-label">Créations en vitrine</div>
                            </div>
                            <div class="se-stat-card">
                                <div class="se-stat-value">{{ $servicesEsthetique->count() ?: '20+' }}</div>
                                <div class="se-stat-label">Prestations beauté</div>
                            </div>
                        </div>
                    </div>

                    {{-- Colonne droite --}}
                    <div class="relative">
                        <div class="absolute -top-6 -left-6 w-28 h-28 rounded-full bg-[color:rgba(231,178,106,0.20)] blur-3xl"></div>
                        <div class="absolute -bottom-10 -right-4 w-40 h-40 rounded-full bg-[color:rgba(201,111,45,0.16)] blur-3xl"></div>

                        <div class="relative rounded-[2rem] border border-[color:var(--se-border)] bg-white/70 backdrop-blur-sm shadow-[0_30px_80px_rgba(74,44,24,0.12)] p-4 sm:p-5 lg:p-6">
                            <div class="grid gap-4">
                                <div class="relative overflow-hidden rounded-[1.6rem] min-h-[380px] lg:min-h-[520px]">
@php
    $produit = $produitsRecommandes->first();
@endphp

@if($produit)
    @if($produit->image_url)
        <img src="{{ asset('storage/' . $produit->image_url) }}" 
             class="w-full h-64 object-cover" alt="{{ $produit->nom_produit }}">
    @else
        <div class="h-64 bg-gray-200 flex items-center justify-center text-gray-400">Pas d'image</div>
    @endif
@else
    <div class="col-span-4 se-empty-state">Aucun produit disponible pour le moment.</div>
@endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-[rgba(37,24,16,0.72)] via-[rgba(37,24,16,0.18)] to-[rgba(255,255,255,0.04)]"></div>

                                    <div class="absolute top-4 left-4 right-4 flex items-start justify-between gap-4">
                                        <div class="rounded-2xl bg-white/88 backdrop-blur-md px-4 py-3 shadow-lg max-w-[220px]">
                                            <p class="text-[11px] uppercase tracking-[0.24em] text-[color:var(--se-muted)]">Signature</p>
                                            <p class="mt-1 text-sm font-semibold text-[color:var(--se-text)]">Haute couture & beauté premium</p>
                                        </div>
                                        <div class="rounded-2xl bg-[color:rgba(255,250,244,0.18)] border border-white/20 px-3 py-2 text-white text-xs backdrop-blur-md">
                                            Luxe sobre
                                        </div>
                                    </div>

                                    <div class="absolute left-4 right-4 bottom-4">
                                        <div class="rounded-[1.4rem] bg-white/92 backdrop-blur-xl p-5 shadow-[0_20px_50px_rgba(37,24,16,0.16)]">
                                            <div class="flex flex-wrap items-center justify-between gap-4">
                                                <div>
                                                    <p class="text-[11px] uppercase tracking-[0.28em] text-[color:var(--se-muted)]">Expérience</p>
                                                    <h3 class="mt-2 font-serif text-2xl text-[color:var(--se-text)]">
                                                        Une vitrine pensée comme une maison de prestige
                                                    </h3>
                                                </div>
                                                <div class="flex items-center gap-2 text-sm text-[color:var(--se-orange)] font-semibold">
                                                    <span class="w-2.5 h-2.5 rounded-full bg-[color:var(--se-orange)]"></span>
                                                    Raffinée • lisible • premium
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div class="se-mini-card">
                                        <p class="se-mini-label">Mode sur mesure</p>
                                        <p class="se-mini-text">Pièces élégantes, finitions premium et artisans sélectionnés.</p>
                                    </div>
                                    <div class="se-mini-card">
                                        <p class="se-mini-label">Beauté & soins</p>
                                        <p class="se-mini-text">Onglerie, soins esthétiques et prestations expertes.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- PRODUITS --}}
        <section id="recommandations" class="py-16 lg:py-24 bg-white/60">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="se-section-head">
                    <div>
                        <p class="se-kicker">Sélection premium</p>
                        <h2 class="se-section-title">Nos produits réalisés sur mesure</h2>
                    </div>
                    <a href="{{ route('boutique.index') }}" class="se-inline-link">
                        Voir toute la collection
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6 mt-10">
    @forelse($produits as $produit)
        <article class="group rounded-[1.6rem] border border-[color:var(--se-border)] bg-white overflow-hidden shadow-[0_16px_40px_rgba(74,44,24,0.07)] transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_22px_50px_rgba(74,44,24,0.12)]">
            
            <a href="{{ route('produit.show', $produit) }}" class="block">
                <div class="relative aspect-[1/1] overflow-hidden bg-[color:var(--se-cream)]">
                    @if($produit->image_url)
                        <img src="{{ asset('storage/' . $produit->image_url) }}"
                             class="w-full h-64 object-cover" alt="{{ $produit->nom_produit }}">
                    @else
                        <div class="h-64 bg-gray-200 flex items-center justify-center text-gray-400">Pas d'image</div>
                    @endif
                    
                    <div class="absolute top-3 left-3">
                        <span class="rounded-full bg-white/92 px-3 py-1 text-[11px] font-semibold text-[color:var(--se-text)] shadow-sm">
                            {{ $produit->categorie ?? 'Haute couture' }}
                        </span>
                    </div>
                </div>
            </a>

            <div class="p-4 lg:p-5">
                <h3 class="text-base lg:text-lg font-semibold text-[color:var(--se-text)] line-clamp-1">
                    {{ $produit->nom_produit }}
                </h3>
                <p class="mt-2 text-sm text-[color:var(--se-muted)] line-clamp-2 min-h-[2.8rem]">
                    {{ Str::limit($produit->description, 90) }}
                </p>
                
                <div class="mt-4 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-[0.20em] text-[color:var(--se-muted-light)]">À partir de</p>
                        <p class="mt-1 text-lg lg:text-xl font-bold text-[color:var(--se-orange-deep)]">
                            {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
                        </p>
                    </div>
                    
                    @if($produit->delai_confection_jours)
                        <div class="text-right">
                            <p class="text-xs text-[color:var(--se-muted-light)]">Délai</p>
                            <p class="text-sm font-medium text-[color:var(--se-text-soft)]">
                                {{ $produit->delai_confection_jours }} jours
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <div class="col-span-4 text-center py-12 text-gray-500">
            Vous n'avez aucun produit pour le moment.
        </div>
    @endforelse
</div>
            </div>
        </section>

        {{-- VALEURS --}}
        <section id="valeurs" class="pb-16 lg:pb-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-[2rem] border border-[color:var(--se-border)] bg-[linear-gradient(180deg,#fffdf9_0%,#f9f1e7_100%)] p-6 sm:p-8 lg:p-10 shadow-[0_20px_60px_rgba(74,44,24,0.08)]">
                    <div class="se-section-head !mb-8">
                        <div>
                            <p class="se-kicker">Pourquoi Soin & Élégance ?</p>
                            <h2 class="se-section-title">Une expérience mieux organisée et plus crédible</h2>
                        </div>
                        <p class="se-section-text">
                            Nous mettons l’accent sur la clarté, la confiance et la valeur perçue pour faire rayonner l’univers du luxe camerounais.
                        </p>
                    </div>

                    <div class="grid md:grid-cols-3 gap-5 lg:gap-6">
                        <div class="se-value-card">
                            <div class="se-icon-box">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2A10 10 0 1112 2a10 10 0 0110 10z"/>
                                </svg>
                            </div>
                            <h3 class="se-value-title">Navigation fluide</h3>
                            <p class="se-value-text">Une structure plus respirante, des sections hiérarchisées et une lecture immédiate sur mobile comme sur desktop.</p>
                        </div>

                        <div class="se-value-card">
                            <div class="se-icon-box">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <h3 class="se-value-title">Identité premium cohérente</h3>
                            <p class="se-value-text">Une palette crème chaude et orange sophistiqué, pensée pour le luxe discret et l’élégance féminine.</p>
                        </div>

                        <div class="se-value-card">
                            <div class="se-icon-box">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 8c-3.314 0-6 2.239-6 5s2.686 5 6 5s6-2.239 6-5s-2.686-5-6-5zm0 0V5m0 13v1"/>
                                </svg>
                            </div>
                            <h3 class="se-value-title">Confiance visuelle</h3>
                            <p class="se-value-text">Moins d’effets inutiles, plus de lisibilité, plus de contraste utile et une meilleure perception de qualité.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SERVICES --}}
        <section id="services" class="py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="se-section-head">
                    <div>
                        <p class="se-kicker">Beauté & bien-être</p>
                        <h2 class="se-section-title">Services d’exception</h2>
                    </div>
                    <p class="se-section-text">
                        Des prestations pensées pour sublimer l’allure, le soin de soi et la féminité avec un rendu premium et rassurant.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6 mt-10">
                    @forelse($servicesEsthetique as $service)
                        <article class="group rounded-[1.6rem] border border-[color:var(--se-border)] bg-white overflow-hidden shadow-[0_16px_40px_rgba(74,44,24,0.07)] transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_22px_50px_rgba(74,44,24,0.12)]">
                            <div class="relative h-56 overflow-hidden bg-[color:var(--se-cream)]">
                                @if($service->image_soin)
    <img src="{{ asset('storage/' . $service->image_soin) }}" 
         class="w-full h-64 object-cover" alt="{{ $service->nom_soin }}">
@else
    <div class="h-64 bg-gray-200 flex items-center justify-center text-gray-400">Pas d'image</div>
@endif 
                                <div class="absolute inset-0 bg-gradient-to-t from-[rgba(30,20,12,0.30)] to-transparent"></div>
                            </div>

                            <div class="p-5">
                                <div class="flex items-start justify-between gap-4">
                                    <h3 class="font-serif text-2xl text-[color:var(--se-text)] leading-tight">
                                        {{ $service->nom_soin }}
                                    </h3>
                                    <span class="text-sm font-bold text-[color:var(--se-orange-deep)] whitespace-nowrap">
                                        {{ number_format($service->prix, 0, ',', ' ') }} FCFA
                                    </span>
                                </div>

                                <p class="mt-3 text-sm text-[color:var(--se-muted)] line-clamp-2 min-h-[2.8rem]">
                                    {{ $service->description }}
                                </p>

                                <div class="mt-5 pt-4 border-t border-[color:var(--se-border)] flex items-center justify-between gap-3">
                                    <span class="text-sm text-[color:var(--se-text-soft)]">
                                        {{ $service->duree_minutes }} min
                                    </span>
                                    <a href="#" class="se-btn-primary-sm">
                                        Réserver
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-3 se-empty-state">Aucun service disponible pour le moment.</div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="py-16 lg:py-24">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden rounded-[2rem] border border-[color:rgba(255,255,255,0.20)] bg-[linear-gradient(135deg,#ad5d24_0%,#c96f2d_45%,#e7b26a_100%)] p-8 sm:p-10 lg:p-14 shadow-[0_28px_80px_rgba(173,93,36,0.28)]">
                    <div class="absolute inset-0 opacity-10 bg-repeat" style="background-image:url('{{ asset('images/african-pattern.png') }}')"></div>

                    <div class="relative text-center max-w-3xl mx-auto">
                        <p class="text-xs sm:text-sm uppercase tracking-[0.30em] text-[color:rgba(255,245,235,0.78)]">
                            Rejoindre la plateforme
                        </p>
                        <h2 class="mt-4 font-serif text-3xl sm:text-4xl lg:text-5xl text-white font-semibold leading-tight">
                            Faites rayonner votre talent avec une vitrine plus haut de gamme
                        </h2>
                        <p class="mt-4 text-sm sm:text-base lg:text-lg text-[color:rgba(255,245,235,0.86)] leading-8">
                            Couture sur mesure, onglerie, esthétique et services premium : développez votre présence dans un univers élégant, crédible et inspirant.
                        </p>

                        <div class="mt-8 flex flex-wrap justify-center gap-4">
                            <a href="{{ route('register.prestataire') }}" class="se-cta-white">
                                Devenir prestataire
                            </a>
                            @guest
                                <a href="{{ route('register.client') }}" class="se-cta-outline">
                                    Créer un compte client
                                </a>
                            @else
                                <a href="{{ url('/dashboard') }}" class="se-cta-outline">
                                    Aller à mon espace
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer simplifié --}}
    <footer class="mt-4 border-t border-[color:var(--se-border)] bg-[color:rgba(255,250,244,0.88)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="max-w-xl">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--se-orange)] to-[var(--se-orange-deep)] text-white flex items-center justify-center shadow-md">
                            <span class="font-serif font-bold">S&E</span>
                        </div>
                        <div>
                            <p class="font-serif text-xl font-semibold text-[color:var(--se-text)]">Soin & Élégance</p>
                            <p class="text-sm text-[color:var(--se-muted)]">Haute couture, beauté et savoir-faire premium au Cameroun.</p>
                        </div>
                    </div>
                </div>

                <nav class="flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-[color:var(--se-text-soft)]">
                    <a href="{{ route('boutique.index') }}" class="hover:text-[color:var(--se-orange)] transition">Boutique</a>
                    <a href="#categories" class="hover:text-[color:var(--se-orange)] transition">Catégories</a>
                    <a href="#services" class="hover:text-[color:var(--se-orange)] transition">Services</a>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="hover:text-[color:var(--se-orange)] transition">Mon espace</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-[color:var(--se-orange)] transition">Connexion</a>
                        <a href="{{ route('register.prestataire') }}" class="hover:text-[color:var(--se-orange)] transition">Devenir prestataire</a>
                    @endauth
                </nav>
            </div>

            <div class="mt-6 pt-6 border-t border-[color:var(--se-border)] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs sm:text-sm text-[color:var(--se-muted)]">
                <p>© 2026 Soin & Élégance. Tous droits réservés.</p>
                <p>Conçu pour une expérience luxe sobre, chaleureuse et élégante.</p>
            </div>
        </div>
    </footer>
</div>

<script>
function addToCart(productId, productName, price) {
    fetch('/panier/ajouter', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            id_produit: productId,
            quantite: 1,
            nom_produit: productName,
            prix: price
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Produit ajouté au panier', 'success');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showToast('Erreur lors de l’ajout', 'error');
    });
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `fixed top-24 right-4 z-[60] px-5 py-3 rounded-2xl shadow-2xl text-white animate-slide-in-right ${
        type === 'success'
            ? 'bg-[rgba(48,128,88,0.95)]'
            : 'bg-[rgba(179,63,63,0.95)]'
    }`;
    toast.innerHTML = `
        <div class="flex items-center gap-3 text-sm font-medium">
            <span>${type === 'success' ? '✓' : '✕'}</span>
            <span>${message}</span>
        </div>
    `;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(24px)';
        setTimeout(() => toast.remove(), 300);
    }, 2600);
}
</script>

<style>
    :root {
        --se-bg: #fffaf4;
        --se-cream: #fff7ef;
        --se-cream-2: #f9efe3;
        --se-surface: #fffdf9;
        --se-border: #eadac7;
        --se-border-strong: #dec6ae;

        --se-text: #2f241d;
        --se-text-soft: #5f4a3d;
        --se-muted: #7e695b;
        --se-muted-light: #a08775;

        --se-orange: #c96f2d;
        --se-orange-deep: #a7551f;
        --se-orange-soft: #df8a4e;
        --se-gold: #e7b26a;
    }

    [x-cloak] { display: none !important; }

    .se-page {
        background:
            radial-gradient(circle at top left, rgba(231,178,106,0.14), transparent 28%),
            radial-gradient(circle at bottom right, rgba(201,111,45,0.08), transparent 30%),
            var(--se-bg);
        color: var(--se-text);
    }

    .se-orb {
        position: absolute;
        border-radius: 9999px;
        filter: blur(90px);
        opacity: 0.55;
    }

    .se-orb-1 {
        top: -60px;
        left: -80px;
        width: 260px;
        height: 260px;
        background: rgba(231, 178, 106, 0.18);
    }

    .se-orb-2 {
        right: -80px;
        top: 220px;
        width: 300px;
        height: 300px;
        background: rgba(201, 111, 45, 0.10);
    }

    .se-grid {
        position: absolute;
        inset: 0;
        opacity: 0.02;
        background-image:
            linear-gradient(to right, #000 1px, transparent 1px),
            linear-gradient(to bottom, #000 1px, transparent 1px);
        background-size: 60px 60px;
    }

    .se-kicker {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: var(--se-orange);
    }

    .se-section-head {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 0.5rem;
    }

    @media (min-width: 1024px) {
        .se-section-head {
            flex-direction: row;
            align-items: end;
            justify-content: space-between;
            gap: 2rem;
        }
    }

    .se-section-title {
        margin-top: 0.45rem;
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(2rem, 4vw, 3.35rem);
        line-height: 1.05;
        font-weight: 600;
        color: var(--se-text);
    }

    .se-section-text {
        max-width: 36rem;
        font-size: 0.98rem;
        line-height: 1.9;
        color: var(--se-muted);
    }

    .se-btn-primary,
    .se-btn-primary-sm,
    .se-btn-primary-lg,
    .se-btn-secondary,
    .se-btn-secondary-lg,
    .se-link-chip,
    .se-cta-white,
    .se-cta-outline {
        transition: all .25s ease;
    }

    .se-btn-primary,
    .se-btn-primary-sm,
    .se-btn-primary-lg {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        font-weight: 600;
        color: white;
        background: linear-gradient(135deg, var(--se-orange), var(--se-orange-deep));
        box-shadow: 0 14px 30px rgba(201, 111, 45, 0.22);
    }

    .se-btn-primary:hover,
    .se-btn-primary-sm:hover,
    .se-btn-primary-lg:hover {
        transform: translateY(-1px);
        box-shadow: 0 18px 36px rgba(201, 111, 45, 0.30);
    }

    .se-btn-primary { padding: 0.78rem 1.2rem; font-size: 0.92rem; }
    .se-btn-primary-sm { padding: 0.62rem 1rem; font-size: 0.82rem; }
    .se-btn-primary-lg { padding: 0.98rem 1.55rem; font-size: 0.98rem; }

    .se-btn-secondary,
    .se-btn-secondary-lg,
    .se-link-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        border: 1px solid var(--se-border-strong);
        color: var(--se-text);
        background: rgba(255,255,255,0.76);
        backdrop-filter: blur(10px);
    }

    .se-btn-secondary:hover,
    .se-btn-secondary-lg:hover,
    .se-link-chip:hover {
        border-color: var(--se-orange);
        color: var(--se-orange);
        background: #fff;
    }

    .se-btn-secondary { padding: 0.78rem 1.2rem; font-size: 0.92rem; }
    .se-btn-secondary-lg { padding: 0.98rem 1.55rem; font-size: 0.98rem; }
    .se-link-chip { padding: 0.72rem 1.05rem; font-size: 0.92rem; }

    .se-mobile-link {
        border: 1px solid var(--se-border);
        border-radius: 1rem;
        padding: 0.9rem 1rem;
        background: var(--se-cream);
        color: var(--se-text);
        font-weight: 500;
        text-align: center;
        transition: .2s ease;
    }

    .se-mobile-link:hover {
        color: var(--se-orange);
        border-color: var(--se-orange);
        background: white;
    }

    .se-stat-card {
        border: 1px solid var(--se-border);
        background: rgba(255,255,255,0.72);
        backdrop-filter: blur(12px);
        border-radius: 1.4rem;
        padding: 1rem 1.1rem;
        box-shadow: 0 12px 30px rgba(74,44,24,0.06);
    }

    .se-stat-value {
        font-family: Georgia, "Times New Roman", serif;
        font-size: 1.5rem;
        line-height: 1;
        color: var(--se-orange-deep);
        font-weight: 700;
    }

    .se-stat-label {
        margin-top: 0.5rem;
        font-size: 0.88rem;
        color: var(--se-muted);
    }

    .se-mini-card {
        border: 1px solid var(--se-border);
        border-radius: 1.4rem;
        background: rgba(255,255,255,0.82);
        padding: 1rem 1.1rem;
    }

    .se-mini-label {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.2em;
        color: var(--se-orange);
        font-weight: 700;
    }

    .se-mini-text {
        margin-top: 0.55rem;
        font-size: 0.92rem;
        line-height: 1.7;
        color: var(--se-text-soft);
    }

    .se-value-card {
        background: rgba(255,255,255,0.8);
        border: 1px solid var(--se-border);
        border-radius: 1.5rem;
        padding: 1.35rem;
        box-shadow: 0 14px 30px rgba(74,44,24,0.05);
    }

    .se-icon-box {
        width: 2.9rem;
        height: 2.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        color: white;
        background: linear-gradient(135deg, var(--se-orange), var(--se-orange-deep));
        box-shadow: 0 12px 24px rgba(201,111,45,0.22);
    }

    .se-value-title {
        margin-top: 1rem;
        font-size: 1.08rem;
        font-weight: 700;
        color: var(--se-text);
    }

    .se-value-text {
        margin-top: 0.5rem;
        font-size: 0.93rem;
        line-height: 1.8;
        color: var(--se-muted);
    }

    .se-inline-link {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        color: var(--se-orange);
        font-weight: 600;
    }

    .se-inline-link:hover {
        color: var(--se-orange-deep);
    }

    .se-empty-state {
        text-align: center;
        padding: 3rem 1rem;
        border: 1px dashed var(--se-border-strong);
        border-radius: 1.5rem;
        background: rgba(255,255,255,0.7);
        color: var(--se-muted);
    }

    .se-cta-white,
    .se-cta-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 3.3rem;
        padding: 0 1.35rem;
        border-radius: 9999px;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .se-cta-white {
        background: white;
        color: var(--se-orange-deep);
        box-shadow: 0 18px 40px rgba(73,31,10,0.18);
    }

    .se-cta-white:hover {
        transform: translateY(-1px);
    }

    .se-cta-outline {
        border: 1px solid rgba(255,255,255,0.4);
        color: white;
        background: rgba(255,255,255,0.05);
    }

    .se-cta-outline:hover {
        background: rgba(255,255,255,0.10);
    }

    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @keyframes slide-in-right {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    .animate-slide-in-right {
        animation: slide-in-right .3s ease-out forwards;
    }
</style>
@endsection
