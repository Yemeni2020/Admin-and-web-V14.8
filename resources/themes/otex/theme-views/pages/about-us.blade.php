<x-layouts.app title="{{ translate('about_Us').' | '.($web_config['name']->value ?? 'Store') }}">
    <section class="relative isolate overflow-hidden bg-slate-900 text-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(59,130,246,0.4),_transparent_55%)]"></div>
        <div class="container mx-auto px-4 py-20 relative z-10">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center">
                <div class="lg:w-7/12 space-y-6">
                    <p class="text-sm uppercase tracking-[0.4em] text-slate-400">{{ translate('our_story') }}</p>
                    <h1 class="text-4xl lg:text-5xl font-bold leading-tight text-white">{{ translate('about_our_company') }}</h1>
                    <p class="text-lg text-slate-200 max-w-3xl">
                        {{ translate('about_heading_description') ?? translate('about_description_placeholder') }}
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('contacts') }}" class="rounded-full bg-white px-6 py-3 text-sm font-semibold uppercase tracking-[0.3em] text-slate-900 transition hover:bg-blue-100">
                            {{ translate('contact_us') }}
                        </a>
                        <a href="{{ route('products') }}" class="rounded-full border border-white/50 px-6 py-3 text-sm font-semibold uppercase tracking-[0.3em] text-white transition hover:border-white hover:text-blue-200">
                            {{ translate('browse_products') }}
                        </a>
                    </div>
                </div>
                <div class="lg:w-5/12">
                    <div class="rounded-3xl border border-white/20 bg-white/5 p-6 backdrop-blur-lg">
                        <div class="text-sm uppercase text-slate-300">{{ translate('trusted_by_customers') }}</div>
                        <div class="mt-4 space-y-4 text-slate-50">
                            <p class="text-4xl font-bold">4.9+</p>
                            <p class="text-sm text-slate-400">{{ translate('average_rating') }}</p>
                        </div>
                        <div class="mt-6 flex justify-between text-center">
                            @foreach ([
                                ['label' => translate('countries'), 'value' => '15+'],
                                ['label' => translate('products'), 'value' => '6K+'],
                                ['label' => translate('orders'), 'value' => '120K+'],
                            ] as $stat)
                                <div>
                                    <p class="text-2xl font-bold">{{ $stat['value'] }}</p>
                                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ $stat['label'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16">
        <div class="container mx-auto px-4 space-y-10">
            <div class="grid lg:grid-cols-3 gap-6">
                @foreach ([
                    ['title' => translate('our_mission'), 'body' => translate('mission_description') ?? translate('our_mission_default')],
                    ['title' => translate('our_vision'), 'body' => translate('vision_description') ?? translate('our_vision_default')],
                    ['title' => translate('our_values'), 'body' => translate('values_description') ?? translate('our_values_default')],
                ] as $item)
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-900">{{ $item['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $item['body'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">
                <div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr] items-center">
                    <div class="space-y-4 text-slate-800">
                        <div class="text-sm uppercase tracking-[0.4em] text-slate-400">{{ translate('why_choose_us') }}</div>
                        <p class="text-2xl font-semibold">{{ translate('built_for_modern_shops') }}</p>
                        <p class="text-sm leading-relaxed">
                            {!! $aboutUs ?? translate('company_description_placeholder') !!}
                        </p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ([
                                ['icon' => 'local_shipping', 'label' => translate('fast_delivery')],
                                ['icon' => 'shield', 'label' => translate('secure_payment')],
                                ['icon' => 'support_agent', 'label' => translate('24_7_support')],
                                ['icon' => 'badge', 'label' => translate('verified_sellers')],
                            ] as $feature)
                                <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                                    <span class="material-icons text-blue-600">{{ $feature['icon'] }}</span>
                                    <span class="text-sm font-semibold text-slate-700">{{ $feature['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="rounded-3xl border border-dashed border-blue-200 bg-gradient-to-br from-blue-500 to-slate-900 p-6 text-white shadow-2xl">
                        <div class="text-sm uppercase tracking-[0.4em] text-blue-100">{{ translate('get_started') }}</div>
                        <p class="text-3xl font-bold mt-3">{{ translate('open_your_store') }}</p>
                        <p class="mt-4 text-sm leading-relaxed text-blue-100">{{ translate('about_cta_description') ?? translate('launch_your_business_today') }}</p>
                        <div class="mt-6 flex gap-3">
                            <a href="{{ route('contact') }}"
                               class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-semibold uppercase tracking-[0.3em] text-slate-900">
                                {{ translate('talk_to_us') }}
                                <span class="material-icons text-base">chevron_right</span>
                            </a>
                            <a href="{{ route('products') }}"
                               class="inline-flex items-center gap-2 rounded-full border border-white/60 px-5 py-3 text-sm font-semibold uppercase tracking-[0.3em] text-white">
                                {{ translate('explore_catalog') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-slot name="scripts">
        @push('scripts')
            <script>
                'use strict';
                document.querySelectorAll('.material-icons').forEach((icon) => icon.setAttribute('aria-hidden', 'true'));
            </script>
        @endpush
    </x-slot>
</x-layouts.app>
