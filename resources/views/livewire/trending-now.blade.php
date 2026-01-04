<section class="container mx-auto px-4 py-16">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-zinc-500">Hot right now</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900">Trending Now</h2>
            <p class="mt-1 text-sm text-zinc-600">Most viewed picks this week.</p>
        </div>
        <a href="{{ route('products') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">View all</a>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($this->visibleProducts as $product)
            <article class="group" wire:key="trending-now-{{ $product['id'] }}">
                <div class="rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm transition-shadow hover:shadow-md">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-zinc-100">
                        <a href="{{ route('product', ($product['slug'] ?? $product['id'])) }}" class="block h-full w-full">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                loading="lazy" />
                        </a>
                        @if (!empty($product['badge']))
                            <span
                                class="absolute left-3 top-3 rounded-full bg-zinc-900/90 px-2 py-1 text-[10px] font-semibold text-white">
                                {{ $product['badge'] }}
                            </span>
                        @endif
                        <button type="button" wire:click="addToCart({{ $product['id'] }})"
                            class="absolute right-3 top-3 grid h-9 w-9 place-items-center rounded-full bg-white/95 text-zinc-900 shadow-sm ring-1 ring-black/5 hover:bg-white"
                            aria-label="Add {{ $product['name'] }} to cart">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M7 4H5L4 6v2h2l3.6 7.59-1.35 2.44A2 2 0 0 0 10 22h10v-2H10l1.1-2h7.45a2 2 0 0 0 1.75-1.03L23 8H7.42L7 7H4V5h2l1-2ZM10 20a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm10 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z" />
                            </svg>
                        </button>
                    </div>

                    <div class="mt-4">
                        <div class="text-xs text-zinc-500">{{ $product['category'] }}</div>
                        <h3 class="mt-1 text-sm font-bold text-zinc-900">
                            <a href="{{ route('product', ($product['slug'] ?? $product['id'])) }}"
                                class="hover:text-blue-600">
                                {{ $product['name'] }}
                            </a>
                        </h3>

                        <div class="mt-3 flex items-center justify-between">
                            <div class="flex items-baseline gap-2">
                                <span class="text-base font-extrabold text-zinc-900"><x-currency
                                        :amount="number_format($product['price'], 2)" /></span>
                                @if (!empty($product['old_price']))
                                    <span class="text-xs text-zinc-400 line-through"><x-currency
                                            :amount="number_format($product['old_price'], 2)" /></span>
                                @endif
                            </div>
                            <button type="button" wire:click="addToCart({{ $product['id'] }})"
                                class="rounded-full bg-zinc-900 px-3.5 py-2 text-xs font-bold text-white hover:bg-zinc-800 active:scale-[0.98]">
                                Add
                            </button>
                        </div>

                        @if (!empty($product['rating']))
                            <div class="mt-2 flex items-center gap-1 text-xs text-zinc-500">
                                <span class="font-semibold text-zinc-600">Rating</span>
                                <span>{{ $product['rating'] }}</span>
                                <span>({{ $product['reviews'] }})</span>
                            </div>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div
                class="col-span-full rounded-2xl border border-dashed border-zinc-200 p-8 text-center text-sm text-zinc-500">
                No products yet.
            </div>
        @endforelse
    </div>

    @if ($this->hasMore)
        <div class="mt-8 flex justify-center">
            <button type="button" wire:click="loadMore" wire:loading.attr="disabled"
                class="rounded-full border border-zinc-200 bg-white px-6 py-3 text-sm font-semibold text-zinc-900 shadow-sm hover:bg-zinc-50 active:scale-[0.98]">
                Load more
            </button>
        </div>
    @endif
</section>
