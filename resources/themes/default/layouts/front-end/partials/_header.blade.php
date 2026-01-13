@php
    $announcement = getWebConfig(name: 'announcement');
@endphp

@if (isset($announcement) && $announcement['status']==1)
    <div class="text-center position-relative px-4 py-1" id="announcement"
         style="background-color: {{ $announcement['color'] }};color:{{$announcement['text_color']}}">
        <span>{{ $announcement['announcement'] }} </span>
        <span class="__close-announcement web-announcement-slideUp">X</span>
    </div>
@endif

@php
    $isActive = function ($patterns) {
        foreach ((array) $patterns as $pattern) {
            if (request()->routeIs($pattern) || request()->is(ltrim($pattern, '/'))) {
                return true;
            }
        }
        return false;
    };

    $linkClass = function (bool $active) {
        return 'modern-nav-link' . ($active ? ' is-active' : '');
    };

    $cart = \App\Utils\CartManager::get_cart();
    $cartCount = $cart ? $cart->count() : 0;

    $categories = \App\Utils\CategoryManager::getCategoriesWithCountingAndPriorityWiseSorting(dataLimit: 10);
    $categoryChunks = $categories->chunk(5);

    $brandList = getWebConfig(name: 'product_brand')
        ? \App\Utils\BrandManager::getActiveBrandWithCountingAndPriorityWiseSorting()->take(8)
        : collect();
@endphp

