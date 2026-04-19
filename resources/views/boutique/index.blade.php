@extends('layouts.admin')

@section('title', 'Boutique - Soin & Élégance')

@section('content')
<div class="space-y-8 lg:space-y-10">

    {{-- En-tête premium --}}
    <!-- <section class="relative overflow-hidden rounded-[2rem] border border-[color:var(--se-border)] bg-[linear-gradient(135deg,#fffdf9_0%,#f9efe3_45%,#fff8f1_100%)] p-6 sm:p-8 lg:p-10 shadow-[0_22px_60px_rgba(74,44,24,0.08)]">
        <div class="absolute inset-0 opacity-[0.06] bg-repeat"
             style="background-image: radial-gradient(circle, rgba(201,111,45,0.55) 1px, transparent 1px); background-size: 20px 20px;">
        </div>

        <div class="relative flex flex-col xl:flex-row xl:items-end xl:justify-between gap-8">
            <div class="max-w-3xl">
                <p class="se-kicker">Collection premium</p>
                <h1 class="mt-3 font-serif text-3xl sm:text-4xl lg:text-5xl font-semibold leading-tight text-[color:var(--se-text)]">
                    La Boutique
                </h1>
                <p class="mt-4 text-[15px] sm:text-base leading-8 text-[color:var(--se-muted)] max-w-2xl">
                    Découvrez une sélection élégante de créations couture, accessoires raffinés et services beauté d’exception, pensée pour une expérience haut de gamme.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 lg:min-w-[420px]">
                <div class="se-mini-stat">
                    <p class="se-mini-stat-label">Univers</p>
                    <p class="se-mini-stat-value">Couture</p>
                </div>
                <div class="se-mini-stat">
                    <p class="se-mini-stat-label">Expérience</p>
                    <p class="se-mini-stat-value">Luxe</p>
                </div>
                <div class="se-mini-stat col-span-2 sm:col-span-1">
                    <p class="se-mini-stat-label">Beauté</p>
                    <p class="se-mini-stat-value">Premium</p>
                </div>
            </div> 
        </div>
    </section> -->

    {{-- Barre filtres premium --}}
    <section class="rounded-[2rem] border border-[color:var(--se-border)] bg-white p-5 sm:p-6 lg:p-7 shadow-[0_16px_40px_rgba(74,44,24,0.06)]">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <div>
                <p class="se-kicker">Recherche & filtres</p>
                <h2 class="mt-2 font-serif text-2xl sm:text-3xl font-semibold text-[color:var(--se-text)]">
                    Affinez votre sélection
                </h2>
                <p class="mt-2 text-sm sm:text-base text-[color:var(--se-muted)]">
                    Retrouvez rapidement un produit, un accessoire ou un service beauté selon vos envies.
                </p>
            </div>

            <div class="text-sm text-[color:var(--se-text-soft)]">
                @if(method_exists($produits, 'total'))
                    <span class="font-semibold text-[color:var(--se-orange-deep)]">{{ $produits->total() }}</span> résultat(s)
                @else
                    <span class="font-semibold text-[color:var(--se-orange-deep)]">{{ $produits->count() }}</span> élément(s)
                @endif
            </div>
        </div>

        <form action="{{ route('boutique.index') }}" method="GET" class="mt-6">
            <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.65fr_auto_auto] gap-4">
                <div class="relative">
    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Rechercher un vêtement..."
        {{-- On augmente le padding à gauche (pl-14 ou plus) --}}
        class="se-filter-input !pl-14 w-full" 
    >
    <svg class="w-5 h-5 text-[color:var(--se-muted)] absolute left-4 top-1/2 -translate-y-1/2"
         fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0a7 7 0 0114 0z"/>
    </svg>
