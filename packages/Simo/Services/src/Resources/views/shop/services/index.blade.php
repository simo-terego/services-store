@php
    $business = \Simo\Services\Support\PhoneHelper::businessConfig();

    // Collections "sur mesure" — MDF + salons first (2026-12-23 redesign,
    // inspired by decorat.ma module structure, Squidlux design kept).
    // Prices are catalogue starting prices from ServicesSeeder, in lang files.
    $collections = [
        ['slug' => 'habillage-mural-mdf', 'image' => 'mdf.jpg', 'key' => '1'],
        ['slug' => 'meuble-tv-sur-mesure', 'image' => 'salon.jpg', 'key' => '2'],
        ['slug' => 'dressing-sur-mesure', 'image' => 'design.jpg', 'key' => '3'],
        ['slug' => 'placard-sur-mesure', 'image' => 'hero.jpg', 'key' => '4'],
        ['slug' => 'pack-salon-essentiel', 'image' => 'salon.jpg', 'key' => '5'],
        ['slug' => 'bibliotheque-sur-mesure', 'image' => 'mdf.jpg', 'key' => '6'],
    ];

    $realisations = [
        ['image' => 'mdf.jpg', 'key' => '1'],
        ['image' => 'salon.jpg', 'key' => '2'],
        ['image' => 'design.jpg', 'key' => '3'],
        ['image' => 'hero.jpg', 'key' => '4'],
    ];
@endphp

@push('meta')
    <meta name="title" content="@lang('simo-services::app.shop.seo.hub.title')" />
    <meta name="description" content="@lang('simo-services::app.shop.seo.hub.description')" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $business['name'] }}" />
    <meta property="og:title" content="@lang('simo-services::app.shop.seo.hub.title')" />
    <meta property="og:description" content="@lang('simo-services::app.shop.seo.hub.description')" />
    <meta property="og:image" content="{{ asset('vendor/simo-services/images/hero.jpg') }}" />
    <link rel="alternate" hreflang="fr" href="{{ route('shop.home.index') }}?locale=fr" />
    <link rel="alternate" hreflang="ar" href="{{ route('shop.home.index') }}?locale=ar" />
    <link rel="alternate" hreflang="en" href="{{ route('shop.home.index') }}?locale=en" />
@endPush

