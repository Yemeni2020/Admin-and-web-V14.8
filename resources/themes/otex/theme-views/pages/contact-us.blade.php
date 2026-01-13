<x-layouts.app title="{{ translate('contact_us').' | '.($web_config['name']->value ?? 'Store') }}">
    <section class="bg-gradient-to-b from-slate-900/90 via-slate-900 to-slate-50 text-white">
        <div class="container mx-auto px-4 py-16">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <div class="space-y-6">
                    <p class="text-sm uppercase tracking-[0.4em] text-slate-300">{{ translate('support') }}</p>
                    <h1 class="text-4xl md:text-5xl font-bold leading-tight">
                        {{ translate('we_are_here_for_you') }}
                    </h1>
                    <p class="text-lg text-slate-200 max-w-2xl">
                        {{ translate('contact_description') ?? translate('reach_out_anytime') }}
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('home') }}"
                           class="inline-flex items-center gap-2 rounded-full border border-white/40 px-5 py-2 text-sm font-semibold transition hover:bg-white hover:text-slate-900">
                            <span class="material-icons text-base">arrow_back_ios</span>
                            {{ translate('back_to_store') }}
                        </a>
                        <a href="mailto:{{ getWebConfig(name: 'company_email') ?? 'info@example.com' }}"
                           class="inline-flex items-center gap-2 rounded-full bg-white text-slate-900 px-5 py-2 text-sm font-semibold shadow">
                            <span class="material-icons text-base">mail</span>
                            {{ translate('mail_us') }}
                        </a>
                    </div>
                </div>
                <div class="relative">
                    <div class="aspect-[3/2] w-full rounded-3xl bg-gradient-to-br from-blue-500 to-slate-900/70 shadow-2xl overflow-hidden">
                        <img src="{{ theme_asset(path: 'assets/img/media/contact-us-modern.png') }}"
                             alt="Contact illustration" class="object-cover w-full h-full opacity-90">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-16">
        <div class="container mx-auto px-4 space-y-12">
            <div class="grid md:grid-cols-3 gap-6">
                @foreach ([
                    ['title' => translate('call_us'), 'value' => $web_config['phone']->value ?? '', 'icon' => 'call'],
                    ['title' => translate('mail_us'), 'value' => getWebConfig(name: 'company_email'), 'icon' => 'mail'],
                    ['title' => translate('visit_us'), 'value' => getWebConfig(name: 'shop_address'), 'icon' => 'location_on'],
                ] as $card)
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-3 text-sm uppercase tracking-[0.4em] text-slate-400">
                            <span class="material-icons text-blue-600">{{ $card['icon'] }}</span>
                            {{ $card['title'] }}
                        </div>
                        <p class="mt-3 text-lg text-slate-900 font-semibold">{{ $card['value'] ?? translate('not_available') }}</p>
                    </div>
                @endforeach
            </div>

            <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] items-start">
                <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-xl">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6">{{ translate('send_a_message') }}</h2>
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6" id="otex-contact-form">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-4">
                            <label class="block">
                                <span class="text-sm font-semibold text-slate-600">{{ translate('name') }}</span>
                                <input type="text" name="name" value="{{ old('name') }}"
                                       class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:ring-2 focus:ring-blue-500"
                                       placeholder="{{ translate('full_name') }}">
                            </label>
                            <label class="block">
                                <span class="text-sm font-semibold text-slate-600">{{ translate('email_address') }}</span>
                                <input type="email" name="email" value="{{ old('email') }}"
                                       class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:ring-2 focus:ring-blue-500"
                                       placeholder="{{ translate('email_address') }}">
                            </label>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <label class="block">
                                <span class="text-sm font-semibold text-slate-600">{{ translate('contact_number') }}</span>
                                <input type="text" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:ring-2 focus:ring-blue-500"
                                       placeholder="{{ translate('contact_number') }}" name="mobile_number" value="{{ old('mobile_number') }}">
                            </label>
                            <label class="block">
                                <span class="text-sm font-semibold text-slate-600">{{ translate('subject') }}</span>
                                <input type="text" name="subject" value="{{ old('subject') }}"
                                       class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:ring-2 focus:ring-blue-500"
                                       placeholder="{{ translate('short_title') }}">
                            </label>
                        </div>
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-600">{{ translate('message') }}</span>
                            <textarea name="message" rows="5"
                                      class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:ring-2 focus:ring-blue-500"
                                      placeholder="{{ translate('type_your_message_here') }}">{{ old('message') }}</textarea>
                        </label>
                        <div class="flex justify-end">
                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold uppercase tracking-[0.3em] text-white transition hover:bg-blue-500 active:scale-95">
                                {{ translate('submit') }}
                                <span class="material-icons text-base ml-2">send</span>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="space-y-6">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-900">{{ translate('opening_hours') }}</h3>
                        <p class="text-sm text-slate-600 mt-3">{{ translate('open_every_day') ?? translate('contact_hours') }}</p>
                        <ul class="mt-4 space-y-3 text-sm text-slate-700">
                            <li>{{ translate('weekdays') }}: 9 AM – 8 PM</li>
                            <li>{{ translate('weekend') }}: 10 AM – 5 PM</li>
                        </ul>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-900">{{ translate('stay_connected') }}</h3>
                        <p class="text-sm text-slate-600 mt-3">{{ translate('follow_us') }}</p>
                        <div class="mt-4 flex flex-wrap gap-3">
                            @foreach (['facebook', 'instagram', 'twitter', 'linkedin'] as $network)
                                <a href="#" class="flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 text-slate-600 transition hover:border-blue-500 hover:text-blue-600">
                                    <span class="material-icons text-base">{{ $network === 'twitter' ? 'bird' : 'share' }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-slot name="scripts">
        @if (isset($recaptcha) && $recaptcha['status'] == 1)
            <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
            <script>
                'use strict';
                var onloadCallback = function () {
                    grecaptcha.render('recaptcha_element_otex', {
                        'sitekey': '{{ getWebConfig(name: 'recaptcha')['site_key'] }}'
                    });
                };
                document.getElementById('otex-contact-form')?.addEventListener('submit', function (e) {
                    const response = grecaptcha.getResponse();
                    if (response.length === 0) {
                        e.preventDefault();
                        window.toastr?.error("{{ translate('please_check_the_recaptcha') }}");
                    }
                });
            </script>
        @endif
    </x-slot>
</x-layouts.app>