</div>

                <div>
                    <select name="categorie" class="se-filter-input" onchange="this.form.submit()">
                        <option value="">Toutes les catégories</option>
                        <option value="Vêtements" {{ request('categorie') == 'Vêtements' ? 'selected' : '' }}>Vêtements</option>
                        <option value="Accessoires" {{ request('categorie') == 'Accessoires' ? 'selected' : '' }}>Accessoires</option>
                        <option value="Soins" {{ request('categorie') == 'Soins' ? 'selected' : '' }}>Soins & Beauté</option>
                    </select>
                </div>

                <button type="submit" class="se-btn-primary h-[56px]">
                    Rechercher
                </button>

                <a href="{{ route('boutique.index') }}" class="se-btn-secondary h-[56px]">
                    Réinitialiser
                </a>
            </div>
        </form>

        {{-- Filtres actifs --}}
        @if(request('search') || request('categorie'))
            <div class="mt-5 flex flex-wrap items-center gap-3">
                <span class="text-sm font-medium text-[color:var(--se-muted)]">Filtres actifs :</span>

                @if(request('search'))
                    <span class="se-active-filter">
                        Recherche : "{{ request('search') }}"
                    </span>
                @endif

                @if(request('categorie'))
                    <span class="se-active-filter">
                        Catégorie : {{ request('categorie') }}
                    </span>
                @endif
            </div>
        @endif
    </section>

    {{-- Grille produits / services --}}
    <section>
        <div class="flex items-center justify-between mb-5 lg:mb-6">
            <div>
                <p class="se-kicker">Sélection</p>
                <h2 class="mt-2 font-serif text-2xl sm:text-3xl font-semibold text-[color:var(--se-text)]">
                    Nos pépites du moment
                </h2>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 lg:gap-6">
            @forelse($produits as $item)
                @php
                    $isService = isset($item->type) && $item->type === 'service';
                    $detailRoute = $isService
                        ? route('rendez-vous.create', ['serviceId' => $item->id])
                        : route('produit.show', ['produit' => $item->id]);

                    $image = $item->image_url
                        ? asset('storage/' . $item->image_url)
                        : asset('images/placeholder.jpg');

                    $categorieLabel = $item->categorie ?? ($isService ? 'Soins & Beauté' : 'Haute Couture');
                @endphp

                <article class="se-product-card group">
                    {{-- Image --}}
                    <a href="{{ $detailRoute }}" class="block relative overflow-hidden aspect-[4/5] bg-[color:var(--se-cream)]">
                        <img
                            src="{{ $image }}"
                            alt="{{ $item->nom_produit }}"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-105"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-[rgba(29,20,14,0.22)] via-transparent to-transparent"></div>

                        <div class="absolute top-4 left-4">
                            <span class="se-badge {{ $isService ? 'se-badge-service' : 'se-badge-product' }}">
                                {{ $categorieLabel }}
                            </span>
                        </div>

                        @if($isService)
                            <div class="absolute top-4 right-4">
                                <span class="se-floating-chip">
                                    Service
                                </span>
                            </div>
                        @endif
                    </a>

                    {{-- Contenu --}}
                    <div class="p-5 lg:p-6">
                        <div class="min-h-[88px]">
                            <h3 class="text-lg lg:text-xl font-semibold text-[color:var(--se-text)] line-clamp-1 group-hover:text-[color:var(--se-orange)] transition">
                                {{ $item->nom_produit }}
                            </h3>

                            @if(!empty($item->description))
                                <p class="mt-3 text-sm leading-7 text-[color:var(--se-muted)] line-clamp-2">
                                    {{ Str::limit($item->description, 95) }}
                                </p>
                            @else
                                <p class="mt-3 text-sm leading-7 text-[color:var(--se-muted)] opacity-80">
                                    Une sélection raffinée pensée pour sublimer votre style et votre expérience.
                                </p>
                            @endif
                        </div>

                        <div class="mt-6 pt-5 border-t border-[color:var(--se-border)] flex items-end justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-[11px] uppercase tracking-[0.22em] text-[color:var(--se-muted)] font-semibold">
                                    Prix
                                </p>
                                <p class="mt-1 text-xl lg:text-2xl font-bold text-[color:var(--se-orange-deep)] leading-none">
                                    {{ number_format($item->prix, 0, ',', ' ') }}
                                    <span class="text-xs font-semibold text-[color:var(--se-muted)]">FCFA</span>
                                </p>
                            </div>

                            @if($isService)
                                <a href="{{ $detailRoute }}" class="se-btn-primary-sm shrink-0">
                                    Réserver
                                </a>
                            @else
                                <div class="flex items-center gap-2 shrink-0">
                                    <a href="{{ $detailRoute }}" class="se-icon-button" title="Voir le produit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0c-1.7 4-5 6-9 6s-7.3-2-9-6c1.7-4 5-6 9-6s7.3 2 9 6z"/>
                                        </svg>
                                    </a>

                                    <form action="{{ route('panier.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id_produit" value="{{ $item->id }}">
                                        <input type="hidden" name="quantite" value="1">

                                        <button type="submit" class="se-icon-button-primary" title="Ajouter au panier">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full">
                    <div class="rounded-[2rem] border border-dashed border-[color:var(--se-border-strong)] bg-[color:rgba(255,255,255,0.72)] px-6 py-16 text-center shadow-sm">
                        <div class="mx-auto w-16 h-16 rounded-full bg-[color:var(--se-cream)] text-[color:var(--se-orange)] flex items-center justify-center mb-5">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0a7 7 0 0114 0z"/>
                            </svg>
                        </div>

                        <h3 class="font-serif text-2xl sm:text-3xl text-[color:var(--se-text)] font-semibold">
                            Aucune pépite trouvée
                        </h3>
                        <p class="mt-3 text-[15px] leading-8 text-[color:var(--se-muted)] max-w-2xl mx-auto">
                            Aucun résultat ne correspond actuellement à votre recherche. Essayez une autre catégorie ou réinitialisez les filtres pour découvrir toute la collection.
                        </p>

                        <div class="mt-6">
                            <a href="{{ route('boutique.index') }}" class="se-btn-primary">
                                Voir toute la boutique
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Pagination --}}
    @if(method_exists($produits, 'links'))
        <section class="pt-2">
            <div class="rounded-[1.75rem] border border-[color:var(--se-border)] bg-white px-4 py-5 sm:px-6 shadow-[0_14px_35px_rgba(74,44,24,0.05)]">
                {{ $produits->withQueryString()->links() }}
            </div>
        </section>
    @endif
