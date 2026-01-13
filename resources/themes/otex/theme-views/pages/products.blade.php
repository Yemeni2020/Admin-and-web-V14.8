<x-layouts.app title="{{ translate('products').' | '.($web_config['name']->value ?? 'Store') }}">
    <section class="bg-gradient-to-b from-slate-900 to-slate-50 py-20">
        <div class="container mx-auto px-4 space-y-10">
            <div class="max-w-4xl space-y-4 text-center mx-auto">
                <p class="text-sm uppercase tracking-[0.4em] text-slate-400">{{ translate('curated_collections') }}</p>
                <h1 class="text-4xl font-extrabold text-white">{{ translate('discover_our_products') }}</h1>
                <p class="text-lg text-slate-100">
                    {{ translate('products_page_description') ?? translate('products_page_description_default') }}
                </p>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['title' => translate('electronics'), 'desc' => translate('products_highlight_electronics')],
                    ['title' => translate('home_and_garden'), 'desc' => translate('products_highlight_home')],
                    ['title' => translate('fashion'), 'desc' => translate('products_highlight_fashion')],
                ] as $item)
                    <div class="rounded-3xl border border-white/20 bg-white/5 p-6 text-white shadow-lg backdrop-blur-xl">
                        <p class="text-xs uppercase tracking-[0.3em] text-blue-200">{{ $item['title'] }}</p>
                        <p class="mt-4 text-sm text-slate-200">{{ $item['desc'] }}</p>
                        <a href="{{ route('products', ['data_from' => 'all']) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white">
                            {{ translate('shop_now') }}
                            <span class="material-icons text-base">chevron_right</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-10 lg:grid-cols-[2fr_1fr]">
                <div class="space-y-6">
                    <div class="rounded-3xl border border-slate-200 p-6 shadow-sm">
                        <h2 class="text-2xl font-bold text-slate-900">{{ translate('featured_products') }}</h2>
                        <p class="text-sm text-slate-600">{{ translate('featured_products_description') ?? translate('products_page_featured_title') }}</p>
                        <div class="mt-6 grid gap-6 md:grid-cols-2">
                            @for ($i = 0; $i < 4; $i++)
                                <div class="rounded-2xl border border-slate-100 p-4">
                                    <div class="aspect-square overflow-hidden rounded-2xl bg-slate-100">
                                        <img src="{{ theme_asset('assets/img/placeholder/product-placeholder.png') }}"
                                             alt="Product placeholder" class="h-full w-full object-cover">
                                    </div>
                                    <div class="mt-4">
                                        <h3 class="text-lg font-semibold text-slate-900">{{ translate('product_name_sample') }}</h3>
                                        <p class="text-sm text-slate-500">{{ translate('product_short_excerpt') }}</p>
                                        <div class="mt-3 flex items-center justify-between text-sm font-semibold text-blue-600">
                                            <span>{{ translate('from') }} ${{ number_format(49 + $i * 10, 2) }}</span>
                                            <a href="{{ route('products') }}">{{ translate('view_all') }}</a>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-slate-900 p-6 shadow-lg text-white">
                    <h3 class="text-xl font-semibold">{{ translate('join_our_family') }}</h3>
                    <p class="text-sm text-slate-300 mt-3">{{ translate('products_page_new_supplier') }}</p>
                    <ul class="mt-6 space-y-4 text-sm text-slate-200">
                        <li class="flex items-start gap-3">
                            <span class="material-icons text-base text-blue-300">check_circle</span>
                            {{ translate('products_page_benefit_fast_shipping') }}
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="material-icons text-base text-blue-300">check_circle</span>
                            {{ translate('products_page_benefit_support') }}
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="material-icons text-base text-blue-300">check_circle</span>
                            {{ translate('products_page_benefit_quality') }}
                        </li>
                    </ul>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-semibold uppercase tracking-[0.3em] text-slate-900">
                        {{ translate('get_started') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <x-slot name="scripts">
        <script>
            'use strict';
            document.querySelectorAll('.material-icons').forEach(icon => icon.setAttribute('aria-hidden', 'true'));
        </script>
    </x-slot>
</x-layouts.app>
