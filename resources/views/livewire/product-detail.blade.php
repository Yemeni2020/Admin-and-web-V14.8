@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-white via-slate-50 to-slate-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-[28px] border border-slate-200 bg-white shadow-xl ring-1 ring-slate-100/70 backdrop-blur-sm">
            <div class="px-6 py-10 md:px-10 md:py-14 space-y-10">

                {{-- Breadcrumb --}}
                <nav class="text-sm text-slate-500">
                    <a href="/" class="hover:text-blue-600">Home</a>
                    <span class="mx-2">/</span>
                    <a href="/shop" class="hover:text-blue-600">Shop</a>
                    <span class="mx-2">/</span>
                    <span class="text-slate-900 font-medium">{{ $product['name'] }}</span>
                </nav>

                {{-- Main Grid --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    {{-- Left: Images --}}
                    <div class="space-y-6">
                        <div class="relative aspect-square overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                            <img id="pd-main-image" src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                                 class="w-full h-full object-cover transition duration-300" />
                            <button type="button" class="absolute left-3 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-slate-700 rounded-full h-10 w-10 shadow" data-slider-prev>&lt;</button>
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-slate-700 rounded-full h-10 w-10 shadow" data-slider-next>&gt;</button>
                        </div>

                        {{-- Thumbnails --}}
                        <div class="grid grid-cols-4 gap-4">
                            @foreach ($product['thumbnails'] as $idx => $thumb)
                                <button class="aspect-square rounded-xl overflow-hidden border-2 transition-all duration-200 {{ $idx === 0 ? 'border-blue-600' : 'border-transparent' }}" data-thumb data-index="{{ $idx }}">
                                    <img src="{{ $thumb }}" alt="Thumbnail" class="w-full h-full object-cover hover:scale-105 transition-transform" />
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Right: Info --}}
                    <div class="space-y-8">
                        {{-- Tags and Title --}}
                        <div>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-blue-100 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">{{ $product['category'] ?? 'Interior' }}</span>
                                @if ($product['badge'])
                                    <span class="bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">{{ $product['badge'] }}</span>
                                @endif
                            </div>
                            <h1 class="text-3xl md:text-4xl font-bold text-slate-900">{{ $product['name'] }}</h1>

                            {{-- Ratings --}}
                            <div class="flex items-center gap-3 mt-3">
                                <div class="flex text-yellow-400 text-sm">
                                    @php $filled = floor($product['rating']); @endphp
                                    @for ($i = 0; $i < 5; $i++)
                                        <svg class="w-4 h-4 {{ $i < $filled ? 'fill-current' : 'text-slate-300' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M11.525 2.295a.53.53 0 0 1 .95 0l..." />
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-sm text-slate-500">{{ $product['reviews'] }} Reviews</span>
                            </div>
                        </div>

                        {{-- Price --}}
                        <div class="flex items-end gap-4 border-b border-slate-100 pb-6">
                            <span class="text-4xl font-bold text-blue-600"><x-currency :amount="number_format($product['price'], 2)" /></span>
                            @if($product['old_price'])
                                <span class="text-slate-400 line-through mb-1.5"><x-currency :amount="number_format($product['old_price'], 2)" /></span>
                            @endif
                        </div>

                        {{-- Form --}}
                        <form class="space-y-8">
                            {{-- Colors --}}
                            <div>
                                <h2 class="text-sm font-semibold text-slate-800">Color</h2>
                                <div class="flex gap-3 mt-4">
                                    @foreach ($product['colors'] as $color)
                                        <label class="relative p-1 rounded-full border border-slate-200 cursor-pointer hover:border-blue-500 transition">
                                            <input type="radio" name="color" value="{{ $color['slug'] }}" class="sr-only peer" {{ $loop->first ? 'checked' : '' }}>
                                            <span class="h-8 w-8 sm:h-10 sm:w-10 rounded-full block" style="background-color: {{ $color['hex'] }}"></span>
                                            <span class="absolute inset-0 rounded-full ring-2 ring-blue-500 ring-offset-2 ring-offset-white opacity-0 peer-checked:opacity-100 pointer-events-none transition"></span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Sizes --}}
                            <div>
                                <h2 class="text-sm font-semibold text-slate-800 mb-2">Size</h2>
                                <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                                    @foreach (['XS', 'S', 'M', 'L', 'XL'] as $size)
                                        @php($disabled = $size === 'XL')
                                        <label class="relative flex items-center justify-center py-2.5 rounded-xl border text-sm font-semibold {{ $disabled ? 'opacity-50 cursor-not-allowed bg-slate-100 border-slate-200' : 'border-slate-200 hover:border-blue-500 hover:text-blue-700' }}">
                                            <input type="radio" name="size" value="{{ strtolower($size) }}" {{ $loop->first ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }} class="sr-only peer" />
                                            <span class="peer-checked:text-blue-700 peer-checked:border-blue-500">{{ $size }}</span>
                                            <span class="absolute inset-0 rounded-xl ring-2 ring-blue-500 ring-offset-2 ring-offset-white opacity-0 peer-checked:opacity-100 pointer-events-none transition"></span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Quantity + Button --}}
                            <div class="flex gap-3">
                                <div class="flex items-center border border-slate-200 rounded-full overflow-hidden">
                                    <button type="button" wire:click="decrement" class="px-3 py-2 hover:bg-slate-100 active:scale-95 transition">−</button>
                                    <span class="px-6 text-center font-bold">{{ $quantity }}</span>
                                    <button type="button" wire:click="increment" class="px-3 py-2 hover:bg-slate-100 active:scale-95 transition">+</button>
                                </div>
                                <x-button type="submit" size="lg" class="rounded-full px-6 sm:px-8 shadow-md hover:shadow-lg active:scale-[0.97]">
                                    Add to cart
                                </x-button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection


    @once
    <script>
            document.addEventListener('DOMContentLoaded', () => {
                const toggle = document.getElementById('reviewToggle');
                const form = document.getElementById('reviewForm');
                if (!toggle || !form) return;
                toggle.addEventListener('click', () => {
                    form.classList.toggle('hidden');
                });
            });
        </script>
    
    <script>
            (function initProductDetail() {
                const run = () => {
                    const mainImage = document.getElementById('pd-main-image');
                    if (!mainImage || mainImage.dataset.initialized === 'true') return;
                    mainImage.dataset.initialized = 'true';
    
                    // Slider
                    const thumbs = Array.from(document.querySelectorAll('[data-thumb]'));
                    let current = 0;
                    const show = (idx) => {
                        if (!thumbs.length) return;
                        current = (idx + thumbs.length) % thumbs.length;
                        const img = thumbs[current].querySelector('img').src;
                        mainImage.src = img;
                        thumbs.forEach((t, i) => t.classList.toggle('border-blue-600', i === current));
                        thumbs.forEach((t, i) => t.classList.toggle('border-transparent', i !== current));
                    };
                    thumbs.forEach((btn, idx) => btn.addEventListener('click', () => show(idx)));
                    document.querySelector('[data-slider-prev]')?.addEventListener('click', () => show(current - 1));
                    document.querySelector('[data-slider-next]')?.addEventListener('click', () => show(current + 1));
    
                    // Tabs
                    const tabButtons = document.querySelectorAll('[role="tab"]');
                    const tabPanels = document.querySelectorAll('[role="tabpanel"]');
                    if (!tabButtons.length || !tabPanels.length) return;
    
                    tabButtons.forEach(btn => {
                        btn.addEventListener('click', () => {
                            const targetId = btn.getAttribute('aria-controls');
                            tabButtons.forEach(b => {
                                const isActive = b === btn;
                                b.setAttribute('aria-selected', isActive ? 'true' : 'false');
                                b.setAttribute('data-state', isActive ? 'active' : 'inactive');
                                b.setAttribute('tabindex', isActive ? '0' : '-1');
                            });
                            tabPanels.forEach(panel => {
                                const isActive = panel.id === targetId;
                                panel.setAttribute('data-state', isActive ? 'active' :
                                    'inactive');
                                panel.toggleAttribute('hidden', !isActive);
                            });
                        });
                    });
    
                    const slider = document.querySelector('[data-related-slider]');
                    const prevBtn = document.querySelector('[data-related-prev]');
                    const nextBtn = document.querySelector('[data-related-next]');
                    if (slider && prevBtn && nextBtn) {
                        const scrollByCard = (direction) => {
                            const card = slider.querySelector(':scope > div');
                            const amount = card ? card.getBoundingClientRect().width + 24 : 320;
                            slider.scrollBy({
                                left: direction * amount,
                                behavior: 'smooth'
                            });
                        };
                        prevBtn.addEventListener('click', () => scrollByCard(-1));
                        nextBtn.addEventListener('click', () => scrollByCard(1));
                    }
    
                    if (slider) {
                        let isDown = false;
                        let startX = 0;
                        let scrollLeft = 0;
                        let moved = false;
    
                        slider.addEventListener('pointerdown', (event) => {
                            if (event.pointerType === 'mouse' && event.button !== 0) return;
                            isDown = true;
                            moved = false;
                            startX = event.clientX;
                            scrollLeft = slider.scrollLeft;
                            slider.setPointerCapture(event.pointerId);
                        });
    
                        slider.addEventListener('pointermove', (event) => {
                            if (!isDown) return;
                            const dx = event.clientX - startX;
                            if (Math.abs(dx) > 5) moved = true;
                            slider.scrollLeft = scrollLeft - dx;
                        });
    
                        const endDrag = (event) => {
                            if (!isDown) return;
                            isDown = false;
                            slider.releasePointerCapture(event.pointerId);
                            if (moved) {
                                event.preventDefault();
                            }
                        };
    
                        slider.addEventListener('pointerup', endDrag);
                        slider.addEventListener('pointercancel', endDrag);
                    }
                };
    
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', run);
                } else {
                    run();
                }
    
                window.addEventListener('livewire:navigated', run);
            })();
        </script>
    @endonce