</div>

<style>
    .se-kicker{
        font-size:.74rem;
        line-height:1;
        font-weight:700;
        letter-spacing:.24em;
        text-transform:uppercase;
        color:var(--se-orange);
    }

    .se-mini-stat{
        border:1px solid var(--se-border);
        background:rgba(255,255,255,.75);
        backdrop-filter:blur(10px);
        border-radius:1.25rem;
        padding:.95rem 1rem;
        box-shadow:0 10px 24px rgba(74,44,24,.05);
    }

    .se-mini-stat-label{
        font-size:.70rem;
        text-transform:uppercase;
        letter-spacing:.18em;
        color:var(--se-muted);
        font-weight:700;
    }

    .se-mini-stat-value{
        margin-top:.45rem;
        font-size:1.05rem;
        font-weight:700;
        color:var(--se-text);
    }

    .se-filter-input{
        width:100%;
        height:56px;
        border-radius:1.1rem;
        border:1px solid var(--se-border);
        background:#fff;
        color:var(--se-text);
        padding:0 1rem;
        outline:none;
        transition:all .22s ease;
        box-shadow:0 6px 18px rgba(74,44,24,.04);
    }

    .se-filter-input:focus{
        border-color:var(--se-orange);
        box-shadow:0 0 0 4px rgba(201,111,45,.10);
    }

    .se-active-filter{
        display:inline-flex;
        align-items:center;
        min-height:2.4rem;
        padding:0 .95rem;
        border-radius:9999px;
        background:rgba(201,111,45,.09);
        border:1px solid rgba(201,111,45,.14);
        color:var(--se-orange-deep);
        font-size:.88rem;
        font-weight:600;
    }

    .se-product-card{
        overflow:hidden;
        border-radius:1.8rem;
        border:1px solid var(--se-border);
        background:rgba(255,255,255,.96);
        box-shadow:0 16px 40px rgba(74,44,24,.06);
        transition:all .28s ease;
    }

    .se-product-card:hover{
        transform:translateY(-6px);
        box-shadow:0 24px 56px rgba(74,44,24,.11);
        border-color:#dfc1a5;
    }

    .se-badge{
        display:inline-flex;
        align-items:center;
        min-height:2rem;
        padding:0 .85rem;
        border-radius:9999px;
        font-size:.68rem;
        font-weight:800;
        text-transform:uppercase;
        letter-spacing:.16em;
        backdrop-filter:blur(10px);
        box-shadow:0 10px 20px rgba(0,0,0,.10);
    }

    .se-badge-product{
        background:rgba(255,255,255,.92);
        color:var(--se-text);
    }

    .se-badge-service{
        background:linear-gradient(135deg,var(--se-orange),var(--se-orange-deep));
        color:white;
    }

    .se-floating-chip{
        display:inline-flex;
        align-items:center;
        min-height:2rem;
        padding:0 .8rem;
        border-radius:9999px;
        background:rgba(255,255,255,.18);
        color:white;
        border:1px solid rgba(255,255,255,.22);
        backdrop-filter:blur(10px);
        font-size:.72rem;
        font-weight:700;
    }

    .se-btn-primary,
    .se-btn-primary-sm,
    .se-btn-secondary{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        border-radius:9999px;
        font-weight:700;
        transition:all .24s ease;
    }

    .se-btn-primary{
        padding:0 1.35rem;
        background:linear-gradient(135deg,var(--se-orange),var(--se-orange-deep));
        color:white;
        box-shadow:0 14px 30px rgba(201,111,45,.20);
    }

    .se-btn-primary:hover{
        transform:translateY(-1px);
        box-shadow:0 18px 34px rgba(201,111,45,.26);
    }

    .se-btn-primary-sm{
        min-height:2.9rem;
        padding:0 1rem;
        background:linear-gradient(135deg,var(--se-orange),var(--se-orange-deep));
        color:white;
        font-size:.88rem;
        box-shadow:0 12px 24px rgba(201,111,45,.18);
    }

    .se-btn-primary-sm:hover{
        transform:translateY(-1px);
    }

    .se-btn-secondary{
        padding:0 1.15rem;
        border:1px solid var(--se-border-strong);
        background:white;
        color:var(--se-text);
    }

    .se-btn-secondary:hover{
        border-color:var(--se-orange);
        color:var(--se-orange);
        background:var(--se-cream);
    }

    .se-icon-button,
    .se-icon-button-primary{
        width:2.9rem;
        height:2.9rem;
        border-radius:1rem;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        transition:all .22s ease;
    }

    .se-icon-button{
        border:1px solid var(--se-border);
        background:white;
        color:var(--se-text-soft);
    }

    .se-icon-button:hover{
        background:var(--se-cream);
        color:var(--se-orange);
        border-color:var(--se-orange);
    }

    .se-icon-button-primary{
        background:linear-gradient(135deg,var(--se-orange),var(--se-orange-deep));
        color:white;
        box-shadow:0 12px 24px rgba(201,111,45,.18);
    }

    .se-icon-button-primary:hover{
        transform:translateY(-1px);
        box-shadow:0 16px 28px rgba(201,111,45,.24);
    }

    .line-clamp-1{
        display:-webkit-box;
        -webkit-line-clamp:1;
        -webkit-box-orient:vertical;
        overflow:hidden;
    }

    .line-clamp-2{
        display:-webkit-box;
        -webkit-line-clamp:2;
        -webkit-box-orient:vertical;
        overflow:hidden;
    }
</style>
@endsection
