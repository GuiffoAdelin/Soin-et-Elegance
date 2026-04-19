@extends('layouts.admin')

@section('title', 'Tableau de bord - Soin & Élégance')

@section('content')
@php
    $user = auth()->user();
    $role = $user->role;

    $roleLabels = [
        'admin' => 'Administratrice / Administrateur',
        'tailleur' => 'Tailleur/Maison de couture',
        'estheticien' => 'Estheticienne/Expert beauté',
        'client' => 'Cliente / Client premium',
    ];

    $roleDescriptions = [
        'admin' => 'Pilotez la plateforme, surveillez les utilisateurs et garantissez une expérience premium.',
        'tailleur' => 'Gérez vos créations, valorisez votre savoir-faire et développez votre vitrine haut de gamme.',
        'estheticien' => 'Organisez vos prestations, sublimez votre image et faites rayonner votre expertise beauté.',
        'client' => 'Retrouvez vos sélections, vos rendez-vous et vos préférences dans un espace raffiné.',
    ];

    $roleLabel = $roleLabels[$role] ?? ucfirst($role);
    $roleDescription = $roleDescriptions[$role] ?? 'Bienvenue dans votre espace personnel Soin & Élégance.';
@endphp

<div class="se-dashboard relative space-y-8 lg:space-y-10">
    {{-- Fond décoratif subtil --}}
    <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
        <div class="se-blur se-blur-1"></div>
        <div class="se-blur se-blur-2"></div>
    </div>

    {{-- Hero de bienvenue --}}
    <section class="relative overflow-hidden rounded-[2rem] border border-[color:var(--se-border)] bg-[linear-gradient(135deg,#b86124_0%,#cf7a34_45%,#e6b068_100%)] p-6 sm:p-8 lg:p-10 text-white shadow-[0_30px_80px_rgba(173,93,36,0.25)]">
        <div class="absolute inset-0 opacity-10 bg-repeat" style="background-image: radial-gradient(circle, rgba(255,255,255,0.35) 1px, transparent 1px); background-size: 18px 18px;"></div>

        <div class="relative flex flex-col xl:flex-row xl:items-end xl:justify-between gap-8">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 backdrop-blur-md px-4 py-2 text-xs sm:text-sm text-white/90">
                    <span class="w-2 h-2 rounded-full bg-white"></span>
                    Tableau de bord premium
                </div>

                <h1 class="mt-5 font-serif text-3xl sm:text-4xl lg:text-5xl font-semibold leading-tight">
                    Bonjour, {{ $user->prenom }} <span class="inline-block">👋</span>
                </h1>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center rounded-full bg-white/15 px-4 py-2 text-sm font-semibold text-white backdrop-blur-md border border-white/20">
                        {{ $roleLabel }}
                    </span>
                </div>

                <p class="mt-5 max-w-2xl text-sm sm:text-base lg:text-lg leading-7 text-white/90">
                    {{ $roleDescription }}
                </p>
            </div>

            
        </div>
    </section>

    {{-- Navigation rapide --}}
    <section>
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-5 lg:mb-6">
            <div>
                <p class="se-kicker">Navigation rapide</p>
                <h2 class="se-section-title">Vos accès essentiels</h2>
            </div>
            <p class="se-section-text">
                Retrouvez rapidement les sections importantes de votre espace personnel.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 lg:gap-6">
            {{-- Boutique --}}
            <a href="{{ route('boutique.index') }}" class="se-card group">
                <div class="se-icon-wrap bg-[rgba(201,111,45,0.10)] text-[color:var(--se-orange)]">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <div class="mt-6">
                    <h3 class="se-card-title">Boutique</h3>
                    <p class="se-card-text">Découvrez vêtements sur mesure, pièces élégantes et services beauté premium.</p>
                </div>
                <div class="se-card-link">
                    Explorer
                    <span>→</span>
                </div>
            </a>

            {{-- Panier --}}
            <a href="{{ route('panier.index') }}" class="se-card group">
                <div class="se-icon-wrap bg-[rgba(231,178,106,0.18)] text-[color:var(--se-orange-deep)]">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="mt-6">
                    <h3 class="se-card-title">Mon Panier</h3>
                    <p class="se-card-text">Retrouvez vos articles sélectionnés et finalisez vos commandes en toute simplicité.</p>
                </div>
                <div class="se-card-link">
                    Consulter
                    <span>→</span>
                </div>
            </a>

            {{-- RDV --}}
            <a href="{{ route('rendez-vous.index') }}" class="se-card group">
                <div class="se-icon-wrap bg-[rgba(201,111,45,0.10)] text-[color:var(--se-orange)]">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="mt-6">
                    <h3 class="se-card-title">Mes rendez-vous</h3>
                    <p class="se-card-text">Suivez vos réservations beauté, vos créneaux et vos prochaines prestations.</p>
                </div>
                <div class="se-card-link">
                    Gérer
                    <span>→</span>
                </div>
            </a>

            {{-- Profil --}}
            <a href="{{ route('profile.show') }}" class="se-card group">
                <div class="se-icon-wrap bg-[rgba(231,178,106,0.18)] text-[color:var(--se-orange-deep)]">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="mt-6">
                    <h3 class="se-card-title">Mon profil</h3>
                    <p class="se-card-text">Mettez à jour vos informations personnelles et renforcez votre présence sur la plateforme.</p>
                </div>
                <div class="se-card-link">
                    Modifier
                    <span>→</span>
                </div>
            </a>
        </div>
    </section>

    {{-- Bloc rôle spécifique --}}
    <section class="">
        <div class="rounded-[2rem] border border-[color:var(--se-border)] bg-white p-6 lg:p-8 shadow-[0_18px_45px_rgba(74,44,24,0.07)]">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <p class="se-kicker">Espace personnalisé</p>
                    <h2 class="se-section-title !text-[2rem]">
                        @if($role === 'admin')
                            Administration centrale
                        @elseif($role === 'tailleur')
                            Espace maison de couture
                        @elseif($role === 'estheticien')
                            Espace beauté & prestations
                        @else
                            Espace client premium
                        @endif
                    </h2>
                </div>

                <span class="inline-flex items-center self-start rounded-full border border-[color:var(--se-border-strong)] bg-[color:var(--se-cream)] px-4 py-2 text-sm font-medium text-[color:var(--se-text-soft)]">
                    {{ $roleLabel }}
                </span>
            </div>

            <p class="mt-4 text-[15px] leading-8 text-[color:var(--se-muted)]">
                @if($role === 'admin')
                    Accédez aux fonctions essentielles de supervision et assurez la qualité globale de l’écosystème Soin & Élégance.
                @elseif($role === 'tailleur')
                    Mettez vos créations en avant, organisez votre catalogue et valorisez votre expertise couture dans un environnement premium.
                @elseif($role === 'estheticien')
                    Présentez vos prestations, développez votre activité et améliorez la visibilité de vos services esthétiques.
                @else
                    Continuez votre expérience en explorant les collections, en suivant vos rendez-vous et en personnalisant votre profil.
                @endif
            </p>

            <div class="mt-6 flex flex-wrap gap-4">
                @if($role === 'admin')
                    <a href="{{ route('admin.users.index') }}" class="se-btn-primary">
                        Gérer les utilisateurs
                    </a>
                    <a href="{{ route('profile.show') }}" class="se-btn-secondary">
                        Voir mon profil
                    </a>
                @elseif($role === 'tailleur')
                    <a href="{{ route('tailleur.produits.index') }}" class="se-btn-primary">
                        Gérer mes produits
                    </a>
                    <a href="{{ route('profile.show') }}" class="se-btn-secondary">
                        Mettre à jour mon profil
                    </a>
                @elseif($role === 'estheticien')
                    <a href="{{ route('prestataire.produits.index') }}" class="se-btn-primary">
                        Gérer mes services
                    </a>
                    <a href="{{ route('profile.show') }}" class="se-btn-secondary">
                        Mettre à jour mon profil
                    </a>
                @else
                    <a href="{{ route('boutique.index') }}" class="se-btn-primary">
                        Continuer mes achats
                    </a>
                    <a href="{{ route('rendez-vous.index') }}" class="se-btn-secondary">
                        Voir mes rendez-vous
                    </a>
                @endif
            </div>
        </div>

        
    </section>