<div id="siteTopbar" class="bg-gradient-to-r from-slate-950 via-slate-900 to-slate-950 text-white/90">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-2 text-xs">
        <div class="flex items-center gap-3 text-white/90">
            <a class="flex items-center gap-2 transition hover:text-white" href="tel: {{ $web_config['phone']->value }}">
                <i class="fa fa-phone"></i>
                <span class="hidden sm:inline">{{ $web_config['phone']->value }}</span>
            </a>
            <span class="hidden lg:inline-flex rounded-full border border-white/20 px-2 py-0.5 text-[10px] uppercase tracking-[0.4em]">
                {{ translate('hotline') }}
            </span>
        </div>

        <div class="flex items-center gap-2 text-xs">
            @php
                $currency_model = getWebConfig(name: 'currency_model');
            @endphp
            @if($currency_model=='multi_currency')
                <div class="relative">
                    <button class="flex items-center gap-2 rounded-full border border-white/20 px-3 py-1 transition hover:border-white/40" type="button" id="currencyToggle" data-dropdown-trigger="currency">
                        {{ session('currency_code') }} {{ session('currency_symbol') }}
                        <span class="text-[10px]">▾</span>
                    </button>
                    <ul class="absolute right-0 z-10 mt-2 hidden w-40 rounded-2xl border border-slate-200 bg-white text-xs text-slate-700 shadow-lg" data-dropdown="currency">
                        @foreach (\App\Models\Currency::where('status', 1)->get() as $key => $currency)
                            <li class="cursor-pointer px-3 py-2 transition hover:bg-slate-100 get-currency-change-function" data-code="{{ $currency['code'] }}">
                                {{ $currency->name }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="relative">
                <button class="flex items-center gap-2 rounded-full border border-white/20 px-3 py-1 transition hover:border-white/40" type="button" id="languageToggle" data-dropdown-trigger="language">
                    @foreach(json_decode($language['value'],true) as $data)
                        @if($data['code'] == getDefaultLanguage())
                            <img src="{{ theme_asset(path: 'public/assets/front-end/img/flags/'.$data['code'].'.png') }}" alt="{{ $data['name'] }}" class="h-4 w-4 rounded-sm">
                            {{ $data['name'] }}
                        @endif
                    @endforeach
                    <span class="text-[10px]">▾</span>
                </button>
                <ul class="absolute right-0 z-10 mt-2 hidden w-40 rounded-2xl border border-slate-200 bg-white text-xs text-slate-700 shadow-lg" data-dropdown="language">
                    @foreach(json_decode($language['value'],true) as $key =>$data)
                        @if($data['status']==1)
                            <li class="flex items-center gap-2 px-3 py-2 transition hover:bg-slate-100 change-language" data-action="{{ route('change-language') }}" data-language-code="{{ $data['code'] }}">
                                <img src="{{ theme_asset(path: 'public/assets/front-end/img/flags/'.$data['code'].'.png') }}" alt="{{ $data['name'] }}" class="h-4 w-4 rounded-sm">
                                <span class="text-capitalize">{{ $data['name'] }}</span>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<header id="siteHeader" class="modern-site-header bg-white border-b border-slate-100">
    <div class="container mx-auto flex flex-wrap items-center justify-between px-4 py-4 max-w-7xl">
        <div class="modern-header-container flex flex-1 flex-wrap items-center gap-4">
            <button id="mobileMenuButton" class="modern-icon-btn d-lg-none" aria-label="Toggle navigation">
                <svg id="mobileMenuIconOpen" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round" class="w-6 h-6 text-slate-700">
                    <line x1="4" x2="20" y1="12" y2="12"></line>
                    <line x1="4" x2="20" y1="6" y2="6"></line>
                    <line x1="4" x2="20" y1="18" y2="18"></line>
                </svg>
                <svg id="mobileMenuIconClose" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round" class="w-6 h-6 text-slate-700 d-none">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

            <a href="{{ route('home') }}" class="modern-logo">
                <img src="{{ getStorageImages(path: $web_config['web_logo'], type: 'logo') }}"
                     alt="{{$web_config['name']->value}}" class="logo-mark">
                <img src="{{ getStorageImages(path: $web_config['web_logo'], type: 'logo') }}"
                     alt="{{$web_config['name']->value}}" class="logo-text d-none d-md-block">
            </a>

            <nav class="modern-nav d-none d-lg-flex lg:items-center lg:gap-6">
                @php $homeActive = $isActive(['home', '/']); @endphp
                <a href="{{ route('home') }}" class="{{ $linkClass($homeActive) }}">{{ translate('home') }}</a>

                @php $shopActive = $isActive(['products', 'products*']); @endphp
                <a href="{{ route('products') }}" class="{{ $linkClass($shopActive) }}">{{ translate('shop') }}</a>

                @php $categoriesActive = $isActive(['categories*']); @endphp
                <div class="modern-dropdown">
                    <button type="button" class="{{ $linkClass($categoriesActive) }} modern-dropdown-toggle" data-dropdown-target="desktop-categories-menu">
                        {{ translate('categories') }}
                        <span class="modern-dropdown-arrow"></span>
                    </button>
                    <div id="desktop-categories-menu" class="modern-dropdown-menu">
                        <div class="modern-dropdown-grid">
                            @foreach($categoryChunks as $chunk)
                                <ul class="modern-dropdown-list">
                                    @foreach($chunk as $category)
                                        <li>
                                            <a href="{{ route('products',['category_id'=> $category['id'],'data_from'=>'category','page'=>1]) }}">{{$category->name}}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endforeach
                        </div>
                        <div class="modern-dropdown-footer">
                            <a href="{{ route('categories') }}">{{ translate('view_more') }}</a>
                        </div>
                    </div>
                </div>

                @if($brandList->count() > 0)
                    @php $brandActive = $isActive(['brands*']); @endphp
                    <div class="modern-dropdown">
                        <button type="button" class="{{ $linkClass($brandActive) }} modern-dropdown-toggle" data-dropdown-target="desktop-brands-menu">
                            {{ translate('brand') }}
                            <span class="modern-dropdown-arrow"></span>
                        </button>
                        <div id="desktop-brands-menu" class="modern-dropdown-menu">
                            <ul class="modern-dropdown-list">
                                @foreach($brandList as $brand)
                                    <li>
                                        <a href="{{ route('products',['brand_id'=> $brand['id'],'data_from'=>'brand','page'=>1]) }}">{{$brand['name']}}</a>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="modern-dropdown-footer">
                                <a href="{{ route('brands') }}">{{ translate('view_more') }}</a>
                            </div>
                        </div>
                    </div>
                @endif

                @php $aboutActive = $isActive(['about-us']); @endphp
                <a href="{{ route('about-us') }}" class="{{ $linkClass($aboutActive) }}">{{ translate('about_us') }}</a>

                @php $contactActive = $isActive(['contacts']); @endphp
                <a href="{{ route('contacts') }}" class="{{ $linkClass($contactActive) }}">{{ translate('contact_Us') }}</a>

                @php
                    $businessMode = getWebConfig(name: 'business_mode');
                @endphp
                @if ($businessMode == 'multi')
                    @php $vendorActive = $isActive(['vendors']); @endphp
                    <a href="{{ route('vendors') }}" class="{{ $linkClass($vendorActive) }}">{{ translate('all_vendors') }}</a>
                @endif
            </nav>

            <div class="modern-search d-none d-md-flex md:flex-1">
                <form action="{{route('products')}}" type="submit" class="search_form w-100">
                    <div class="modern-search-field flex w-full items-center rounded-full border border-slate-200 bg-white px-3 py-1">
                        <input class="form-control modern-search-input search-bar-input flex-1 border-0 bg-transparent text-sm focus:ring-0" type="search"
                               autocomplete="off" data-given-value=""
                               placeholder="{{ translate('search_for_items') }}..."
                               name="name" value="{{ request('name') }}">
                        <button class="modern-search-btn" type="submit">
                            <i class="czi-search"></i>
                        </button>
                    </div>
                    <input name="data_from" value="search" hidden>
                    <input name="page" value="1" hidden>
                    <div class="card search-card mobile-search-card modern-search-results">
                        <div class="card-body">
                            <div class="search-result-box __h-400px overflow-x-hidden overflow-y-auto"></div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modern-actions flex items-center gap-3">
                <button id="mobileSearchButton" aria-label="Search" class="modern-icon-btn d-md-none">
                    <i class="czi-search"></i>
                </button>

                <a href="{{ route('wishlists') }}" class="modern-icon-btn modern-icon-badge rounded-full border border-slate-200 p-2 text-slate-600 transition hover:border-blue-500 hover:text-blue-600">
                    <i class="czi-heart"></i>
                    <span class="modern-badge">{{ session()->has('wish_list') ? count(session('wish_list')) : 0 }}</span>
                </a>

                <a href="{{ route('shop-cart') }}" class="modern-icon-btn modern-icon-badge inline-flex items-center gap-1 rounded-full bg-blue-600 px-4 py-2 text-white shadow-sm transition hover:bg-blue-700">
                    <i class="czi-cart"></i>
                    <span class="modern-badge">{{ $cartCount }}</span>
                </a>

                @if(auth('customer')->check())
                    <div class="modern-dropdown d-none d-lg-block">
                        <button type="button" class="modern-icon-btn modern-user-btn modern-dropdown-toggle" data-dropdown-target="desktop-user-menu">
                            <img src="{{ getStorageImages(path: auth('customer')->user()->image_full_url, type: 'avatar') }}"
                                 alt="{{ auth('customer')->user()->f_name }}" class="modern-user-avatar">
                            <span class="d-none d-xl-inline">{{ auth('customer')->user()->f_name }}</span>
                        </button>
                        <div id="desktop-user-menu" class="modern-dropdown-menu">
                            <div class="modern-dropdown-list">
                                <a href="{{ route('account-oder') }}">{{ translate('my_Order') }}</a>
                                <a href="{{ route('user-account') }}">{{ translate('my_Profile') }}</a>
                            </div>
                            <div class="modern-dropdown-footer">
                                <a href="{{ route('customer.auth.logout') }}">{{ translate('logout') }}</a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="d-none d-lg-flex align-items-center gap-2">
                        <a href="{{ route('customer.auth.login') }}" class="modern-link-btn">
                            {{ translate('sign_in') }}
                        </a>
                        <a href="{{ route('customer.auth.sign-up') }}" class="modern-primary-btn">
                            {{ translate('sign_up') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div id="mobileMenu" class="modern-mobile-menu">
            <div class="modern-mobile-links">
                <a href="{{ route('home') }}" class="modern-mobile-link {{ $isActive(['home', '/']) ? 'is-active' : '' }}">
                    {{ translate('home') }}
                </a>
                <a href="{{ route('products') }}" class="modern-mobile-link {{ $isActive(['products', 'products*']) ? 'is-active' : '' }}">
                    {{ translate('shop') }}
                </a>

                <div class="modern-mobile-dropdown">
                    <button class="modern-mobile-toggle" type="button">
                        {{ translate('categories') }}
                        <span class="modern-dropdown-arrow"></span>
                    </button>
                    <div class="modern-mobile-dropdown-content">
                        @foreach($categories as $category)
                            <a href="{{ route('products',['category_id'=> $category['id'],'data_from'=>'category','page'=>1]) }}" class="modern-mobile-sublink">
                                {{$category->name}}
                            </a>
                        @endforeach
                        <a href="{{ route('categories') }}" class="modern-mobile-sublink is-muted">
                            {{ translate('view_more') }}
                        </a>
                    </div>
                </div>

                @if($brandList->count() > 0)
                    <div class="modern-mobile-dropdown">
                        <button class="modern-mobile-toggle" type="button">
                            {{ translate('brand') }}
                            <span class="modern-dropdown-arrow"></span>
                        </button>
                        <div class="modern-mobile-dropdown-content">
                            @foreach($brandList as $brand)
                                <a href="{{ route('products',['brand_id'=> $brand['id'],'data_from'=>'brand','page'=>1]) }}" class="modern-mobile-sublink">
                                    {{$brand['name']}}
                                </a>
                            @endforeach
                            <a href="{{ route('brands') }}" class="modern-mobile-sublink is-muted">
                                {{ translate('view_more') }}
                            </a>
                        </div>
                    </div>
                @endif

                <a href="{{ route('about-us') }}" class="modern-mobile-link {{ $isActive(['about-us']) ? 'is-active' : '' }}">
                    {{ translate('about_us') }}
                </a>
                <a href="{{ route('contacts') }}" class="modern-mobile-link {{ $isActive(['contacts']) ? 'is-active' : '' }}">
                    {{ translate('contact_Us') }}
                </a>

                @if ($businessMode == 'multi')
                    <a href="{{ route('vendors') }}" class="modern-mobile-link {{ $isActive(['vendors']) ? 'is-active' : '' }}">
                        {{ translate('all_vendors') }}
                    </a>
                @endif

                @if(auth('customer')->check())
                    <a href="{{ route('user-account') }}" class="modern-mobile-link">
                        {{ translate('user_profile') }}
                    </a>
                    <a href="{{ route('customer.auth.logout') }}" class="modern-mobile-link">
                        {{ translate('logout') }}
                    </a>
                @else
                    <a href="{{ route('customer.auth.login') }}" class="modern-mobile-link">
                        {{ translate('sign_in') }}
                    </a>
                    <a href="{{ route('customer.auth.sign-up') }}" class="modern-mobile-link">
                        {{ translate('sign_up') }}
                    </a>
                @endif
            </div>
        </div>

        <div id="mobileSearchBar" class="modern-mobile-search">
            <form action="{{route('products')}}" type="submit" class="search_form w-100">
                <div class="modern-search-field">
                    <input class="form-control modern-search-input search-bar-input" type="search"
                           autocomplete="off" data-given-value=""
                           placeholder="{{ translate('search_for_items') }}..."
                           name="name" value="{{ request('name') }}">
                    <button class="modern-search-btn" type="submit">
                        <i class="czi-search"></i>
                    </button>
                </div>
                <input name="data_from" value="search" hidden>
                <input name="page" value="1" hidden>
                <div class="card search-card mobile-search-card modern-search-results">
                    <div class="card-body">
                        <div class="search-result-box __h-400px overflow-x-hidden overflow-y-auto"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</header>

@push('script')
    <script>
        "use strict";

        const topbar = document.getElementById('siteTopbar');
        const header = document.getElementById('siteHeader');
        const setTopbarHeight = () => {
            const height = topbar ? topbar.offsetHeight : 0;
            document.documentElement.style.setProperty('--topbar-height', `${height}px`);
        };
        setTopbarHeight();
        window.addEventListener('resize', setTopbarHeight);

        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        const iconOpen = document.getElementById('mobileMenuIconOpen');
        const iconClose = document.getElementById('mobileMenuIconClose');
        const mobileSearchButton = document.getElementById('mobileSearchButton');
        const mobileSearchBar = document.getElementById('mobileSearchBar');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('is-open');
                if (iconOpen && iconClose) {
                    iconOpen.classList.toggle('d-none');
                    iconClose.classList.toggle('d-none');
                }
            });
        }

        if (mobileSearchButton && mobileSearchBar) {
            mobileSearchButton.addEventListener('click', () => {
                mobileSearchBar.classList.toggle('is-open');
            });
        }

        const dropdownToggles = document.querySelectorAll('.modern-dropdown-toggle');
        const closeDropdowns = () => {
            dropdownToggles.forEach((toggle) => {
                const targetId = toggle.getAttribute('data-dropdown-target');
                const menu = document.getElementById(targetId);
                if (menu) menu.classList.remove('is-open');
            });
        };

        dropdownToggles.forEach((toggle) => {
            toggle.addEventListener('click', (event) => {
                event.preventDefault();
                const targetId = toggle.getAttribute('data-dropdown-target');
                const menu = document.getElementById(targetId);
                if (!menu) return;
                const isOpen = menu.classList.contains('is-open');
                closeDropdowns();
                if (!isOpen) menu.classList.add('is-open');
            });
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest('.modern-dropdown')) {
                closeDropdowns();
            }
        });

        document.querySelectorAll('.modern-mobile-toggle').forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const parent = toggle.closest('.modern-mobile-dropdown');
                if (!parent) return;
                parent.classList.toggle('is-open');
            });
        });

        const customDropdownTriggers = document.querySelectorAll('[data-dropdown-trigger]');
        const closeCustomDropdowns = () => {
            document.querySelectorAll('[data-dropdown]').forEach((dropdown) => dropdown.classList.add('hidden'));
        };

        customDropdownTriggers.forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                event.stopPropagation();
                const target = trigger.getAttribute('data-dropdown-trigger');
                const menu = document.querySelector(`[data-dropdown="${target}"]`);
                if (!menu) return;
                const open = !menu.classList.contains('hidden');
                closeCustomDropdowns();
                if (!open) {
                    menu.classList.remove('hidden');
                }
            });
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest('[data-dropdown-trigger]') && !event.target.closest('[data-dropdown]')) {
                closeCustomDropdowns();
            }
        });
    </script>
@endpush