<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.seo.hub.title')
    </x-slot>

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => $business['name'],
            'description' => trans('simo-services::app.shop.seo.hub.description'),
            'telephone' => '+'.ltrim($business['whatsapp'] ?: $business['phone'], '+'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $business['address'],
                'addressLocality' => 'Casablanca',
                'addressCountry' => 'MA',
            ],
            'areaServed' => $cities->map(fn ($city) => $city->nameFor())->all(),
            'priceRange' => '50 DH - 24,900 DH',
            'currenciesAccepted' => 'MAD',
            'paymentAccepted' => 'Cash',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>

    <div class="simo-home mx-auto max-w-7xl px-4 py-6 md:py-10">
        {{-- Hero sur mesure : MDF + salons first --}}
        <section class="simo-hero">
            <img src="{{ asset('vendor/simo-services/images/hero.jpg') }}" alt="@lang('simo-services::app.shop.hub.home-hero-title')" />

            <div class="simo-hero-shade"></div>

            <div class="simo-hero-body">
                <span class="simo-hero-badge">@lang('simo-services::app.shop.hub.home-hero-badge')</span>

                <h1>@lang('simo-services::app.shop.hub.home-hero-title')</h1>

                <p class="simo-hero-sub">@lang('simo-services::app.shop.hub.home-hero-subtitle')</p>

                <div class="simo-hero-ctas">
                    @if ($business['whatsapp'] !== '')
                        <a href="https://wa.me/{{ $business['whatsapp'] }}" target="_blank" rel="noopener" class="simo-btn simo-btn-wa">
                            @lang('simo-services::app.shop.hub.home-hero-cta-whatsapp')
                        </a>
                    @endif

                    <a href="{{ route('simo.reservations.create') }}" class="simo-btn simo-btn-amber">
                        @lang('simo-services::app.shop.hub.cta')
                    </a>

                    <a href="{{ route('simo.estimator.index') }}" class="simo-btn simo-btn-ghost">
                        @lang('simo-services::app.shop.nav.estimator')
                    </a>
                </div>

                <p class="simo-hero-note">
                    @lang('simo-services::app.shop.common.devis-24h') · @lang('simo-services::app.shop.common.no-payment')
                </p>
            </div>
        </section>

        <div class="simo-badges">
            @foreach ([1, 2, 3, 4] as $badge)
                <div class="simo-badge">@lang('simo-services::app.shop.hub.home-badge-'.$badge)</div>
            @endforeach
        </div>

        {{-- Collections : ce que nous fabriquons --}}
        <section class="simo-section" id="collections">
            <p class="simo-eyebrow">@lang('simo-services::app.shop.hub.home-collections-eyebrow')</p>

            <h2 class="simo-h2">@lang('simo-services::app.shop.hub.home-collections-title')</h2>

            <p class="simo-lead">@lang('simo-services::app.shop.hub.home-collections-subtitle')</p>

            <div class="simo-collections">
                @foreach ($collections as $collection)
                    <a href="{{ route('simo.services.show', ['slug' => $collection['slug']]) }}" class="simo-collection">
                        <img src="{{ asset('vendor/simo-services/images/'.$collection['image']) }}" alt="@lang('simo-services::app.shop.hub.home-col-'.$collection['key'].'-title')" loading="lazy" />

                        <div class="simo-collection-body">
                            <h3>@lang('simo-services::app.shop.hub.home-col-'.$collection['key'].'-title')</h3>

                            <p>@lang('simo-services::app.shop.hub.home-col-'.$collection['key'].'-desc')</p>

                            <span class="simo-collection-price">@lang('simo-services::app.shop.hub.home-col-'.$collection['key'].'-price')</span>

                            <span class="simo-collection-cta">@lang('simo-services::app.shop.hub.home-collections-cta') ←</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <p class="simo-price-note">@lang('simo-services::app.shop.hub.home-price-note')</p>
        </section>

        {{-- Notre approche --}}
        <section class="simo-section">
            <p class="simo-eyebrow">@lang('simo-services::app.shop.hub.home-approach-eyebrow')</p>

            <h2 class="simo-h2">@lang('simo-services::app.shop.hub.home-approach-title')</h2>

            <div class="simo-steps">
                @foreach ([1, 2, 3] as $step)
                    <div class="simo-step">
                        <p class="simo-step-num">0{{ $step }}</p>

                        <h3>@lang('simo-services::app.shop.hub.home-approach-'.$step.'-title')</h3>

                        <p>@lang('simo-services::app.shop.hub.home-approach-'.$step.'-text')</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Pièce d'exception : pack salon confort --}}
        <section class="simo-section">
            <div class="simo-spotlight">
                <img src="{{ asset('vendor/simo-services/images/salon.jpg') }}" alt="@lang('simo-services::app.shop.hub.home-spotlight-title')" loading="lazy" />

                <div class="simo-spotlight-body">
                    <p class="simo-eyebrow">@lang('simo-services::app.shop.hub.home-spotlight-eyebrow')</p>

                    <h2 class="simo-h2">@lang('simo-services::app.shop.hub.home-spotlight-title')</h2>

                    <p class="simo-lead">@lang('simo-services::app.shop.hub.home-spotlight-text')</p>

                    <p class="simo-spotlight-price">@lang('simo-services::app.shop.hub.home-spotlight-price')</p>

                    <div class="simo-spotlight-ctas">
                        <a href="{{ route('simo.reservations.create', ['service' => 'pack-salon-confort']) }}" class="simo-btn simo-btn-amber">
                            @lang('simo-services::app.shop.hub.home-spotlight-cta')
                        </a>

                        <a href="{{ route('simo.services.pillar.salon') }}" class="simo-btn simo-btn-navy">
                            @lang('simo-services::app.shop.hub.home-collections-cta')
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Réalisations --}}
        <section class="simo-section">
            <div class="simo-section-head">
                <div>
                    <p class="simo-eyebrow">@lang('simo-services::app.shop.hub.home-realisations-eyebrow')</p>

                    <h2 class="simo-h2">@lang('simo-services::app.shop.hub.home-realisations-title')</h2>
                </div>

                <a href="{{ route('simo.pages.realisations') }}" class="simo-head-link">
                    @lang('simo-services::app.shop.hub.home-realisations-cta')
                </a>
            </div>

            <div class="simo-gallery">
                @foreach ($realisations as $realisation)
                    <figure class="simo-gallery-item">
                        <img src="{{ asset('vendor/simo-services/images/'.$realisation['image']) }}" alt="@lang('simo-services::app.shop.hub.home-real-'.$realisation['key'])" loading="lazy" />

                        <figcaption>@lang('simo-services::app.shop.hub.home-real-'.$realisation['key'])</figcaption>
                    </figure>
                @endforeach
            </div>
        </section>

        {{-- Services : MDF + salon first, then électricité / clim --}}
        <section class="simo-section">
            <p class="simo-eyebrow">@lang('simo-services::app.shop.hub.home-services-eyebrow')</p>

            <h2 class="simo-h2">@lang('simo-services::app.shop.hub.home-services-title')</h2>

            <p class="simo-lead">@lang('simo-services::app.shop.hub.home-services-subtitle')</p>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['mdf', 'salon', 'electricite', 'climatisation'] as $category)
                    @include('simo-services::shop.partials.pillar-card', ['category' => $category, 'services' => $pillars[$category]])
                @endforeach
            </div>
        </section>

        {{-- Flagship design (existing) --}}
        <section class="mt-10 overflow-hidden rounded-2xl border border-amber-200 bg-amber-50 dark:border-amber-800 dark:bg-amber-950/40 md:mt-14">
            <div class="grid md:grid-cols-2">
                <img src="{{ asset('vendor/simo-services/images/design.jpg') }}" alt="@lang('simo-services::app.shop.hub.design')" class="simo-hero-img w-full object-cover" loading="lazy" />

                <div class="p-6 md:p-10">
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                        @lang('simo-services::app.shop.hub.design')
                    </p>

                    <h2 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white md:text-3xl">
                        @lang('simo-services::app.shop.hub.flagship-title')
                    </h2>

                    <p class="mt-3 text-base text-gray-700 dark:text-gray-300">
                        @lang('simo-services::app.shop.hub.flagship-subtitle')
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a
                            href="{{ route('simo.services.pillar.design') }}"
                            class="rounded-lg bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-white dark:text-gray-900"
                        >
                            @lang('simo-services::app.shop.hub.flagship-cta')
                        </a>

                        <a
                            href="{{ route('simo.reservations.create', ['service' => 'conception-maison-complete']) }}"
                            class="rounded-lg bg-white px-5 py-3 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 hover:bg-gray-100 dark:bg-gray-800 dark:text-white dark:ring-gray-600"
                        >
                            @lang('simo-services::app.shop.hub.cta')
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Catalogues PDF (existing) --}}
        <section class="simo-section" id="catalogues">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                        @lang('simo-services::app.shop.hub.catalogues-title')
                    </h2>

                    <p class="mt-2 max-w-2xl text-sm text-gray-600 dark:text-gray-300">
                        @lang('simo-services::app.shop.hub.catalogues-subtitle')
                    </p>
                </div>

                <a href="{{ route('simo.catalogues.index') }}" class="text-sm font-medium text-gray-900 underline dark:text-white">
                    @lang('simo-services::app.shop.hub.catalogues-cta')
                </a>
            </div>

            <div class="simo-catalogue-strip mt-6 flex gap-4 overflow-x-auto pb-2 md:grid md:grid-cols-3 md:overflow-visible">
                @foreach ($catalogues as $catalogue)
                    <div class="simo-catalogue-item">
                        @include('simo-services::shop.partials.catalogue-card', ['catalogue' => $catalogue])
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Pourquoi Squidlux + trust stats --}}
        <section class="simo-section">
            <h2 class="simo-h2">@lang('simo-services::app.shop.hub.home-why-title')</h2>

            <div class="simo-steps simo-steps-4">
                @foreach ([1, 2, 3, 4] as $point)
                    <div class="simo-step">
                        <p class="simo-step-num">0{{ $point }}</p>

                        <h3>@lang('simo-services::app.shop.hub.home-why-'.$point.'-title')</h3>

                        <p>@lang('simo-services::app.shop.hub.home-why-'.$point.'-text')</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 grid grid-cols-3 gap-3">
                <div class="rounded-xl border border-gray-200 bg-white px-3 py-4 text-center dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $pillars->flatten()->count() }}</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.hub.trust-services')</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white px-3 py-4 text-center dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $cities->count() }}</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.hub.trust-cities')</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white px-3 py-4 text-center dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ collect($shopCategories)->sum('count') }}</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.hub.trust-products')</p>
                </div>
            </div>
        </section>

        {{-- Process : WhatsApp → conception → fabrication / pose --}}
        <section class="simo-section">
            <div class="simo-band">
                <p class="simo-eyebrow">@lang('simo-services::app.shop.hub.home-process-eyebrow')</p>

                <h2 class="simo-h2">@lang('simo-services::app.shop.hub.home-process-title')</h2>

                <div class="simo-steps">
                    @foreach ([1, 2, 3] as $step)
                        <div class="simo-step">
                            <p class="simo-step-num">0{{ $step }}</p>

                            <h3>@lang('simo-services::app.shop.hub.home-process-'.$step.'-title')</h3>

                            <p>@lang('simo-services::app.shop.hub.home-process-'.$step.'-text')</p>
                        </div>
                    @endforeach
                </div>

                <p class="mt-6">
                    <a href="{{ route('simo.pages.how-it-works') }}" class="simo-head-link" style="color:#fbbf24">
                        @lang('simo-services::app.shop.pages.how-it-works.title')
                    </a>
                </p>
            </div>
        </section>

        {{-- FAQ --}}
        <section class="simo-section">
            <h2 class="simo-h2">@lang('simo-services::app.shop.hub.home-faq-title')</h2>

            <div class="simo-faq">
                @foreach ([1, 2, 3] as $faq)
                    <details>
                        <summary>@lang('simo-services::app.shop.services.faq.q'.$faq)</summary>

                        <p>@lang('simo-services::app.shop.services.faq.a'.$faq)</p>
                    </details>
                @endforeach

                @foreach ([4, 5] as $faq)
                    <details>
                        <summary>@lang('simo-services::app.shop.hub.home-faq-q'.$faq)</summary>

                        <p>@lang('simo-services::app.shop.hub.home-faq-a'.$faq)</p>
                    </details>
                @endforeach
            </div>
        </section>
        @if (count($shopCategories))
            <section class="mt-12 md:mt-16">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.hub.shop-by-category')
                </h2>

                <div class="mt-6 flex gap-4 overflow-x-auto pb-2 md:grid md:grid-cols-4 md:overflow-visible lg:grid-cols-8">
                    @foreach ($shopCategories as $shopCategory)
                        <a href="{{ $shopCategory['url'] }}" class="group w-40 shrink-0 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800 md:w-auto">
                            @if ($shopCategory['image'])
                                <img src="{{ $shopCategory['image'] }}" alt="{{ $shopCategory['name'] }}" class="aspect-square w-full object-cover transition group-hover:scale-105" loading="lazy" />
                            @endif

                            <div class="p-3">
                                <p class="text-sm font-semibold leading-snug text-gray-900 dark:text-white">{{ $shopCategory['name'] }}</p>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-services::app.shop.hub.products-count', ['count' => $shopCategory['count']])</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="mt-12 md:mt-16">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.hub.boutique-title')
                </h2>

                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                    @lang('simo-services::app.shop.hub.boutique-subtitle')
                </p>
            </section>

            @foreach ($shopCategories as $shopCategory)
                <section class="mt-10 md:mt-12">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $shopCategory['name'] }}</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">@lang('simo-services::app.shop.hub.products-count', ['count' => $shopCategory['count']])</p>
                        </div>

                        <a href="{{ $shopCategory['url'] }}" class="text-sm font-medium text-gray-900 underline dark:text-white">
                            @lang('simo-services::app.shop.hub.category-view-all')
                        </a>
                    </div>

                    <v-shop-category-grid :category-id="{{ $shopCategory['id'] }}" :limit="4"></v-shop-category-grid>
                </section>
            @endforeach
        @endif

        @include('simo-services::shop.partials.inquiry-form')

        {{-- Services pro (smaller, later) --}}
        <section class="simo-section">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.group-pro-title')
            </h2>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['industrie', 'maintenance', 'piscines', 'puits'] as $category)
                    @include('simo-services::shop.partials.pillar-card', ['category' => $category, 'services' => $pillars[$category]])
                @endforeach
            </div>
        </section>

        <section class="simo-section">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                @lang('simo-services::app.shop.hub.cities-title')
            </h2>

            <div class="mt-6 flex flex-wrap gap-3">
                @foreach ($cities as $city)
                    <a
                        href="{{ route('simo.cities.show', ['slug' => $city->slug]) }}"
                        class="rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                    >
                        {{ $city->nameFor() }} · {{ $city->travelFeeLabel() }}
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Final WhatsApp CTA --}}
        <section class="simo-section">
            <div class="simo-band simo-final">
                <h2 class="simo-h2">@lang('simo-services::app.shop.hub.home-final-title')</h2>

                <p class="simo-lead">@lang('simo-services::app.shop.hub.home-final-text')</p>

                <div class="simo-final-ctas">
                    @if ($business['whatsapp'] !== '')
                        <a href="https://wa.me/{{ $business['whatsapp'] }}" target="_blank" rel="noopener" class="simo-btn simo-btn-wa">
                            @lang('simo-services::app.shop.hub.home-hero-cta-whatsapp')
                        </a>
                    @endif

                    <a href="{{ route('simo.reservations.create') }}" class="simo-btn simo-btn-amber">
                        @lang('simo-services::app.shop.hub.cta')
                    </a>
                </div>
            </div>
        </section>
    </div>

    @pushOnce('scripts')
        <script type="text/x-template" id="v-shop-category-grid-template">
            <div>
                <template v-if="isLoading">
                    <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
                        <x-shop::shimmer.products.cards.grid count="4" />
                    </div>
                </template>

                <template v-else-if="products.length">
                    <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
                        <x-shop::products.card ::mode="'grid'" v-for="product in products" />
                    </div>
                </template>
            </div>
        </script>

        <script type="module">
            app.component('v-shop-category-grid', {
                template: '#v-shop-category-grid-template',

                props: {
                    categoryId: {
                        type: Number,
                        required: true,
                    },

                    limit: {
                        type: Number,
                        default: 4,
                    },
                },

                data() {
                    return {
                        isLoading: true,

                        products: [],
                    };
                },

                mounted() {
                    this.getProducts();
                },

                methods: {
                    getProducts() {
                        this.$axios.get("{{ route('shop.api.products.index') }}", {
                            params: {
                                category_id: this.categoryId,
                            },
                        })
                            .then(response => {
                                this.isLoading = false;

                                this.products = (response.data.data ?? []).slice(0, this.limit);
                            })
                            .catch(() => {
                                this.isLoading = false;
                            });
                    },
                },
            });
        </script>
    @endPushOnce
</x-shop::layouts>