</div>

<style>
    :root {
        --se-bg: #fffaf4;
        --se-cream: #fff7ef;
        --se-surface: #fffdfa;
        --se-border: #eadac7;
        --se-border-strong: #ddc4a9;

        --se-text: #2f241d;
        --se-text-soft: #5f4a3d;
        --se-muted: #7f6a5d;

        --se-orange: #c96f2d;
        --se-orange-deep: #a7551f;
        --se-gold: #e7b26a;
    }

    .se-dashboard {
        color: var(--se-text);
    }

    .se-blur {
        position: absolute;
        border-radius: 9999px;
        filter: blur(90px);
        opacity: .45;
    }

    .se-blur-1 {
        top: -30px;
        left: -40px;
        width: 220px;
        height: 220px;
        background: rgba(231, 178, 106, 0.20);
    }

    .se-blur-2 {
        right: -50px;
        top: 220px;
        width: 260px;
        height: 260px;
        background: rgba(201, 111, 45, 0.10);
    }

    .se-kicker {
        font-size: .76rem;
        line-height: 1;
        font-weight: 700;
        letter-spacing: .24em;
        text-transform: uppercase;
        color: var(--se-orange);
    }

    .se-section-title {
        margin-top: .55rem;
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(2rem, 3vw, 2.6rem);
        line-height: 1.08;
        font-weight: 600;
        color: var(--se-text);
    }

    .se-section-text {
        max-width: 34rem;
        color: var(--se-muted);
        line-height: 1.85;
        font-size: .95rem;
    }

    .se-hero-stat {
        border: 1px solid rgba(255,255,255,.18);
        background: rgba(255,255,255,.12);
        backdrop-filter: blur(10px);
        border-radius: 1.4rem;
        padding: 1rem 1.1rem;
    }

    .se-hero-stat-label {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .18em;
        color: rgba(255,255,255,.72);
    }

    .se-hero-stat-value {
        margin-top: .5rem;
        font-size: 1.25rem;
        font-weight: 700;
        color: white;
    }

    .se-card {
        position: relative;
        display: block;
        border-radius: 1.75rem;
        border: 1px solid var(--se-border);
        background: rgba(255,255,255,.92);
        padding: 1.6rem;
        box-shadow: 0 18px 45px rgba(74,44,24,.06);
        transition: all .28s ease;
        overflow: hidden;
    }

    .se-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(201,111,45,.03), transparent 50%);
        opacity: 0;
        transition: opacity .28s ease;
    }

    .se-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 56px rgba(74,44,24,.11);
        border-color: #d9b894;
    }

    .se-card:hover::before {
        opacity: 1;
    }

    .se-icon-wrap {
        width: 4rem;
        height: 4rem;
        border-radius: 1.25rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .se-card-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--se-text);
    }

    .se-card-text {
        margin-top: .7rem;
        color: var(--se-muted);
        line-height: 1.8;
        font-size: .95rem;
    }

    .se-card-link {
        margin-top: 1.35rem;
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        font-size: .92rem;
        font-weight: 700;
        color: var(--se-orange);
    }

    .group:hover .se-card-link {
        color: var(--se-orange-deep);
    }

    .se-btn-primary,
    .se-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 3.1rem;
        padding: 0 1.3rem;
        border-radius: 9999px;
        font-size: .95rem;
        font-weight: 700;
        transition: all .24s ease;
    }

    .se-btn-primary {
        color: white;
        background: linear-gradient(135deg, var(--se-orange), var(--se-orange-deep));
        box-shadow: 0 14px 30px rgba(201,111,45,.22);
    }

    .se-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 18px 36px rgba(201,111,45,.28);
    }

    .se-btn-secondary {
        color: var(--se-text);
        border: 1px solid var(--se-border-strong);
        background: white;
    }

    .se-btn-secondary:hover {
        border-color: var(--se-orange);
        color: var(--se-orange);
    }

    .se-info-row {
        display: flex;
        align-items: center;
        gap: .75rem;
        color: var(--se-text-soft);
        font-size: .95rem;
        line-height: 1.7;
    }

    .se-dot {
        width: .55rem;
        height: .55rem;
        border-radius: 9999px;
        background: linear-gradient(135deg, var(--se-orange), var(--se-gold));
        flex-shrink: 0;
    }
</style>
@endsection
